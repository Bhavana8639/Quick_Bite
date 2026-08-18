<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'owner') {
    header("Location: ../auth/login.php"); exit;
}
$owner_id = $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT id FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
$restaurant_id = mysqli_fetch_assoc($res)['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item = mysqli_real_escape_string($conn, $_POST['item']);
    $price = floatval($_POST['price']);
    mysqli_query($conn, "INSERT INTO menu(restaurant_id,item_name,price,discount) VALUES($restaurant_id,'$item',$price,0)");
}

$items = mysqli_query($conn, "SELECT * FROM menu WHERE restaurant_id=$restaurant_id");
?>
<!doctype html>
<html>
<head><title>Menu</title></head>
<body>
<a href="dashboard.php">Back</a>
<h2>Menu</h2>
<form method="post">
    <label>Item</label><input type="text" name="item" required>
    <label>Price</label><input type="number" step="0.01" name="price" required>
    <button type="submit">Add</button>
</form>
<ul>
<?php while($row = mysqli_fetch_assoc($items)): ?>
    <li><?= $row['item_name'] ?> - ₹<?= $row['price'] ?></li>
<?php endwhile; ?>
</ul>
</body>
</html>
