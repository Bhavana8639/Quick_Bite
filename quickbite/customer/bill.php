<?php
require '../config/db.php';
$order_id = intval($_GET['order_id']);

$res = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id");
$order = mysqli_fetch_assoc($res);

$items = mysqli_query($conn, "SELECT m.item_name, oi.price 
    FROM order_items oi JOIN menu m ON oi.item_id=m.id WHERE oi.order_id=$order_id");
?>
<!doctype html>
<html>
<head><title>Bill</title></head>
<body>
<h2>Bill for Order #<?= $order['id'] ?></h2>
<ul>
<?php while ($row = mysqli_fetch_assoc($items)): ?>
    <li><?= $row['item_name'] ?> - ₹<?= $row['price'] ?></li>
<?php endwhile; ?>
</ul>
<p><strong>Total: ₹<?= $order['total'] ?></strong></p>
<p>Status: <?= ucfirst($order['status']) ?></p>
</body>
</html>
