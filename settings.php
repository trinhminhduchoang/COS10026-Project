<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "edutechies";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>