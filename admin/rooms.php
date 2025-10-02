<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Thêm phòng
if (isset($_POST['add'])) {
    $name = $_POST['room_name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $sql = "INSERT INTO rooms (room_name, price, description) VALUES ('$name','$price','$desc')";
    $conn->query($sql);
}

// Xóa phòng
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM rooms WHERE id=$id");
}

$result = $conn->query("SELECT * FROM rooms");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản lý phòng</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Danh sách phòng</h2>
    <table>
        <tr>
            <th>ID</th><th>Tên phòng</th><th>Giá</th><th>Mô tả</th><th>Trạng thái</th><th>Hành động</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['room_name'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><a href="rooms.php?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa phòng này?')">Xóa</a></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Thêm phòng mới</h2>
    <form method="post">
        <input type="text" name="room_name" placeholder="Tên phòng"><br>
        <input type="number" name="price" placeholder="Giá"><br>
        <textarea name="description" placeholder="Mô tả"></textarea><br>
        <button type="submit" name="add">Thêm</button>
    </form>
</div>
</body>
</html>
