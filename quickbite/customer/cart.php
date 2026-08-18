<?php
require '../config/db.php';

$restaurant_id = intval($_GET['restaurant_id']);
$table_id = intval($_GET['table_id']);

$cart = $_SESSION['cart'] ?? [];

if (isset($_POST['clear'])) {
    $_SESSION['cart'] = [];
    $cart = [];
}

if (isset($_POST['checkout'])) {
    header("Location: order.php?restaurant_id=$restaurant_id&table_id=$table_id");
    exit;
}

$items = [];
$total = 0;
if ($cart) {
    $ids = implode(",", $cart);
    $res = mysqli_query($conn, "SELECT * FROM menu WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $items[] = $row;
        $total += $row['price'];
    }
}
?>
<!doctype html>
<html>
<head><title>Cart</title></head>
<body>
<h2>Cart</h2>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= $item['item_name'] ?> - ₹<?= $item['price'] ?></li>
<?php endforeach; ?>
</ul>
<p>Total: ₹<?= $total ?></p>
<form method="post">
    <button name="clear">Clear Cart</button>
    <button name="checkout">Checkout</button>
</form>
<a href="menu.php?restaurant_id=<?= $restaurant_id ?>&table_id=<?= $table_id ?>">Back to Menu</a>
</body>
</html>
