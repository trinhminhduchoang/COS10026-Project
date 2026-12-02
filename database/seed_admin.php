<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/settings.php';

$username = 'admin';
$email = 'admin@edutechies.local';
$passwordHash = password_hash('admin', PASSWORD_DEFAULT); // mã hóa mk

$check = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
if (!$check) {
    throw new RuntimeException('Unable to prepare administrator lookup: ' . $conn->error);
}
$check->bind_param('ss', $username, $email);
if (!$check->execute()) {
    throw new RuntimeException('Unable to check administrator account: ' . $check->error);
}
$check->store_result();

if ($check->num_rows > 0) {
    echo "An account with the administrator username or email already exists; no changes made." . PHP_EOL;
    $check->close();
    $conn->close();
    exit;
}
$check->close();

$insert = $conn->prepare(
    "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'manager')"
);
if (!$insert) {
    throw new RuntimeException('Unable to prepare administrator creation: ' . $conn->error);
}
$insert->bind_param('sss', $username, $email, $passwordHash);
if (!$insert->execute()) {
    throw new RuntimeException('Unable to create administrator account: ' . $insert->error);
}

echo "Marker account created (username: admin, password: admin). Change it after assessment." . PHP_EOL;
$insert->close();
$conn->close();
?>
