<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require '../config/db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();
        // Check password (assumes password is hashed in DB)
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user'] = $row;
            if ($row['role'] == "owner") {
                header("Location: ../owner/dashboard.php");
            } elseif ($row['role'] == "chef") {
                header("Location: ../chef/dashboard.php");
            } else {
                header("Location: ../customer/menu.php");
            }
            exit;
        } else {
            $msg = "Invalid password!";
        }
    } else {
        $msg = "No account found!";
    }
    $stmt->close();
}
?>
<!doctype html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>
<p style="color:red;"><?= htmlspecialchars($msg) ?></p>
<form method="post">
    <label>Email</label>
    <input type="email" name="email" required><br>
    <label>Password</label>
    <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</body>
</html>