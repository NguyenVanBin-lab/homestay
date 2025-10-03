<?php
session_start(); // Bắt đầu session để lưu thông báo
include("../config/db.php");

// Khai báo biến để lưu lỗi
$errors = [];
$success_message = '';

if (isset($_POST['book'])) {
    // 1. Lọc và chuẩn bị dữ liệu đầu vào
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $room_id = (int)$_POST['room_id'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    // 2. Xác thực dữ liệu cơ bản
    if (empty($name) || empty($phone) || empty($email) || empty($checkin) || empty($checkout)) {
        $errors[] = "Vui lòng điền đầy đủ tất cả các trường bắt buộc.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Địa chỉ Email không hợp lệ.";
    } elseif (strtotime($checkin) >= strtotime($checkout)) {
        $errors[] = "Ngày đi phải sau Ngày đến.";
    } elseif (strtotime($checkin) < strtotime(date('Y-m-d'))) {
        $errors[] = "Ngày đến không được là ngày trong quá khứ.";
    }

    // 3. Xử lý logic đặt phòng nếu không có lỗi
    if (empty($errors)) {
        // --- XỬ LÝ KHÁCH HÀNG ---
        // Kiểm tra xem khách hàng đã tồn tại chưa (qua email hoặc SĐT)
        $stmt_cust = $conn->prepare("SELECT id FROM customers WHERE email = ? OR phone = ?");
        $stmt_cust->bind_param("ss", $email, $phone);
        $stmt_cust->execute();
        $result_cust = $stmt_cust->get_result();

        if ($result_cust->num_rows > 0) {
            // Khách hàng đã tồn tại
            $customer_id = $result_cust->fetch_assoc()['id'];
            $stmt_cust->close();
        } else {
            // Khách hàng mới, TIẾN HÀNH LƯU VỚI PREPARED STATEMENTS
            $stmt_insert_cust = $conn->prepare("INSERT INTO customers (name, phone, email) VALUES (?, ?, ?)");
            $stmt_insert_cust->bind_param("sss", $name, $phone, $email);
            
            if ($stmt_insert_cust->execute()) {
                $customer_id = $stmt_insert_cust->insert_id;
            } else {
                $errors[] = "Lỗi hệ thống khi lưu thông tin khách hàng: " . $conn->error;
            }
            $stmt_insert_cust->close();
        }

        // --- XỬ LÝ BOOKING ---
        if (!empty($customer_id)) {
            // Lưu booking với Prepared Statements
            $stmt_booking = $conn->prepare("INSERT INTO bookings (customer_id, room_id, checkin, checkout, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt_booking->bind_param("iiss", $customer_id, $room_id, $checkin, $checkout);
            
            if ($stmt_booking->execute()) {
                $_SESSION['message'] = "Đặt phòng **THÀNH CÔNG!** Đơn hàng của bạn đang chờ xác nhận từ quản trị viên.";
                // Chuyển hướng để tránh lỗi submit form lại
                header("Location: " . $_SERVER['PHP_SELF'] . "?room_id=" . $room_id);
                exit();
            } else {
                $errors[] = "Lỗi hệ thống khi lưu đặt phòng: " . $conn->error;
            }
            $stmt_booking->close();
        }
    }
    
    // Nếu có lỗi, lưu vào session
    if (!empty($errors)) {
         $_SESSION['errors'] = $errors;
    }
}

// Lấy ID phòng từ GET (dùng cho hidden input)
$room_id = $_GET['room_id'] ?? '';

// Nếu có ID phòng, lấy tên phòng để hiển thị
$room_name = 'Phòng';
if ($room_id) {
    $stmt_room = $conn->prepare("SELECT room_name FROM rooms WHERE id = ?");
    $stmt_room->bind_param("i", $room_id);
    $stmt_room->execute();
    $result_room = $stmt_room->get_result();
    if ($result_room->num_rows > 0) {
        $room_name = $result_room->fetch_assoc()['room_name'];
    }
    $stmt_room->close();
}

// Lấy thông báo lỗi/thành công từ session (nếu có)
$session_errors = $_SESSION['errors'] ?? [];
$session_message = $_SESSION['message'] ?? '';
unset($_SESSION['errors']);
unset($_SESSION['message']);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt phòng VIP: <?= htmlspecialchars($room_name) ?></title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        /* ==================================== */
        /* CSS FORM ĐẶT PHÒNG VIP PRO            */
        /* ==================================== */
        :root {
            --color-primary: #d4af37; 
            --color-text-light: #fff; 
            --color-bg-form: rgba(0, 0, 0, 0.7); 
            --color-error: #e74c3c;
            --color-success: #2ecc71;
            --spacing-md: 1.5rem;
        }

        /* Thêm style cho body/container để đồng bộ với giao diện chung */
        body {
            background-color: #121212; 
            background: url('../assets/img/bg1.png') no-repeat center center fixed;
            background-size: cover;
            color: var(--color-text-light);
        }
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            background: var(--color-bg-form);
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px); /* Hiệu ứng mờ ảo VIP */
            border: 2px solid var(--color-primary);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            color: var(--color-primary);
            border-bottom: 3px solid var(--color-primary);
            display: block; 
            padding-bottom: 10px;
        }

        /* Group input */
        .form-group {
            margin-bottom: var(--spacing-md);
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--color-text-light);
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="date"] {
            padding: 12px;
            border: 1px solid var(--color-primary);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--color-text-light);
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
        }

        /* Nút */
        button[type="submit"] {
            width: 100%;
            padding: 15px;
            background: var(--color-primary);
            border: none;
            color: black;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            margin-top: 10px;
        }
        button[type="submit"]:hover {
            background: #b7950b;
        }
        
        /* Thông báo */
        .message-box {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
        }
        .message-success {
            background: var(--color-success);
            color: white;
        }
        .message-error {
            background: var(--color-error);
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Đặt phòng cho: <?= htmlspecialchars($room_name) ?></h2>

    <?php if ($session_message): ?>
        <div class="message-box message-success">
            <?= $session_message ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($session_errors)): ?>
        <div class="message-box message-error">
            <ul>
                <?php foreach ($session_errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="room_id" value="<?= htmlspecialchars($room_id) ?>">

        <div class="form-group">
            <label for="name">Họ tên:</label>
            <input type="text" id="name" name="name" required 
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Tên đầy đủ của bạn">
        </div>

        <div class="form-group">
            <label for="phone">SĐT:</label>
            <input type="text" id="phone" name="phone" required 
                value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="Số điện thoại liên hệ">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required 
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="Email để nhận xác nhận">
        </div>

        <div class="form-group">
            <label for="checkin">Ngày đến:</label>
            <input type="date" id="checkin" name="checkin" required 
                value="<?= htmlspecialchars($_POST['checkin'] ?? date('Y-m-d')) ?>"
                min="<?= date('Y-m-d') ?>">
        </div>

        <div class="form-group">
            <label for="checkout">Ngày đi:</label>
            <input type="date" id="checkout" name="checkout" required 
                value="<?= htmlspecialchars($_POST['checkout'] ?? date('Y-m-d', strtotime('+1 day'))) ?>"
                min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
        </div>

        <button type="submit" name="book">HOÀN TẤT ĐẶT PHÒNG</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px;">
        <a href="index.php" style="color: var(--color-primary); text-decoration: none;">
            ⬅ Quay lại trang chủ
        </a>
    </p>
</div>
</body>
</html>
