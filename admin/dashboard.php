<?php
session_start();
include("../config/db.php");

// Nếu chưa đăng nhập thì quay lại login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Lấy thống kê
$room_count = $conn->query("SELECT COUNT(*) AS total FROM rooms")->fetch_assoc()['total'];
$customer_count = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc()['total'];
$booking_count = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];

$pending_booking = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status='pending'")->fetch_assoc()['total'];
$confirmed_booking = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status='confirmed'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .card-container {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .card h3 {
            margin: 0;
            color: #2c3e50;
        }
        .logout {
            float: right;
            margin-top: -40px;
        }
        .logout a {
            padding: 6px 12px;
            background: #e74c3c;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .logout a:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Xin chào, <?= $_SESSION['admin'] ?> 👋</h2>
    <div class="logout">
        <a href="logout.php">Đăng xuất</a>
    </div>

    <div class="card-container">
        <div class="card">
            <h3><?= $room_count ?></h3>
            <p>Tổng số phòng</p>
        </div>
        <div class="card">
            <h3><?= $customer_count ?></h3>
            <p>Tổng khách hàng</p>
        </div>
        <div class="card">
            <h3><?= $booking_count ?></h3>
            <p>Tổng lượt đặt phòng</p>
        </div>
    </div>

    <div class="card-container">
        <div class="card">
            <h3><?= $pending_booking ?></h3>
            <p>Đặt phòng đang chờ</p>
        </div>
        <div class="card">
            <h3><?= $confirmed_booking ?></h3>
            <p>Đặt phòng đã xác nhận</p>
        </div>
    </div>

    <h3>Điều hướng nhanh</h3>
    <ul>
        <li><a href="rooms.php">Quản lý phòng</a></li>
        <li><a href="customers.php">Quản lý khách hàng</a></li>
        <li><a href="bookings.php">Quản lý đặt phòng</a></li>
    </ul>
</div>
</body>
</html>
