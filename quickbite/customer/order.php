<?php
require '../config/db.php';

$restaurant_id = intval($_GET['restaurant_id']);
$table_id = intval($_GET['table_id']);
$customer_id = $_SESSION['user']['id'];

$cart = $_SESSION['cart'] ?? [];

if (!$cart) {
    header("Location: menu.php?restaurant_id=$restaurant_id&table_id=$table_id");
    exit;
}

$ids = implode(",", $cart);
$res = mysqli_query($conn, "SELECT * FROM menu WHERE id IN ($ids)");
$total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($res)) {
    $items[] = $row;
    $total += $row['price'];
}

$sql = "INSERT INTO orders(customer_id,restaurant_id,table_id,total,status) VALUES($customer_id,$restaurant_id,$table_id,$total,'pending')";
mysqli_query($conn, $sql);
$order_id = mysqli_insert_id($conn);

foreach ($items as $item) {
    mysqli_query($conn, "INSERT INTO order_items(order_id,item_id,price) VALUES($order_id,{$item['id']},{$item['price']})");
}

$_SESSION['cart'] = [];
header("Location: ordersuccess.php?order_id=$order_id");
exit;
