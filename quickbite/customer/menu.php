<?php
require '../config/db.php';

$restaurant_id = intval($_GET['restaurant_id'] ?? 0);
$table_id = intval($_GET['table_id'] ?? 0);

$res = mysqli_query($conn, "SELECT * FROM restaurants WHERE id=$restaurant_id");
$restaurant = mysqli_fetch_assoc($res);

$items = mysqli_query($conn, "SELECT * FROM menu WHERE restaurant_id=$restaurant_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = intval($_POST['item_id']);
    $_SESSION['cart'][] = $item_id;
    header("Location: cart.php?restaurant_id=$restaurant_id&table_id=$table_id");
    exit;
}
?>
<!doctype html>
<html>
<head><title>Menu</title></head>
<body>
<h2><?= $restaurant['name'] ?> - Menu</h2>
<ul>
<?php while ($row = mysqli_fetch_assoc($items)): ?>
    <li>
        <?= $row['item_name'] ?> - ₹<?= $row['price'] ?>
        <form method="post" style="display:inline">
            <input type="hidden" name="item_id" value="<?= $row['id'] ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </li>
<?php endwhile; ?>
</ul>
<a href="cart.php?restaurant_id=<?= $restaurant_id ?>&table_id=<?= $table_id ?>">View Cart</a>
</body>
</html>
