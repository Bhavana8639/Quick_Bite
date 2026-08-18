<?php
session_start
require '../config/db.php';
require '../lib/phpqrcode/qrlib.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'owner') {
    header("Location: ../auth/login.php"); exit;
}

$owner_id = $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT id FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
$restaurant_id = mysqli_fetch_assoc($res)['id'] ?? 0;

$tables = mysqli_query($conn, "SELECT * FROM tables WHERE restaurant_id=$restaurant_id");

while ($row = mysqli_fetch_assoc($tables)) {
    $table_id = $row['id'];
    $url = "http://localhost/quickbite/customer/menu.php?restaurant_id=$restaurant_id&table_id=$table_id";
    $file = "../qrcodes/table_$table_id.png";
    QRcode::png($url, $file, QR_ECLEVEL_L, 4);
    mysqli_query($conn, "UPDATE tables SET qr_code='$file' WHERE id=$table_id");
}
echo "QR codes generated!";
echo "<a href='tables.php'>Back</a>";
