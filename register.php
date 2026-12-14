<?php
require "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric   = trim($_POST["matric"] ?? "");
    $name     = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $role     = $_POST["role"] ?? "";

    if ($matric === "" || $name === "" || $password === "" || !in_array($role, ["student", "lecturer"])) {
        $message = "<p class='error'>Please fill in all fields.</p>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // never store plain passwords
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        try {
            $stmt->bind_param("ssss", $matric, $name, $hash, $role);
            $stmt->execute();
            $message = "<p class='ok'>Registration successful. <a href='login.php'>Login</a> now.</p>";
        } catch (mysqli_sql_exception $e) {
            $message = "<p class='error'>Matric already registered.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Registration</h2>
<?php echo $message; ?>
<form method="post" action="register.php">
  <label>Matric: <input type="text" name="matric" maxlength="10" required></label><br>
  <label>Name: <input type="text" name="name" maxlength="100" required></label><br>
  <label>Password: <input type="password" name="password" required></label><br>
  <label>Role:
    <select name="role" required>
      <option value="">Please select</option>
      <option value="student">student</option>
      <option value="lecturer">lecturer</option>
    </select>
  </label><br>
  <input type="submit" value="Submit">
</form>
<p>Already registered? <a href="login.php">Login</a></p>
</body>
</html>
