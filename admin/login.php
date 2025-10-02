<?php
session_start();
include("../config/db.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    } else {
        $error = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đăng nhập Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Đăng nhập quản trị</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Tài khoản"><br>
        <input type="password" name="password" placeholder="Mật khẩu"><br>
        <button type="submit" name="login">Đăng nhập</button>
    </form>
    <p style="color:red;"><?= isset($error) ? $error : '' ?></p>
</div>
</body>
</html>
