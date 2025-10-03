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
    // 1. Lấy room_id
    $stmt_select = $conn->prepare("SELECT room_id FROM bookings WHERE id = ?");
    $stmt_select->bind_param("i", $booking_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows === 0) {
        return false; // Booking không tồn tại
    }
    $room_id = $result->fetch_assoc()['room_id'];
    $stmt_select->close();

    // 2. Cập nhật trạng thái booking
    $stmt_booking = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt_booking->bind_param("si", $booking_status, $booking_id);
    $stmt_booking->execute();
    $stmt_booking->close();

    // 3. Cập nhật trạng thái phòng
    $stmt_room = $conn->prepare("UPDATE rooms SET status = ? WHERE id = ?");
    $stmt_room->bind_param("si", $room_status, $room_id);
    $stmt_room->execute();
    $stmt_room->close();
    
    return true;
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

// Lấy danh sách booking
// Sử dụng AS để alias các cột trùng tên
$sql = "SELECT b.id AS booking_id, c.name AS customer_name, c.phone, r.room_name, b.checkin, b.checkout, b.status
        FROM bookings b
        JOIN customers c ON b.customer_id = c.id
        JOIN rooms r ON b.room_id = r.id
        ORDER BY b.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đặt phòng VIP</title>
    <link rel="stylesheet" href="../assets/style.css"> 
    <style>
        /* ======================================= */
        /* CSS NÂNG CẤP GIAO DIỆN QUẢN TRỊ (ADMIN) */
        /* ======================================= */
        :root {
            --color-primary: #d4af37; /* Vàng Ánh Kim */
            --color-bg-dark: #2c3e50; /* Nền tối admin */
            --color-bg-light: #ecf0f1;
            --color-text-light: #ecf0f1;
            --color-text-dark: #34495e;
            --color-confirm: #27ae60;
            --color-cancel: #e74c3c;
            --color-pending: #f39c12;
        }

        body {
            background-color: #34495e; /* Màu nền quản trị tối */
            color: var(--color-text-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        .container {
            width: 95%;
            max-width: 1400px;
            margin: 40px auto;
            padding: 20px;
            background: #2c3e50;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        
        h2 {
            color: var(--color-primary);
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5rem;
            border-bottom: 3px solid var(--color-primary);
            padding-bottom: 10px;
        }

        /* Bảng dữ liệu */
        table {
            width: 100%;
            border-collapse: separate; /* Dùng separate để tạo border-radius */
            border-spacing: 0;
            background: #34495e;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        th {
            background: var(--color-primary);
            color: var(--color-text-dark);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        tr:nth-child(even) {
            background-color: #3d5469; /* Xen kẽ màu hàng */
        }

        tr:hover {
            background-color: #4b6584;
            transition: background-color 0.3s;
        }

        /* Trạng thái (Status Badge) */
        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            text-transform: capitalize;
        }
        .status-pending { background: var(--color-pending); color: white; }
        .status-confirmed { background: var(--color-confirm); color: white; }
        .status-cancelled { background: var(--color-cancel); color: white; }

        /* Nút hành động */
        .btn-action {
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            margin: 3px;
            font-weight: 600;
            transition: background 0.3s, transform 0.1s;
            display: inline-block;
            font-size: 0.9rem;
        }
        .btn-confirm { background: var(--color-confirm); }
        .btn-cancel { background: var(--color-cancel); }
        .btn-confirm:hover { background: #2ecc71; transform: translateY(-1px); }
        .btn-cancel:hover { background: #c0392b; transform: translateY(-1px); }

        /* Thông báo */
        .message {
            background-color: #2ecc71;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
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
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['status'] == 'pending'){ ?>
                                    <a class="btn-action btn-confirm" href="bookings.php?confirm=<?= $row['booking_id'] ?>" onclick="return confirm('Xác nhận đặt phòng này?');">Xác nhận</a>
                                    <a class="btn-action btn-cancel" href="bookings.php?cancel=<?= $row['booking_id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn HỦY đặt phòng này?');">Huỷ</a>
                                <?php } else { ?>
                                    <span style="color: #95a5a6;">Hoàn tất</span>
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

    <p style="margin-top: 20px;"><a href="dashboard.php" style="color: var(--color-primary); text-decoration: none; font-weight: bold;">
        ⬅ Quay lại Dashboard
    </a></p>
</div>
</body>
</html>
