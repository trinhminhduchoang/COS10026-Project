<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "edutechies";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection is temporarily unavailable. Please try again later.");
}

$conn->set_charset("utf8mb4");
?>