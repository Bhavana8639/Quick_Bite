<?php
require '../config/db.php';
$order_id = intval($_GET['order_id']);
?>
<!doctype html>
<html>
<head><title>Order Success</title></head>
<body>
<h2>Order placed successfully!</h2>
<p>Your Order ID: <?= $order_id ?></p>
<a href="bill.php?order_id=<?= $order_id ?>">View Bill</a>
</body>
</html>
