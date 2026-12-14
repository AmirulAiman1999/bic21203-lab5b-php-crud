<?php
require "auth.php";
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = $_POST["matric"] ?? "";
    $name   = trim($_POST["name"] ?? "");
    $role   = trim($_POST["role"] ?? "");
    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();
    header("Location: users.php");
    exit;
}

$matric = $_GET["matric"] ?? "";
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) {
    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Update User</h1>
<form method="post" action="update.php">
  <label>Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly></label><br>
  <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required></label><br>
  <label>Access Level <input type="text" name="role" value="<?php echo htmlspecialchars($user["role"]); ?>" required></label><br>
  <input type="submit" value="Update"> <a href="users.php">Cancel</a>
</form>
</body>
</html>
