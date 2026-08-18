<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'owner') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!doctype html>
<html>
<head><title>Owner Dashboard</title></head>
<body>
<h2>Welcome, <?= $_SESSION['user']['name'] ?></h2>
<ul>
    <li><a href="restaurant.php">Manage Restaurant</a></li>
    <li><a href="menu.php">Manage Menu</a></li>
    <li><a href="tables.php">Manage Tables</a></li>
    <li><a href="qr_generate.php">Generate QR Codes</a></li>
    <li><a href="../auth/logout.php">Logout</a></li>
</ul>
</body>
</html>
