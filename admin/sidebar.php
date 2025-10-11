<?php
// Lấy tên tệp hiện tại để làm nổi bật (active) menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" style="text-decoration: none; color: inherit;">
            <h3>Admin Panel</h3>
        </a>
    </div>
    <ul class="nav-links">
        <li class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <a href="dashboard.php">📊 Tổng quan</a>
        </li>
        <li class="<?= ($current_page == 'bookings.php') ? 'active' : '' ?>">
            <a href="bookings.php">📅 Quản lý Đặt phòng</a>
        </li>
        <!-- Thêm các trang quản lý khác ở đây, ví dụ: rooms.php, customers.php -->
        <li><a href="logout.php" class="logout-link">🔑 Đăng xuất</a></li>
    </ul>
</div>