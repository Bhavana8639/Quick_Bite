<?php
require '../config/db.php';

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role  = $_POST['role']; // owner, customer, chef

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already exists!";
    } else {
        $sql = "INSERT INTO users(name,email,password,role) VALUES('$name','$email','$pass','$role')";
        if (mysqli_query($conn, $sql)) {
            $msg = "Registration successful. <a href='login.php'>Login</a>";
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html>
<head><title>Register</title></head>
<body>
<h2>Register</h2>
<p style="color:red;"><?= $msg ?></p>
<form method="post">
    <label>Name</label><input type="text" name="name" required><br>
    <label>Email</label><input type="email" name="email" required><br>
    <label>Password</label><input type="password" name="password" required><br>
    <label>Role</label>
    <select name="role">
        <option value="customer">Customer</option>
        <option value="owner">Owner</option>
        <option value="chef">Chef</option>
    </select><br>
    <button type="submit">Register</button>
</form>
</body>
</html>
