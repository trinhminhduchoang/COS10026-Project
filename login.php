2<?php
session_start();
require_once("settings.php");


$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    if (empty($user) || empty($pass)) {
        $error = "Please enter a username and password.";
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user, $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            
            if (password_verify($pass, $row['password'])) {
                
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header("Location:index_en.php");
                exit();
            } else {
                $error = "Invalid password. Please try again.";
            }
        } else {
            $error = "Invalid username or email. Please try again.";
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
    <div class="auth-card">
        <h2>Account Login</h2>
        
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Username or Email</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">Login</button>
        </form>
        
        <div class="link-text">
            No account? <a href="signup.php">Sign up now</a>
        </div>
    </div>
</body>
</html>