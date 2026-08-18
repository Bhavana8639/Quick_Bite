<?php
session_start
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'chef') header('Location: ../auth/login.php');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Chef Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<script>
function refreshOrders(){ location.href='orders.php'; }
setInterval(refreshOrders, 10000); // auto refresh every 10s to see new orders
</script>
</head>
<body>
  <header>
    <h1>Chef Dashboard</h1>
    <a href="../auth/logout.php">Logout</a>
  </header>
  <main>
    <p><a href="orders.php">See Orders</a> — this page will refresh every 10 seconds.</p>
  </main>
</body></html>
