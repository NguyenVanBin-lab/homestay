<?php
include("../config/db.php");
$rooms = $conn->query("SELECT * FROM rooms");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Homestay Luxury</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/img/logo.png" type="image/png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<body>
<div class="topbar-login">
    <a href="../admin/login.php" class="btn-login" style="text-decoration:none;">
        <span style="vertical-align:middle;margin-right:7px;">🔑</span>Đăng nhập
    </a>
    <a href="../admin/register.php" class="btn-register" style="text-decoration:none;">
        <span style="vertical-align:middle;margin-right:7px;">📝</span>Đăng ký
    </a>
</div>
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
        <?php while($row = $rooms->fetch_assoc()) { ?>
        <div class="room-card">
            <img src="../assets/img/<?= $row['img'] ? $row['img'] : 'room1.png' ?>" alt="<?= htmlspecialchars($row['room_name']) ?>">
            <h3><?= htmlspecialchars($row['room_name']) ?></h3>
            <p>Giá: <?= number_format($row['price'],0,',','.') ?> VND/đêm</p>
            <p><?= htmlspecialchars($row['description']) ?></p>
            <a class="btn" href="booking.php?room_id=<?= $row['id'] ?>">Đặt ngay</a>
        </div>
        <?php } ?>
    </div>
</div>
</body>

</html>
