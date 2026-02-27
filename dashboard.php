<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>DishCovery | Dashboard</title>
</head>
<body>
<h1>Welcome to DishCovery, <?= $_SESSION["user"]; ?> 🍽️</h1>
<a href="logout.php">Logout</a>
</body>
</html>
