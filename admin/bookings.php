<?php
session_start();
// Khuyến nghị: Dùng hằng số (constants) hoặc biến môi trường cho đường dẫn
include("../config/db.php"); // Giả định db.php chứa $conn

// Nếu chưa đăng nhập thì quay lại login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Hàm cập nhật trạng thái Booking và Room (Sử dụng Prepared Statements)
function updateBookingStatus($conn, $booking_id, $booking_status, $room_status) {
    // Cập nhật trạng thái booking
    $stmt_booking = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt_booking->bind_param("si", $booking_status, $booking_id);
    $success = $stmt_booking->execute();
    $stmt_booking->close();

    // [THAY ĐỔI] Không cần cập nhật trạng thái của bảng `rooms` nữa
    // vì chúng ta đã có số lượng. Việc phòng có sẵn hay không
    // sẽ được quyết định bằng cách đếm các booking đang hoạt động.
    return $success;
}

// Xử lý Hành động (Xác nhận/Hủy)
if (isset($_GET['confirm']) && is_numeric($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
    if (updateBookingStatus($conn, $id, 'confirmed', 'booked')) {
        $_SESSION['message'] = "Xác nhận đặt phòng thành công!";
    }
    header("Location: bookings.php");
    exit();
}

if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    if (updateBookingStatus($conn, $id, 'cancelled', 'available')) {
        $_SESSION['message'] = "Hủy đặt phòng thành công!";
    }
    header("Location: bookings.php");
    exit();
}

if (isset($_GET['complete']) && is_numeric($_GET['complete'])) {
    $id = (int)$_GET['complete'];
    $stmt_complete = $conn->prepare("UPDATE bookings SET status = 'completed' WHERE id = ?");
    $stmt_complete->bind_param("i", $id);
    $stmt_complete->execute();
    header("Location: bookings.php");
    exit();
}

// Lấy danh sách booking
// Sử dụng AS để alias các cột trùng tên
$sql = "SELECT b.id AS booking_id, c.name AS customer_name, c.phone, r.room_name, b.checkin, b.checkout, b.status
        FROM bookings b
        JOIN customers c ON b.customer_id = c.id
        JOIN rooms r ON b.room_id = r.id
        ORDER BY b.id DESC";
$result = $conn->query($sql);

/**
 * Dịch trạng thái sang tiếng Việt.
 * @param string $status Trạng thái tiếng Anh.
 * @return string Trạng thái tiếng Việt.
 */
function translate_status_to_vietnamese($status) {
    switch (strtolower($status)) {
        case 'pending': return 'Đang chờ';
        case 'confirmed': return 'Đã xác nhận';
        case 'cancelled': return 'Đã hủy';
        case 'completed': return 'Đã hoàn thành';
        default: return htmlspecialchars($status);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đặt phòng (Bookings)</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="includes/admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container admin-area">
    <div class="layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        <div class="main-panel">
    <?php if(isset($_SESSION['message'])): ?>
        <div class="message">
            <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); // Xóa thông báo sau khi hiển thị ?>
    <?php endif; ?>

    <h2>Quản lý Đặt phòng (Bookings)</h2>
    
    <div style="overflow-x: auto;"> <table>
            <thead>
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
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()){
                        $status_class = "status-" . strtolower($row['status']);
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['booking_id']) ?></td>
                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['room_name']) ?></td>
                            <td><?= htmlspecialchars(date("d/m/Y", strtotime($row['checkin']))) ?></td>
                            <td><?= htmlspecialchars(date("d/m/Y", strtotime($row['checkout']))) ?></td>
                            <td>
                                <span class="status-badge <?= $status_class ?>">
                                    <?= translate_status_to_vietnamese($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['status'] == 'pending'){ ?>
                                    <a class="btn-action btn-confirm" href="bookings.php?confirm=<?= $row['booking_id'] ?>" onclick="return confirm('Xác nhận đặt phòng này?');">Xác nhận</a>
                                    <a class="btn-action btn-cancel" href="bookings.php?cancel=<?= $row['booking_id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn HỦY đặt phòng này?');">Huỷ</a>
                                <?php } elseif ($row['status'] == 'confirmed') { ?>
                                    <a class="btn-action btn-primary" href="bookings.php?complete=<?= $row['booking_id'] ?>" onclick="return confirm('Đánh dấu đơn này là đã hoàn thành?');">Hoàn thành</a>
                                    <?php if (strtotime($row['checkout']) > time()): ?>
                                        <!-- Thêm nút Trả phòng sớm nếu ngày checkout vẫn chưa tới -->
                                        <a class="btn-action btn-info" href="bookings.php?complete=<?= $row['booking_id'] ?>" onclick="return confirm('Xác nhận khách hàng trả phòng sớm? Đơn hàng sẽ được chuyển sang trạng thái Hoàn thành.');">Trả phòng sớm</a>
                                    <?php endif; ?>
                                <?php } else { ?>
                                    <span style="color:rgb(74, 5, 247);">Hoàn tất</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php 
                    } 
                } else {
                    echo '<tr><td colspan="8" style="text-align: center; padding: 20px;">Không có đặt phòng nào.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    
    </div>
        </div> <!-- end main-panel -->
    </div> <!-- end layout -->
</div>
</body>
</html>

 
