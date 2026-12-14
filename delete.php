<?php
require "auth.php";
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = $_POST["matric"] ?? "";
    if ($matric !== $_SESSION["matric"]) {          // cannot delete your own account
        $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
        $stmt->bind_param("s", $matric);
        $stmt->execute();
    }
}
header("Location: users.php");
exit;
