<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') header('Location: ../auth/login.php');
$owner_id = $_SESSION['user']['id'];
$r = mysqli_query($conn, "SELECT id FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
if (mysqli_num_rows($r) == 0) { header('Location: restaurant.php'); exit; }
$rid = mysqli_fetch_assoc($r)['id'];

// date range filter (optional)
$from = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from']) : null;
$to   = isset($_GET['to']) ? mysqli_real_escape_string($conn, $_GET['to']) : null;

$where = "restaurant_id=$rid";
if ($from) $where .= " AND created_at >= '$from 00:00:00'";
if ($to)   $where .= " AND created_at <= '$to 23:59:59'";

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE $where ORDER BY created_at DESC");
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(total_amount),0) as total_sales FROM orders WHERE $where"))['total_sales'];
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Sales Report</title>
<link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <a href="dashboard.php">◀ Back</a>
  <h2>Sales Report</h2>
  <form method="get">
    <label>From: <input type="date" name="from" value="<?=$from?>"></label>
    <label>To: <input type="date" name="to" value="<?=$to?>"></label>
    <button type="submit">Filter</button>
  </form>
  <p>Total sales: ₹<?=number_format($total,2)?></p>
  <table>
    <tr><th>Order #</th><th>Date</th><th>Status</th><th>Amount</th></tr>
    <?php while($o = mysqli_fetch_assoc($orders)): ?>
      <tr>
        <td><?=$o['id']?></td>
        <td><?=$o['created_at']?></td>
        <td><?=$o['status']?></td>
        <td>₹<?=number_format($o['total_amount'],2)?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body></html>
