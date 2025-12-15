<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Halo, <?php echo $_SESSION['username']; ?></h2>
<br>
<a href="logout.php">Logout</a>

</body>
</html>
