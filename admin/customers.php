<?php
session_start();
include("../config/db.php");

// Nếu chưa đăng nhập thì quay lại login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách khách hàng
$sql = "SELECT * FROM customers ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản lý khách hàng</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #3498db;
            color: white;
        }
        td, th {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .btn-back {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 12px;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-back:hover {
            background: #27ae60;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Danh sách khách hàng</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Số điện thoại</th>
            <th>Email</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['email'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <a class="btn-back" href="dashboard.php">⬅ Quay lại Dashboard</a>
</div>
</body>
</html>
