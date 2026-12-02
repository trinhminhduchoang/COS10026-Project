<?php
session_start();
require_once("settings.php");
require_once("security.php");


$error = "";
$success = "";

// PHẢI CÓ ĐOẠN NÀY ĐỂ NHẬN DỮ LIỆU KHI NGƯỜI DÙNG BẤM NÚT SIGNUP
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Invalid or expired security token.");
    }

    $user = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    // 1. Kiểm tra không để trống
    if ($user === '' || $email === '' || $pass === '') {
        $error = "Please fill in all information.";
    } 
    // 2. Kiểm tra điều kiện tên đăng nhập (3-16 ký tự, không chứa khoảng trắng hoặc ký tự đặc biệt)
    elseif (!preg_match('/^[a-zA-Z0-9]{3,16}$/', $user)) {
        $error = "Usernames must be between 3 and 16 characters and contain only letters and numbers.";
    } 
    // 3. Kiểm tra định dạng email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } 
    // 4. Kiểm tra độ dài mật khẩu
    elseif (strlen($pass) < 8) {
        $error = "Passwords must be at least 8 characters long.";
    } 
    else {
        // Kiểm tra xem tên đăng nhập hoặc email đã tồn tại chưa
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $error = "An account could not be created right now. Please try again.";
        } else {
            $stmt->bind_param("ss", $user, $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Username or email has already been used.";
            } else {
                // Mã hóa mật khẩu bảo mật
                $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

                $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);
                if (!$insert_stmt) {
                    $error = "An account could not be created right now. Please try again.";
                } else {
                    $insert_stmt->bind_param("sss", $user, $email, $hashed_password);
                    if ($insert_stmt->execute()) {
                        $success = "Signed up successfully <a href='login.php'>Login now</a>";
                    } else {
                        $error = "An account could not be created right now. Please try again.";
                    }
                    $insert_stmt->close();
                }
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
    <title>Signup - EduTechies</title>

    <link rel="stylesheet" href="./styles/styles.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f4f8; margin: 0; }
        .auth-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 360px; }
        .auth-card h2 { text-align: center; color: #1e3a8a; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 10px; background: #1e3a8a; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .btn-submit:hover { background: #1d4ed8; }
        .error { color: #dc3545; background: #f8d7da; padding: 8px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; text-align: center; }
        .success { color: #28a745; background: #d4edda; padding: 8px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; text-align: center; }
        .link-text { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Account Signup</h2>
        
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>
        
        <form action="signup.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" minlength="3" maxlength="16" pattern="[a-zA-Z0-9]+" title="Usernames must be between 3 and 16 characters and must not contain spaces or special characters!" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" class="btn-submit">Signup</button>
        </form>
        
        <div class="link-text">
            Already have an account? <a href="login.php">Login now</a>
        </div>
    </div>
</body>
</html>