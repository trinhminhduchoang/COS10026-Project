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

// Helper to preserve active list filters across POST redirects
function buildManageRedirectUrl(array $source): string
{
    $query = [];
    $jobRef = strtoupper(trim((string)($source['job_ref'] ?? '')));
    $applicant = trim((string)($source['applicant'] ?? ''));
    $statusFilter = trim((string)($source['status_filter'] ?? ''));
    $sort = trim((string)($source['sort'] ?? ''));

    if ($jobRef !== '') {
        $query['job_ref'] = $jobRef;
    }
    if ($applicant !== '') {
        $query['applicant'] = $applicant;
    }
    if (in_array($statusFilter, ['New', 'Current', 'Final'], true)) {
        $query['status_filter'] = $statusFilter;
    }
    if ($sort !== '' && $sort !== 'EOInumber') {
        $query['sort'] = $sort;
    }

    return 'manage.php' . (!empty($query) ? '?' . http_build_query($query) : '');
}

// 1. Cập nhật trạng thái (New / Current / Final)
if (($_SERVER["REQUEST_METHOD"] ?? '') === "POST" && ($_POST['action'] ?? '') === 'update_status') {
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
        if ($upd->execute()) {
            $_SESSION['manage_notice'] = [
                'type' => 'success',
                'text' => "Updated EOI #{$eoiId} status to {$newStatus}."
            ];
        }
        $upd->close();
    }
    header("Location: " . buildManageRedirectUrl($_POST));
    exit();
}

// 2. Xóa EOI theo Job Reference (chặn xóa nếu còn đơn New hoặc Current chưa xử lý xong)
if (($_SERVER["REQUEST_METHOD"] ?? '') === "POST" && ($_POST['action'] ?? '') === 'delete_by_job') {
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
                $_SESSION['manage_notice'] = [
                    'type' => 'warn',
                    'text' => "Cannot delete {$delJobRef}: there are still {$pendingCount} unprocessed application(s) (New/Current)."
                ];
                header("Location: " . buildManageRedirectUrl($_POST));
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
            $_SESSION['manage_notice'] = [
                'type' => $deletedCount > 0 ? 'success' : 'info',
                'text' => "Deleted {$deletedCount} application(s) for Job Ref {$delJobRef}."
            ];
        }
    } else {
        $_SESSION['manage_notice'] = [
            'type' => 'warn',
            'text' => "Please enter a valid 5-character Job Reference to delete."
        ];
    }
    header("Location: " . buildManageRedirectUrl($_POST));
    exit();
}

// Lấy thông báo từ session (nếu có) rồi xóa ngay để tránh hiện lại khi F5
$rawNotice = $_SESSION['manage_notice'] ?? null;
unset($_SESSION['manage_notice']);
$noticeType = 'info';
$noticeText = '';
if (is_array($rawNotice)) {
    $noticeType = $rawNotice['type'] ?? 'info';
    $noticeText = (string)($rawNotice['text'] ?? '');
} elseif (is_string($rawNotice) && $rawNotice !== '') {
    $noticeText = $rawNotice;
}

// 3. Thống kê nhanh theo trạng thái & danh sách Job Ref đang có đơn
$statusCounts = ['New' => 0, 'Current' => 0, 'Final' => 0];
$statsRes = $conn->query("SELECT status, COUNT(*) AS cnt FROM eoi GROUP BY status");
if ($statsRes) {
    while ($stRow = $statsRes->fetch_assoc()) {
        if (isset($statusCounts[$stRow['status']])) {
            $statusCounts[$stRow['status']] = (int)$stRow['cnt'];
        }
    }
}
$totalCount = array_sum($statusCounts);

$existingJobRefs = [];
$refRes = $conn->query("SELECT DISTINCT job_reference FROM eoi ORDER BY job_reference ASC");
if ($refRes) {
    while ($rRow = $refRes->fetch_assoc()) {
        $existingJobRefs[] = $rRow['job_reference'];
    }
}

// 4. Lọc, chọn cột sắp xếp & lấy danh sách EOI kèm kỹ năng từ bảng eoi_skills + skills
$filterJobRef = isset($_GET['job_ref']) ? strtoupper(trim($_GET['job_ref'])) : '';
$filterName   = isset($_GET['applicant']) ? trim($_GET['applicant']) : '';
$filterStatus = isset($_GET['status_filter']) && in_array($_GET['status_filter'], ['New', 'Current', 'Final'], true)
    ? $_GET['status_filter']
    : '';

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

$sql = "SELECT e.*, GROUP_CONCAT(s.display_name SEPARATOR '||') AS skill_list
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
if ($filterStatus !== '') {
    $sql .= " AND e.status = ?";
    $params[] = $filterStatus;
    $types .= "s";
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
$hasActiveFilter = ($filterJobRef !== '' || $filterName !== '' || $filterStatus !== '' || $sortKey !== 'EOInumber');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage EOIs - EduTechies</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #eef4fc;
            color: #1d2c45;
            line-height: 1.5;
        }
        .page-shell {
            max-width: 1360px;
            margin: 0 auto;
        }
        .top-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }
        .top-title h1 {
            margin: 0;
            font-size: 1.75rem;
            color: #163560;
        }
        .top-subtitle {
            margin: 4px 0 0;
            font-size: 0.9rem;
            color: #53667e;
        }
        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .nav-pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid #c5d6ec;
            background: #fff;
            color: #1d467d;
            transition: background 150ms ease, border-color 150ms ease;
        }
        .nav-pill:hover {
            background: #e4eefb;
            border-color: #93b4df;
        }
        .nav-pill.logout {
            color: #b4232c;
            border-color: #f1c6c9;
            background: #fff7f7;
        }
        .nav-pill.logout:hover {
            background: #fde8e9;
        }
        .stats-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }
        .stat-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid #d5e0ef;
            color: #294162;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(29, 70, 125, 0.05);
            transition: border-color 150ms ease, background 150ms ease, transform 150ms ease;
        }
        .stat-chip:hover {
            border-color: #8ab0df;
            transform: translateY(-1px);
        }
        .stat-chip.active {
            background: #1d467d;
            border-color: #1d467d;
            color: #fff;
        }
        .stat-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            padding: 0 7px;
            border-radius: 999px;
            background: rgba(29, 70, 125, 0.1);
            font-size: 12px;
            font-weight: 700;
        }
        .stat-chip.active .stat-count {
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
        }
        .card {
            background: #fff;
            padding: 16px 18px;
            border-radius: 12px;
            border: 1px solid #dce6f3;
            box-shadow: 0 4px 14px rgba(29, 70, 125, 0.08);
            margin-bottom: 18px;
        }
        .notice-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-left: 4px solid #2c5b97;
            background: #e8f1fc;
            color: #1a3f70;
            font-weight: 600;
            font-size: 14px;
        }
        .notice-box.notice-success {
            border-left-color: #176d56;
            background: #e8f7f2;
            color: #115341;
        }
        .notice-box.notice-warn {
            border-left-color: #c93b3b;
            background: #fdecec;
            color: #8d1c23;
        }
        .row-forms {
            display: flex;
            gap: 14px 20px;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }
        form.inline {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        input, select, button, .btn-secondary {
            padding: 8px 12px;
            border-radius: 7px;
            border: 1px solid #b5c6dd;
            font-size: 14px;
            font-family: inherit;
        }
        input:focus, select:focus {
            outline: 2px solid #4c8bd3;
            outline-offset: 1px;
            border-color: #2c5b97;
        }
        button {
            background: #2c5b97;
            color: #fff;
            border: 1px solid #2c5b97;
            cursor: pointer;
            font-weight: 600;
            transition: background 150ms ease;
        }
        button:hover {
            background: #1d467d;
        }
        button.danger {
            background: #c93b3b;
            border-color: #c93b3b;
        }
        button.danger:hover {
            background: #a82c2c;
        }
        .btn-secondary {
            display: inline-block;
            background: #f4f7fc;
            color: #294162;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-secondary:hover {
            background: #e5eef9;
        }
        .table-wrap {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #dce6f3;
            box-shadow: 0 4px 14px rgba(29, 70, 125, 0.08);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }
        th, td {
            border-bottom: 1px solid #e2ebf6;
            padding: 12px 11px;
            text-align: left;
            font-size: 13.5px;
            vertical-align: middle;
        }
        th {
            background: #1d467d;
            color: #fff;
            font-weight: 600;
            white-space: nowrap;
        }
        tbody tr:nth-child(even) {
            background: #f8fbff;
        }
        tbody tr:hover {
            background: #edf4fe;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        .eoi-id {
            font-weight: 700;
            color: #1d467d;
            white-space: nowrap;
        }
        .eoi-date {
            display: block;
            font-size: 11.5px;
            font-weight: 400;
            color: #6a7d96;
            margin-top: 2px;
        }
        .job-pill {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            background: #e9f1fc;
            color: #1d467d;
            font-weight: 700;
            font-size: 12.5px;
            letter-spacing: 0.02em;
        }
        .email-link {
            color: #1d5fd2;
            text-decoration: none;
            word-break: break-word;
        }
        .email-link:hover {
            text-decoration: underline;
        }
        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }
        .skill-tag {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            background: #eef4fc;
            border: 1px solid #d0dff2;
            color: #26436b;
            font-size: 12px;
            white-space: nowrap;
        }
        .muted {
            color: #7c8ea6;
            font-style: italic;
        }
        .cv-link {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            background: #e8f1fc;
            color: #1d467d;
            font-weight: 600;
            font-size: 12.5px;
            text-decoration: none;
            white-space: nowrap;
        }
        .cv-link:hover {
            background: #d6e6fa;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-new {
            background: #e0edff;
            color: #1a4d96;
        }
        .status-current {
            background: #fff3d6;
            color: #8f5b00;
        }
        .status-final {
            background: #e2f5ec;
            color: #136846;
        }
        .status-form {
            display: inline-flex;
            gap: 6px;
            align-items: center;
            flex-wrap: nowrap;
        }
        .status-form select {
            padding: 6px 8px;
            font-size: 13px;
        }
        .status-form button {
            padding: 6px 11px;
            font-size: 13px;
        }
        .empty-state {
            text-align: center;
            padding: 34px 16px;
            color: #5c708a;
        }
        @media (max-width: 720px) {
            body { padding: 14px; }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header class="top-bar">
            <div class="top-title">
                <h1>Manage Expressions of Interest (EOI)</h1>
                <p class="top-subtitle">
                    Signed in as <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'manager', ENT_QUOTES, 'UTF-8'); ?></strong>
                    · Showing <?php echo $result ? (int)$result->num_rows : 0; ?> of <?php echo $totalCount; ?> application(s)
                </p>
            </div>
            <div class="top-actions">
                <a class="nav-pill" href="index_en.php">&#8592; Back to Home</a>
                <a class="nav-pill logout" href="logout.php">Logout</a>
            </div>
        </header>

        <nav class="stats-bar" aria-label="Quick status filters">
            <a class="stat-chip <?php echo ($filterStatus === '') ? 'active' : ''; ?>" href="manage.php">
                All <span class="stat-count"><?php echo $totalCount; ?></span>
            </a>
            <?php foreach (['New', 'Current', 'Final'] as $stOption): ?>
                <a class="stat-chip <?php echo ($filterStatus === $stOption) ? 'active' : ''; ?>"
                   href="manage.php?<?php echo htmlspecialchars(http_build_query(array_filter([
                       'job_ref' => $filterJobRef,
                       'applicant' => $filterName,
                       'status_filter' => $stOption,
                       'sort' => ($sortKey !== 'EOInumber') ? $sortKey : ''
                   ])), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo $stOption; ?> <span class="stat-count"><?php echo $statusCounts[$stOption]; ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if ($noticeText !== ''): ?>
            <?php
              $noticeClass = match ($noticeType) {
                  'success' => 'notice-success',
                  'warn'    => 'notice-warn',
                  default   => ''
              };
            ?>
            <!-- Hiển thị thông báo kết quả cập nhật hoặc xóa -->
            <div class="card notice-box <?php echo $noticeClass; ?>" role="status"><?php echo htmlspecialchars($noticeText, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <div class="card row-forms">
            <form class="inline" method="GET" action="manage.php">
                <input type="text" name="job_ref" list="eoi-job-refs" placeholder="Job Ref (e.g. ED105)" value="<?php echo htmlspecialchars($filterJobRef, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Filter by Job Reference">
                <input type="text" name="applicant" placeholder="First or Last Name" value="<?php echo htmlspecialchars($filterName, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Filter by Applicant Name">
                <select name="status_filter" aria-label="Filter by status">
                    <option value="">All Statuses</option>
                    <?php foreach (['New', 'Current', 'Final'] as $stOpt): ?>
                        <option value="<?php echo $stOpt; ?>" <?php echo ($filterStatus === $stOpt) ? 'selected' : ''; ?>>Status: <?php echo $stOpt; ?></option>
                    <?php endforeach; ?>
                </select>
                <!-- [ADDED] Dropdown cho phép quản lý chọn cột sắp xếp kết quả EOI -->
                <select name="sort" aria-label="Sort by">
                    <option value="EOInumber" <?php echo ($sortKey === 'EOInumber') ? 'selected' : ''; ?>>Sort: EOI #</option>
                    <option value="job_reference" <?php echo ($sortKey === 'job_reference') ? 'selected' : ''; ?>>Sort: Job Ref</option>
                    <option value="first_name" <?php echo ($sortKey === 'first_name') ? 'selected' : ''; ?>>Sort: First Name</option>
                    <option value="last_name" <?php echo ($sortKey === 'last_name') ? 'selected' : ''; ?>>Sort: Last Name</option>
                    <option value="status" <?php echo ($sortKey === 'status') ? 'selected' : ''; ?>>Sort: Status</option>
                </select>
                <button type="submit">Search</button>
                <?php if ($hasActiveFilter): ?>
                    <a href="manage.php" class="btn-secondary">Reset</a>
                <?php endif; ?>
            </form>

            <form class="inline" method="POST" action="manage.php" onsubmit="return confirm('Delete all applications for Job Ref ' + (this.delete_job_ref.value.trim().toUpperCase() || 'selected') + '?');">
                <input type="hidden" name="action" value="delete_by_job">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="job_ref" value="<?php echo htmlspecialchars($filterJobRef, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="applicant" value="<?php echo htmlspecialchars($filterName, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($filterStatus, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sortKey, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="text" name="delete_job_ref" list="eoi-job-refs" placeholder="Job Ref to delete" maxlength="5" aria-label="Job Reference to delete" style="text-transform: uppercase;" required>
                <button type="submit" class="danger">Delete by Job Ref</button>
            </form>

            <datalist id="eoi-job-refs">
                <?php foreach ($existingJobRefs as $refOpt): ?>
                    <option value="<?php echo htmlspecialchars($refOpt, ENT_QUOTES, 'UTF-8'); ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </div>

        <div class="table-wrap">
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
                            <?php
                              $statusLower = strtolower($row['status']);
                              $skillsItems = !empty($row['skill_list']) ? explode('||', $row['skill_list']) : [];
                              $submittedDate = !empty($row['submitted_at']) ? date('d M Y', strtotime($row['submitted_at'])) : '';
                            ?>
                            <tr>
                                <td>
                                    <span class="eoi-id">#<?php echo (int)$row['EOInumber']; ?></span>
                                    <?php if ($submittedDate !== ''): ?>
                                        <span class="eoi-date" title="<?php echo htmlspecialchars($row['submitted_at'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($submittedDate, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="job-pill"><?php echo htmlspecialchars($row['job_reference'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><a class="email-link" href="mailto:<?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></a></td>
                                <td><?php echo htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['state'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if (!empty($skillsItems)): ?>
                                        <div class="skill-tags">
                                            <?php foreach ($skillsItems as $skillLabel): ?>
                                                <span class="skill-tag"><?php echo htmlspecialchars($skillLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="muted">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (trim((string)($row['other_skills'] ?? '')) !== ''): ?>
                                        <?php echo htmlspecialchars($row['other_skills'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php else: ?>
                                        <span class="muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($row['cv_path'])): ?>
                                        <a class="cv-link" href="<?php echo htmlspecialchars($row['cv_path'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">View CV</a>
                                    <?php else: ?>
                                        <span class="muted">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($statusLower, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <form class="status-form" method="POST" action="manage.php">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="eoi_id" value="<?php echo (int)$row['EOInumber']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="job_ref" value="<?php echo htmlspecialchars($filterJobRef, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="applicant" value="<?php echo htmlspecialchars($filterName, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($filterStatus, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sortKey, ENT_QUOTES, 'UTF-8'); ?>">
                                        <select name="status" aria-label="Change status for EOI #<?php echo (int)$row['EOInumber']; ?>">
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
                        <tr>
                            <td colspan="11" class="empty-state">
                                No matching EOI records found.
                                <?php if ($hasActiveFilter): ?>
                                    <a href="manage.php">Clear filters</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>