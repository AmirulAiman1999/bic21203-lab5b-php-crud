<?php
require "auth.php";
require "config.php";
$result = $conn->query("SELECT matric, name, role FROM users ORDER BY matric");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<p>Logged in as <b><?php echo htmlspecialchars($_SESSION["name"]); ?></b> | <a href="logout.php">Logout</a></p>
<table>
<tr>
  <th>Matric</th>
  <th>Name</th>
  <th>Level</th>
  <th>Action</th>
</tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?php echo htmlspecialchars($row["matric"]); ?></td>
  <td><?php echo htmlspecialchars($row["name"]); ?></td>
  <td><?php echo htmlspecialchars($row["role"]); ?></td>
  <td>
    <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a>
    <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Delete this user?');">
      <input type="hidden" name="matric" value="<?php echo htmlspecialchars($row["matric"]); ?>">
      <button class="link" type="submit">Delete</button>
    </form>
  </td>
</tr>
<?php } ?>
</table>
</body>
</html>
