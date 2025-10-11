<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once(__DIR__ . "/../config/db.php");

// Lấy thông tin khách hàng nếu đã đăng nhập
$customer_name = '';
if (isset($_SESSION['customer'])) {
    $stmt_cust_header = $conn->prepare("SELECT name FROM customers WHERE username = ?");
    $stmt_cust_header->bind_param("s", $_SESSION['customer']);
    $stmt_cust_header->execute();
    $result_cust_header = $stmt_cust_header->get_result();
    if ($result_cust_header->num_rows > 0) {
        $customer_name = $result_cust_header->fetch_assoc()['name'];
    }
    $stmt_cust_header->close();
}

// Đọc settings
$settings_header = $conn->query("SELECT * FROM settings ORDER BY id ASC LIMIT 1");
$site = $settings_header ? $settings_header->fetch_assoc() : null;

// Thiết lập tiêu đề trang mặc định nếu chưa có
$page_title = $page_title ?? ($site['site_title'] ?? 'Homestay Luxury');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="../assets/img/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Thêm CSS cho header và các trang khác nếu cần -->
    <?php if (isset($extra_css)): echo $extra_css; endif; ?>

    <style>
        /* Cải tiến Header */
        .header {
            background: rgba(17, 17, 17, 0.85); /* Nền đen mờ */
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            border-bottom: 1px solid transparent;
            position: sticky;
            top: 0;
            z-index: 1020;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .header.scrolled {
            background: #111111; /* Nền đen đặc khi cuộn */
            border-bottom-color: #333;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header-logo img {
            height: 50px;
            transition: transform 0.3s ease;
        }
        .header-logo img:hover {
            transform: scale(1.05);
        }
        .main-nav a {
            color: #e9ecef; /* Chữ màu trắng ngà */
            text-decoration: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 8px;
            transition: background-color 0.3s, color 0.3s;
        }
        .main-nav a:hover, .main-nav a.active, .main-nav a:focus {
            background-color: var(--primary-color, #007bff); /* Giữ màu xanh khi active/hover */
            color: #ffffff;
        }
        .topbar-login .btn, .topbar-login .dropdown-toggle {
            font-weight: 600;
            border-radius: 8px;
        }
        .topbar-login .dropdown-menu {
            border-radius: var(--border-radius, 12px);
            box-shadow: var(--shadow, 0 10px 30px rgba(0,0,0,0.1));
            border: none;
        }
    </style>
</head>
<body>
<header class="header">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="header-logo"> <a href="index.php"><img src="../assets/img/logo.png" alt="Homestay Logo"></a> </div> <nav class="main-nav d-none d-lg-flex">
            <a href="index.php">Trang Chủ</a>
            <a href="index.php#room-list-section">Tìm Phòng</a>
            <a href="#footer">Liên Hệ</a>
        </nav>
        <div class="topbar-login">
            <?php if (isset($_SESSION['customer'])): ?>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($customer_name) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                        <li><a class="dropdown-item" href="my_bookings.php">Phòng đã đặt</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../admin/logout.php">Đăng xuất</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="../admin/login.php" class="btn btn-outline-primary">Đăng nhập</a>
                <a href="../admin/register.php" class="btn btn-primary ms-2">Đăng ký</a>
            <?php endif; ?>
            <button class="btn btn-outline-secondary ms-2 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<div class="container">

<script>
    // Thêm hiệu ứng cho header khi cuộn trang
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('.header');
        if (header) {
            window.addEventListener('scroll', function() {
                header.classList.toggle('scrolled', window.scrollY > 10);
            });
        }
    });
</script>