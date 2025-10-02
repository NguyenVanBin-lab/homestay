<?php
session_start();
include("../config/db.php");

// Nếu chưa đăng nhập thì quay lại login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Xác nhận booking
if (isset($_GET['confirm'])) {
    $id = $_GET['confirm'];
    $conn->query("UPDATE bookings SET status='confirmed' WHERE id=$id");

    // cập nhật trạng thái phòng thành 'booked'
    $room_id = $conn->query("SELECT room_id FROM bookings WHERE id=$id")->fetch_assoc()['room_id'];
    $conn->query("UPDATE rooms SET status='booked' WHERE id=$room_id");
}

// Hủy booking
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$id");

    // cập nhật trạng thái phòng thành 'available' nếu bị hủy
    $room_id = $conn->query("SELECT room_id FROM bookings WHERE id=$id")->fetch_assoc()['room_id'];
    $conn->query("UPDATE rooms SET status='available' WHERE id=$room_id");
}

// Lấy danh sách booking
$sql = "SELECT b.id, c.name, c.phone, r.room_name, b.checkin, b.checkout, b.status
        FROM bookings b
        JOIN customers c ON b.customer_id = c.id
        JOIN rooms r ON b.room_id = r.id
        ORDER BY b.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản lý đặt phòng</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .btn-action {
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            margin: 2px;
        }
        .btn-confirm { background: #27ae60; }
        .btn-cancel { background: #e74c3c; }
        .btn-confirm:hover { background: #2ecc71; }
        .btn-cancel:hover { background: #c0392b; }
    </style>
</head>
<body>
<div class="container">
    <h2>Danh sách đặt phòng</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>SĐT</th>
            <th>Phòng</th>
            <th>Ngày đến</th>
            <th>Ngày đi</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['room_name'] ?></td>
            <td><?= $row['checkin'] ?></td>
            <td><?= $row['checkout'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if($row['status']=='pending'){ ?>
                    <a class="btn-action btn-confirm" href="bookings.php?confirm=<?= $row['id'] ?>">Xác nhận</a>
                    <a class="btn-action btn-cancel" href="bookings.php?cancel=<?= $row['id'] ?>">Huỷ</a>
                <?php } else { ?>
                    Không có
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="dashboard.php">⬅ Quay lại Dashboard</a></p>
</div>
</body>
</html>
