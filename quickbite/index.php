<?php
session_start();
?>
<!doctype html>
<html>
<head><title>Quick Bite</title></head>
<body>
<h1>Welcome to Quick Bite 🍴</h1>
<?php if (!isset($_SESSION['user'])): ?>
    <a href="auth/login.php">Login</a> | 
    <a href="auth/register.php">Register</a>
<?php else: ?>
    <p>Hello, <?= $_SESSION['user']['name'] ?> (<?= $_SESSION['user']['role'] ?>)</p>
    <?php if ($_SESSION['user']['role'] == 'owner'): ?>
        <a href="owner/dashboard.php">Go to Dashboard</a>
    <?php elseif ($_SESSION['user']['role'] == 'customer'): ?>
        <a href="customer/menu.php">View Menu</a>
    <?php else: ?>
        <a href="chef/orders.php">Chef Orders</a>
    <?php endif; ?>
    <br><a href="auth/logout.php">Logout</a>
<?php endif; ?>
</body>
</html>
