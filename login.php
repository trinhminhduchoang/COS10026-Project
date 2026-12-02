<?php
session_start();
require_once "settings.php";
require_once "security.php";

// Nếu khách bấm "Continue to Home Page"
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['continue_guest'])) {
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Invalid or expired security token.");
    }
    unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role']);//Delete all the old session
    $_SESSION['guest_mode'] = true;//guest_mode true => go straight into index page
    header("Location: index_en.php");
    exit();
}

// Nếu đã đăng nhập đúng quyền manager thì vào thẳng manage.php
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'manager') {
    header("Location: manage.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['admin_login'])) { //Kiểm tra csrf_token_is_valid() để đảm bảo form được gửi từ chính trang web
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Invalid or expired security token.");
    }
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($user === '' || $pass === '') { //kiểm tra xem có rỗng k
        $error = "Please enter both admin username/email and password.";
    } else {
        $sql = "SELECT id, username, password, role FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $error = "Login is temporarily unavailable. Please try again.";
        } else {
            $stmt->bind_param("ss", $user, $user);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $row = $result->fetch_assoc();

                if (!password_verify($pass, $row['password'])) { //đối chiếu mk đẫ dc mã hóa
                    $error = "Invalid password. Please try again.";
                } elseif ($row['role'] !== 'manager') { //Kiểm tra vai trò
                    $error = "This login portal is restricted to Admin (manager) accounts only.";
                } else {
                    session_regenerate_id(true); //đổi Session ID mới chống tấn công Session Fixation (kẻ xấu ép nạn nhân dùng một Session ID biết trước rồi chiếm quyền sau khi nạn nhân đăng nhập)
                    unset($_SESSION['guest_mode']); //xóa guest mode
                    $_SESSION['user_id']  = (int)$row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['role']     = $row['role']; //lưu 3 cái vào session rồi chuyển sang trang manage

                    header("Location: manage.php");
                    exit();
                }
            } else {
                $error = "Login is temporarily unavailable. Please try again.";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - EduTechies</title>
    <link rel="stylesheet" href="styles/styles.css">
    <style>
        .admin-login-wrap {
            max-width: 440px;
            margin: 70px auto;
            padding: 28px;
            border-radius: 20px;
        }
        .admin-login-wrap h1 {
            margin: 0 0 8px;
            font-size: 1.75rem;
        }
        .admin-login-wrap p.desc {
            margin: 0 0 20px;
            opacity: 0.85;
        }
        .field-group {
            margin-bottom: 16px;
        }
        .field-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        .field-group input {
            width: 100%;
            box-sizing: border-box;
        }
        .btn-row {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }
        .btn-guest {
            width: 100%;
            background: transparent;
            color: inherit;
            border: 1px solid currentColor;
            padding: 10px 16px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }
        .alert-error {
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(220, 53, 69, 0.16);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #9e1c28;
            margin-bottom: 16px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <main id="main" class="page-main">
        <section class="admin-login-wrap glass-panel">
            <p class="eyebrow">Administration Portal</p>
            <h1>Admin Sign In</h1>
            <p class="desc">Sign in with a manager account to manage EOI applications, or continue as a guest to browse the website.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-error" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="field-group">
                    <label for="username">Admin Username or Email</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user ?? ''); ?>" autocomplete="username" required>
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>

                <div class="btn-row">
                    <button type="submit" name="admin_login" class="button button-primary">Sign In as Admin</button>
                </div>
            </form>

            <form method="post" action="login.php" class="btn-row" style="margin-top: 12px;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit" name="continue_guest" class="btn-guest" formnovalidate>Continue to Home Page</button>
            </form>
        </section>
    </main>
</body>
</html>