<?php
// Database connection (XAMPP default: user root, no password)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Lab_5b";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $user, $pass, $db);
} catch (mysqli_sql_exception $e) {
    die("Database connection failed. Is MySQL running and does Lab_5b exist?");
}
