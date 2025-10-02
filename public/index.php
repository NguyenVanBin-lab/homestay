<?php include("../config/db.php"); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Homestay Luxury</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Homestay Sang Trọng</h2>

    <!-- Form tìm kiếm -->
    <div class="search-box">
        <form method="get">
            Ngày đến: <input type="date" name="checkin" required>
            Ngày đi: <input type="date" name="checkout" required>
            <button type="submit" name="search">Tìm phòng trống</button>
        </form>
    </div>

    <!-- Danh sách phòng -->
    <div class="room-list">
        <div class="room-card">
            <img src="../assets/img/room1.png" alt="Phòng VIP 1">
            <h3>Phòng Tổng Thống</h3>
            <p>Giá: 5,000,000 VND/đêm</p>
            <p>Phòng sang trọng với nội thất đẳng cấp, view biển tuyệt đẹp.</p>
            <a class="btn" href="booking.php?room_id=1">Đặt ngay</a>
        </div>

        <div class="room-card">
            <img src="../assets/img/room2.png" alt="Phòng VIP 2">
            <h3>Phòng Hoàng Gia</h3>
            <p>Giá: 3,500,000 VND/đêm</p>
            <p>Không gian rộng rãi, nội thất phong cách châu Âu, dịch vụ hạng sang.</p>
            <a class="btn" href="booking.php?room_id=2">Đặt ngay</a>
        </div>

        <div class="room-card">
            <img src="../assets/img/room3.png" alt="Phòng VIP 3">
            <h3>Phòng Deluxe</h3>
            <p>Giá: 2,000,000 VND/đêm</p>
            <p>Thiết kế hiện đại, tiện nghi đầy đủ, phù hợp cặp đôi & gia đình nhỏ.</p>
            <a class="btn" href="booking.php?room_id=3">Đặt ngay</a>
        </div>
    </div>
</div>
</body>
</html>
