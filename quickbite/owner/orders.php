<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
    header('Location: ../auth/login.php'); exit;
}
$owner_id = $_SESSION['user']['id'];
$r = mysqli_query($conn, "SELECT id FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
if (mysqli_num_rows($r) === 0) { header('Location: restaurant.php'); exit; }
$rid = mysqli_fetch_assoc($r)['id'];

// handle status update (owner can mark served or cancel)
if (isset($_GET['id']) && isset($_GET['action'])) {
    $oid = intval($_GET['id']);
    $action = $_GET['action'];
    $allowed = ['pending','cooking','ready','served','cancelled'];
    if (in_array($action, $allowed)) {
        mysqli_query($conn, "UPDATE orders SET status='$action' WHERE id=$oid AND restaurant_id=$rid");
    }
    header('Location: orders.php'); exit;
}

// fetch orders for this restaurant
$orders = mysqli_query($conn, "SELECT o.*, u.name as customer_name FROM orders o LEFT JOIN users u ON o.customer_id=u.id WHERE o.restaurant_id=$rid ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Owner - Orders</title>
<link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <a href="dashboard.php">◀ Back</a>
  <h2>Orders</h2>
  <ul>
    <?php while($o = mysqli_fetch_assoc($orders)): ?>
      <li>
        <strong>Order #<?=$o['id']?></strong> — ₹<?=number_format($o['total_amount'],2)?> — <?=$o['status']?>
        <br>Customer: <?=htmlspecialchars($o['customer_name']??'Guest')?> — <?=$o['created_at']?>
        <br>
        <a href="view_order.php?id=<?=$o['id']?>">View Items</a> |
        <a href="?id=<?=$o['id']?>&action=cooking">Mark Cooking</a> |
        <a href="?id=<?=$o['id']?>&action=ready">Mark Ready</a> |
        <a href="?id=<?=$o['id']?>&action=served">Mark Served</a> |
        <a href="?id=<?=$o['id']?>&action=cancelled" onclick="return confirm('Cancel this order?')">Cancel</a>
      </li>
    <?php endwhile; ?>
  </ul>
</body>
</html>
