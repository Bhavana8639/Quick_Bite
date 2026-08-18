<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'owner') {
    header("Location: ../auth/login.php"); exit;
}
$owner_id = $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT id FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
$restaurant_id = mysqli_fetch_assoc($res)['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $table_no = mysqli_real_escape_string($conn, $_POST['table_no']);
    mysqli_query($conn, "INSERT INTO tables(restaurant_id,table_no) VALUES($restaurant_id,'$table_no')");
}

$tables = mysqli_query($conn, "SELECT * FROM tables WHERE restaurant_id=$restaurant_id");
?>
<!doctype html>
<html>
<head><title>Tables</title></head>
<body>
<a href="dashboard.php">Back</a>
<h2>Tables</h2>
<form method="post">
    <label>Table No</label><input type="text" name="table_no" required>
    <button type="submit">Add</button>
</form>
<ul>
<?php while($row = mysqli_fetch_assoc($tables)): ?>
    <li><?= $row['table_no'] ?> (QR: <?= $row['qr_code'] ?>)</li>
<?php endwhile; ?>
</ul>
</body>
</html>
