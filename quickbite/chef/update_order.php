<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'chef') {
    header("Location: ../auth/login.php"); exit;
}

$id = intval($_GET['id']);
$status = mysqli_real_escape_string($conn, $_GET['status']);

mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
header("Location: orders.php");
exit;
