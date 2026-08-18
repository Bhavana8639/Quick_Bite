<?php
require '../config/db.php';
$order = null;
if (isset($_GET['order_id'])) {
    $oid = intval($_GET['order_id']);
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT o.*, r.name as rname FROM orders o LEFT JOIN restaurants r ON o.restaurant_id=r.id WHERE o.id=$oid LIMIT 1"));
    if ($order) {
        $items = mysqli_query($conn, "SELECT oi.*, m.item_name FROM order_items oi JOIN menu m ON oi.menu_id=m.id WHERE oi.order_id=$oid");
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Order Status</title>
<link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <a href="../index.php">◀ Home</a>
  <h2>Order Status</h2>
  <form method="get">
    <label>Enter Order ID: <input name="order_id" value="<?=htmlspecialchars($_GET['order_id']??'')?>"></label>
    <button type="submit">Check</button>
  </form>

  <?php if($order): ?>
    <h3>Order #<?=$order['id']?> — <?=htmlspecialchars($order['rname'])?></h3>
    <p>Status: <strong><?=$order['status']?></strong></p>
    <table>
      <tr><th>Item</th><th>Qty</th><th>Price</th></tr>
      <?php while($it = mysqli_fetch_assoc($items)): ?>
        <tr>
          <td><?=htmlspecialchars($it['item_name'])?></td>
          <td><?=$it['quantity']?></td>
          <td>₹<?=number_format($it['price'],2)?></td>
        </tr>
      <?php endwhile; ?>
      <tr><td colspan="2">Total</td><td>₹<?=number_format($order['total_amount'],2)?></td></tr>
    </table>
  <?php elseif(isset($_GET['order_id'])): ?>
    <p>No order found with that ID.</p>
  <?php endif; ?>
</body></html>
