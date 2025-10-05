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
        body {
        background: url('../assets/img/bg2.png') no-repeat center center fixed;

    background-size: cover; /* Ảnh phủ toàn màn hình */
    color: #fff; /* Chữ mặc định màu trắng để nổi bật trên nền */
    line-height: 1.6;
            font-family: "Poppins", sans-serif;
        
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            padding: 40px;
            animation: fadeIn 0.6s ease-in-out;
        }

        h2 {
            font-size: 26px;
            color: #34495e;
        }

        .btn-main {
            padding: 10px 18px;
            background: #3498db;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s ease;
        }
        .btn-main:hover {
            background: #2980b9;
            transform: scale(1.05);
        }

        .logout {
            float: right;
            margin-top: -40px;
        }
        .logout a {
            padding: 8px 16px;
            background: #e74c3c;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s ease;
        }
        .logout a:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .card-container {
            display: flex;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .card {
            flex: 1;
            background: linear-gradient(135deg, #f5d020, #f53803);
            color: white;
            padding: 30px 20px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:nth-child(2) {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .card:nth-child(3) {
            background: linear-gradient(135deg, #00b09b, #96c93d);
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .card h3 {
            margin: 0;
            font-size: 32px;
            font-weight: bold;
        }
        .card p {
            margin-top: 8px;
            font-size: 16px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin-top: 25px;
        }
        ul li {
            margin: 10px 0;
        }
        ul li a {
            display: inline-block;
            background: #2ecc71;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s ease;
        }
        ul li a:hover {
            background: #27ae60;
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container">
    <a href="../public/index.php" class="btn-main" style="display:inline-block;margin-bottom:24px;">🏠 Về trang chính</a>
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

    <h3>🧭 Điều hướng nhanh</h3>
    <ul>
        <li><a href="rooms.php">Quản lý phòng</a></li>
        <li><a href="customers.php">Quản lý khách hàng</a></li>
        <li><a href="bookings.php">Quản lý đặt phòng</a></li>
    </ul>
</div>
</body>
</html>
