<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'chef') {
    header("Location: ../auth/login.php"); exit;
}

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE status='pending' OR status='cooking'");
?>
<!doctype html>
<html>
<head><title>Chef Orders</title></head>
<body>
<h2>Incoming Orders</h2>
<table border="1">
<tr><th>ID</th><th>Table</th><th>Total</th><th>Status</th><th>Action</th></tr>
<?php while ($row = mysqli_fetch_assoc($orders)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['table_id'] ?></td>
    <td>₹<?= $row['total'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="update_order.php?id=<?= $row['id'] ?>&status=cooking">Start Cooking</a> | 
        <a href="update_order.php?id=<?= $row['id'] ?>&status=completed">Complete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
