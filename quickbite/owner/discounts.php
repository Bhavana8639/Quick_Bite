<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') header('Location: ../auth/login.php');
$owner_id = $_SESSION['user']['id'];
$r = mysqli_query($conn, "SELECT id FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
if (mysqli_num_rows($r) == 0) { header('Location: restaurant.php'); exit; }
$rid = mysqli_fetch_assoc($r)['id'];
$msg='';

// update discount
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['menu_id'])) {
    $mid = intval($_POST['menu_id']);
    $disc = floatval($_POST['discount']);
    if ($disc < 0) $disc = 0;
    if ($disc > 100) $disc = 100;
    mysqli_query($conn, "UPDATE menu SET discount=$disc WHERE id=$mid AND restaurant_id=$rid");
    $msg = 'Updated discount';
}

// fetch items
$items = mysqli_query($conn, "SELECT * FROM menu WHERE restaurant_id=$rid ORDER BY item_name");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Manage Discounts</title>
<link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <a href="dashboard.php">◀ Back</a>
  <h2>Discounts / Offers</h2>
  <?php if($msg) echo "<p class='success'>$msg</p>"; ?>
  <table>
    <tr><th>Item</th><th>Price</th><th>Discount %</th><th>Action</th></tr>
    <?php while($it = mysqli_fetch_assoc($items)): ?>
      <tr>
        <td><?=htmlspecialchars($it['item_name'])?></td>
        <td>₹<?=number_format($it['price'],2)?></td>
        <form method="post">
          <td><input type="number" name="discount" min="0" max="100" step="0.1" value="<?=$it['discount']?>"></td>
          <td>
            <input type="hidden" name="menu_id" value="<?=$it['id']?>">
            <button type="submit">Update</button>
          </td>
        </form>
      </tr>
    <?php endwhile; ?>
  </table>
</body></html>
