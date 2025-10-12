<?php
// Lấy tên tệp hiện tại để làm nổi bật (active) menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <h4>ADMIN</h4>
    <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
        📊 Thống kê
    </a>
    <a href="bookings.php" class="<?= ($current_page == 'bookings.php') ? 'active' : '' ?>">
        📅 Đặt phòng
    </a>
    <a href="customers.php" class="<?= ($current_page == 'customers.php') ? 'active' : '' ?>">
        👥 Khách Hàng
    </a>
    <a href="rooms.php" class="<?= in_array($current_page, ['rooms.php', 'add_room.php']) ? 'active' : '' ?>">
        🛏️ Phòng
    </a>
    <a href="logout.php" style="margin-top:8px;color:#ffdddd;">
        🔒 Đăng xuất
    </a>
</aside>
<style>
    .sidebar a.active { background: rgba(212, 175, 55, 0.2); color: #d4af37; font-weight: 600; }
</style>