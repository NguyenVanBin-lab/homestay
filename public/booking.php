<?php
include("../config/db.php");

if (isset($_POST['book'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $room_id = $_POST['room_id'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    // lưu khách
    if ($conn->query("INSERT INTO customers (name, phone, email) VALUES ('$name','$phone','$email')")) {
        $customer_id = $conn->insert_id;

        // lưu booking
        $sql = "INSERT INTO bookings (customer_id, room_id, checkin, checkout) VALUES ('$customer_id','$room_id','$checkin','$checkout')";
        if ($conn->query($sql)) {
            echo "<p style='color:green'>Đặt phòng thành công!</p>";
        } else {
            echo "<p style='color:red'>Lỗi khi lưu booking: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red'>Lỗi khi lưu khách: " . $conn->error . "</p>";
    }
}

$room_id = $_GET['room_id'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đặt phòng</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Form đặt phòng</h2>
    <form method="post">
        <input type="hidden" name="room_id" value="<?= $room_id ?>">
        Họ tên: <input type="text" name="name"><br>
        SĐT: <input type="text" name="phone"><br>
        Email: <input type="email" name="email"><br>
        Ngày đến: <input type="date" name="checkin"><br>
        Ngày đi: <input type="date" name="checkout"><br>
        <button type="submit" name="book">Đặt phòng</button>
    </form>
</div>
</body>
</html>
