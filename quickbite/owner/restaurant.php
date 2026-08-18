<?php
require '../config/db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'owner') {
    header("Location: ../auth/login.php"); exit;
}

$owner_id = $_SESSION['user']['id'];
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $addr = mysqli_real_escape_string($conn, $_POST['address']);
    $res = mysqli_query($conn, "SELECT * FROM restaurants WHERE owner_id=$owner_id");
    if (mysqli_num_rows($res) > 0) {
        mysqli_query($conn, "UPDATE restaurants SET name='$name', address='$addr' WHERE owner_id=$owner_id");
        $msg = "Updated successfully!";
    } else {
        mysqli_query($conn, "INSERT INTO restaurants(owner_id,name,address) VALUES($owner_id,'$name','$addr')");
        $msg = "Restaurant created!";
    }
}

$r = mysqli_query($conn, "SELECT * FROM restaurants WHERE owner_id=$owner_id LIMIT 1");
$row = mysqli_fetch_assoc($r);
?>
<!doctype html>
<html>
<head><title>Restaurant</title></head>
<body>
<a href="dashboard.php">Back</a>
<h2>Restaurant Info</h2>
<p><?= $msg ?></p>
<form method="post">
    <label>Name</label><input type="text" name="name" value="<?= $row['name'] ?? '' ?>"><br>
    <label>Address</label><input type="text" name="address" value="<?= $row['address'] ?? '' ?>"><br>
    <button type="submit">Save</button>
</form>
</body>
</html>
