<?php
session_start();
require_once "settings.php";
require_once "security.php";

// Kiểm tra đăng nhập nếu chx c0 session id thì cho cook ve login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Kiểm tra quyền manager từ database bảng users coi tk có role manager ko
$roleStmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
if (!$roleStmt) {
    die("Unable to verify your account.");
}
$roleStmt->bind_param("i", $_SESSION['user_id']);
$roleStmt->execute();
$roleRes = $roleStmt->get_result()->fetch_assoc();
$roleStmt->close();

if (!$roleRes || $roleRes['role'] !== 'manager') { // khác role manager thì từ chosi
    die("Access denied. Manager role required. <a href='index_en.php'>Return Home</a>");
}

// 1. Cập nhật trạng thái (New / Current / Final)
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === 'update_status') {
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Invalid or expired security token.");
    }
    $eoiId         = (int)($_POST['eoi_id'] ?? 0);
    $allowedStatus = ['New', 'Current', 'Final'];
    $newStatus     = in_array($_POST['status'] ?? '', $allowedStatus, true) ? $_POST['status'] : 'New';

    $upd = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
    if ($upd) {
        $upd->bind_param("si", $newStatus, $eoiId);
        $upd->execute();
        $upd->close();
    }
    header("Location: manage.php");
    exit();
}

// 2. Xóa EOI theo Job Reference (chặn xóa nếu còn đơn New hoặc Current chưa xử lý xong)
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === 'delete_by_job') {
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Invalid or expired security token.");
    }
    $delJobRef = strtoupper(trim($_POST['delete_job_ref'] ?? ''));
    if (preg_match('/^[A-Za-z0-9]{5}$/', $delJobRef)) {
        // Đếm các đơn của mã job này đang ở trạng thái New hoặc Current (chưa chốt Final)
        $chk = $conn->prepare("SELECT COUNT(*) AS pending_count FROM eoi WHERE job_reference = ? AND status != 'Final'");
        if ($chk) {
            $chk->bind_param("s", $delJobRef);
            $chk->execute();
            $pendingRow = $chk->get_result()->fetch_assoc();
            $chk->close();

            $pendingCount = (int)($pendingRow['pending_count'] ?? 0);
            if ($pendingCount > 0) {
                // Lưu thông báo chặn xóa vào session rồi quay lại trang manage.php
                $_SESSION['manage_notice'] = "Cannot delete {$delJobRef}: there are still {$pendingCount} unprocessed application(s) (New/Current).";
                header("Location: manage.php");
                exit();
            }
        }

        // Chỉ thực hiện xóa khi không còn đơn nào chưa xử lý xong
        $del = $conn->prepare("DELETE FROM eoi WHERE job_reference = ?");
        if ($del) {
            $del->bind_param("s", $delJobRef);
            $del->execute();
            $deletedCount = $del->affected_rows;
            $del->close();
            // Lưu số đơn đã xóa để hiển thị sau khi redirect
            $_SESSION['manage_notice'] = "Deleted {$deletedCount} application(s) for Job Ref {$delJobRef}.";
        }
    }
    header("Location: manage.php");
    exit();
}

// Lấy thông báo từ session (nếu có) rồi xóa ngay để tránh hiện lại khi F5
$notice = $_SESSION['manage_notice'] ?? '';
unset($_SESSION['manage_notice']);

// 3. Lọc, chọn cột sắp xếp & lấy danh sách EOI kèm kỹ năng từ bảng eoi_skills + skills
$filterJobRef = isset($_GET['job_ref']) ? strtoupper(trim($_GET['job_ref'])) : '';
$filterName   = isset($_GET['applicant']) ? trim($_GET['applicant']) : '';

// [ADDED] Danh sách trắng các cột được phép sắp xếp để tránh SQL injection ở mệnh đề ORDER BY
$allowedSortColumns = [
    'EOInumber'     => 'e.EOInumber',
    'job_reference' => 'e.job_reference',
    'first_name'    => 'e.first_name',
    'last_name'     => 'e.last_name',
    'status'        => 'e.status'
];
$sortKey = $_GET['sort'] ?? 'EOInumber'; // [ADDED] Đọc cột sắp xếp người dùng chọn từ URL GET
$sortColumn = $allowedSortColumns[$sortKey] ?? 'e.EOInumber'; // [ADDED] Mặc định sắp xếp theo EOInumber nếu giá trị không hợp lệ

$sql = "SELECT e.*, GROUP_CONCAT(s.display_name SEPARATOR ', ') AS skill_list
        FROM eoi e
        LEFT JOIN eoi_skills es ON e.EOInumber = es.EOInumber
        LEFT JOIN skills s ON es.skill_id = s.skill_id
        WHERE 1=1";

$params = [];
$types  = "";

if ($filterJobRef !== '') {
    $sql .= " AND e.job_reference LIKE ?";
    $params[] = "%" . $filterJobRef . "%";
    $types .= "s";
}
if ($filterName !== '') {
    $sql .= " AND (e.first_name LIKE ? OR e.last_name LIKE ?)";
    $likeName = "%" . $filterName . "%";
    $params[] = $likeName;
    $params[] = $likeName;
    $types .= "ss";
}

$sql .= " GROUP BY e.EOInumber ORDER BY {$sortColumn} DESC"; // [EDITED] Dùng cột sắp xếp đã chọn thay vì cố định e.EOInumber

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Unable to load applications.");
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage EOIs - EduTechies</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #eef4fc; color: #1d2c45; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .card { background: #fff; padding: 18px; border-radius: 12px; box-shadow: 0 4px 14px rgba(29, 70, 125, 0.1); margin-bottom: 20px; }
        .notice-box { padding: 12px 16px; background: #e8f1fc; border-left: 4px solid #2c5b97; font-weight: bold; } /* Style cho khung thông báo kết quả xóa */
        .row-forms { display: flex; gap: 20px; flex-wrap: wrap; justify-content: space-between; }
        form.inline { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        input, select, button { padding: 8px 12px; border-radius: 6px; border: 1px solid #b5c6dd; font-size: 14px; }
        button { background: #2c5b97; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        button.danger { background: #c93b3b; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; }
        th, td { border: 1px solid #d5e0ef; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #1d467d; color: #fff; }
        tr:nth-child(even) { background: #f7faff; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>Manage Expressions of Interest (EOI)</h1>
        <div>
            <a href="index_en.php">← Back to Home</a> |
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <?php if ($notice !== ''): ?>
        <!-- Hiển thị thông báo khi bị chặn xóa hoặc sau khi xóa thành công -->
        <div class="card notice-box"><?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="card row-forms">
        <form class="inline" method="GET" action="manage.php">
            <input type="text" name="job_ref" placeholder="Job Ref (e.g. ED105)" value="<?php echo htmlspecialchars($filterJobRef); ?>">
            <input type="text" name="applicant" placeholder="First or Last Name" value="<?php echo htmlspecialchars($filterName); ?>">
            <!-- [ADDED] Dropdown cho phép quản lý chọn cột sắp xếp kết quả EOI -->
            <select name="sort" aria-label="Sort by">
                <option value="EOInumber" <?php echo ($sortKey === 'EOInumber') ? 'selected' : ''; ?>>Sort: EOI #</option>
                <option value="job_reference" <?php echo ($sortKey === 'job_reference') ? 'selected' : ''; ?>>Sort: Job Ref</option>
                <option value="first_name" <?php echo ($sortKey === 'first_name') ? 'selected' : ''; ?>>Sort: First Name</option>
                <option value="last_name" <?php echo ($sortKey === 'last_name') ? 'selected' : ''; ?>>Sort: Last Name</option>
                <option value="status" <?php echo ($sortKey === 'status') ? 'selected' : ''; ?>>Sort: Status</option>
            </select>
            <button type="submit">Search</button>
            <a href="manage.php" style="margin-left: 6px;">Show All</a>
        </form>

        <form class="inline" method="POST" action="manage.php" onsubmit="return confirm('Delete all applications for this Job Reference?');">
            <input type="hidden" name="action" value="delete_by_job">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <input type="text" name="delete_job_ref" placeholder="Job Ref to delete" maxlength="5" required>
            <button type="submit" class="danger">Delete by Job Ref</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>EOI #</th>
                <th>Job Ref</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>State</th>
                <th>Skills</th>
                <th>Other Skills</th>
                <th>CV</th>
                <th>Status</th>
                <th>Change Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['EOInumber']; ?></td>
                        <td><?php echo htmlspecialchars($row['job_reference']); ?></td>
                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['state']); ?></td>
                        <td><?php echo htmlspecialchars($row['skill_list'] ?? 'None'); ?></td>
                        <td><?php echo htmlspecialchars($row['other_skills'] ?? ''); ?></td>
                        <td>
                            <?php if (!empty($row['cv_path'])): ?>
                                <a href="<?php echo htmlspecialchars($row['cv_path']); ?>" target="_blank">View CV</a>
                            <?php else: ?>
                                None
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['status']); ?></strong></td>
                        <td>
                            <form class="inline" method="POST" action="manage.php">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="eoi_id" value="<?php echo (int)$row['EOInumber']; ?>">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                <select name="status">
                                    <?php foreach (['New', 'Current', 'Final'] as $st): ?>
                                        <option value="<?php echo $st; ?>" <?php echo ($row['status'] === $st) ? 'selected' : ''; ?>>
                                            <?php echo $st; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="11">No EOI records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>