<?php
session_start();
require "config.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric   = trim($_POST["matric"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"]   = $user["name"];
        $_SESSION["role"]   = $user["role"];
        header("Location: users.php");
        exit;
    }
    $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php if ($error !== "") { ?>
<p class="error"><?php echo $error; ?></p>
<?php } else { ?>
<h2>Login</h2>
<form method="post" action="login.php">
  <label>Matric: <input type="text" name="matric" required></label><br>
  <label>Password: <input type="password" name="password" required></label><br>
  <input type="submit" value="Login">
</form>
<?php } ?>
<p><a href="register.php">Register</a> here if you have not.</p>
</body>
</html>
