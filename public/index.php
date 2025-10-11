<?php
include_once(__DIR__ . '/../config/db.php');

// Xử lý tìm kiếm theo ngày và từ khóa
include_once(__DIR__ . '/room_search.php');
$errors = [];
$checkin = isset($_GET['checkin']) ? trim($_GET['checkin']) : '';
$checkout = isset($_GET['checkout']) ? trim($_GET['checkout']) : '';
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (isset($_GET['search'])) {
    // Validate dates only if they are provided
    if (!empty($checkin) || !empty($checkout)) {
        if (empty($checkin) || empty($checkout)) {
            $errors[] = "Vui lòng chọn đầy đủ Ngày đến và Ngày đi.";
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkin) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkout)) {
            $errors[] = "Định dạng ngày không hợp lệ.";
        } elseif (strtotime($checkin) >= strtotime($checkout)) {
            $errors[] = "Ngày đi phải sau Ngày đến.";
        } elseif (strtotime($checkin) < strtotime(date('Y-m-d'))) {
            $errors[] = "Ngày đến không được là ngày trong quá khứ.";
        }
    }
}

if (isset($_GET['search']) && empty($errors)) {
    $rooms = findAvailableRooms($conn, $checkin, $checkout, $keyword);
} else {
    $rooms = getAllAvailableRooms($conn, $keyword);
}

$page_title = 'Trang chủ - Homestay Sang Trọng';
ob_start();
?>
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #343a40;
            --light-gray: #f8f9fa;
            --text-color: #495057;
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 60vh;
            min-height: 450px;
            background: url('../assets/img/hero-bg.jpg') no-repeat center center/cover; /* Thay 'hero-bg.jpg' bằng ảnh nền đẹp của bạn */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-top: 1.5rem;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4); /* Lớp phủ tối để làm nổi bật chữ */
        }
        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInDown 1s ease-out;
        }
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .hero-content p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 2rem auto;
        }

        /* Search Box */
        .search-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
        }
        .search-box form {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .search-inputs {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .search-box input[type="text"],
        .search-box input[type="date"] {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.75rem;
            flex-grow: 1;
        }
        .search-box .keyword-input {
            min-width: 200px;
        }
        .search-box button {
            background: var(--primary-color);
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .search-box button:hover {
            background: #0056b3;
        }

        /* Room List */
        .room-list-header {
            text-align: center;
            margin: 4rem 0 2rem 0;
        }
        .room-list-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
        }
        .room-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }
        .room-card {
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .room-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .room-info {
            padding: 1.5rem;
        }
        .room-info h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 0.25rem;
        }
        .room-card-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6c757d;
        }
        .available-rooms-tag {
            background-color: #fff3cd;
            color: #664d03;
            padding: 0.3rem 0.8rem;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-top: 0.75rem;
        }
        .room-info .price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin: 0.5rem 0 1rem 0;
        }
        .room-info p {
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .room-amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        .amenity-tag {
            background-color: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        .room-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }
        .btn-booking, .btn-details {
            flex: 1;
            text-align: center;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-booking {
            background: var(--primary-color);
            color: #fff;
        }
        .btn-booking:hover {
            background: #0056b3;
            color: #fff;
        }
        .btn-details {
            background: #f1f3f5;
            color: #343a40;
            border: 1px solid #dee2e6;
        }
        .btn-details:hover {
            background: #e9ecef;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.5rem; }
            .search-inputs { flex-direction: column; }
            .search-box .keyword-input { min-width: auto; }
        }
    </style>
<?php 
$extra_css = ob_get_clean();
include_once(__DIR__ . '/header.php'); 
?>
    <main class="content-wrapper">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <h1>Homestay Sang Trọng</h1>
                <p>Nơi trải nghiệm nghỉ dưỡng đẳng cấp và khác biệt</p>
                
                <!-- Search Box -->
                <div id="search" class="search-box">
                    <form method="get" action="#room-list-section">
                        <div class="search-inputs">
                            <input type="text" name="keyword" value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>" placeholder="Tìm theo tên phòng, mô tả..." class="keyword-input">
                            <input type="date" name="checkin" value="<?= htmlspecialchars($checkin) ?>" min="<?= date('Y-m-d') ?>" required title="Ngày đến">
                            <input type="date" name="checkout" value="<?= htmlspecialchars($checkout) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required title="Ngày đi">
                            <button type="submit" name="search">
                                <i class="fas fa-search"></i> Tìm Phòng
                            </button>
                        </div>
                    </form>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger mt-3 p-2">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Room List Section -->
        <section id="room-list-section" class="mt-5">
            <div class="room-list-header">
                <h2>Khám Phá Phòng Của Chúng Tôi</h2>
                <p>Chọn cho mình không gian nghỉ dưỡng hoàn hảo</p>
            </div>
            <div class="room-list">
            <?php if ($rooms && $rooms->num_rows > 0): ?>
                <?php while ($room = $rooms->fetch_assoc()): ?>
                    <div class="room-card">
                        <img src="../assets/img/<?= htmlspecialchars($room['img'] ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($room['room_name']) ?>">
                        <div class="room-info">
                            <h3><?= htmlspecialchars($room['room_name']) ?></h3>
                            <div class="room-card-rating mb-2">
                                <?php if ($room['review_count'] > 0): ?>
                                    <span class="text-warning"><?= str_repeat('★', round($room['avg_rating'])) . str_repeat('☆', 5 - round($room['avg_rating'])) ?></span>
                                    <span>(<?= $room['review_count'] ?> đánh giá)</span>
                                <?php else: ?>
                                    <span>Chưa có đánh giá</span>
                                <?php endif; ?>
                            </div>
                            <?php if (isset($room['available_quantity']) && $room['available_quantity'] < $room['quantity']): ?>
                                <p class="available-rooms-tag">
                                    Chỉ còn <strong><?= htmlspecialchars($room['available_quantity']) ?></strong> phòng trống
                                </p>
                            <?php endif; ?>
                            <p class="price"><?= number_format($room['price'], 0, ',', '.') ?> ₫ / đêm</p>
                            <p><?= nl2br(htmlspecialchars($room['description'] ?? 'Chưa có mô tả cho phòng này.')) ?></p>
                            <div class="room-amenities">
                                <?php if($room['has_wifi']): ?><span class="amenity-tag">📶 Wifi</span><?php endif; ?>
                                <?php if($room['has_tv']): ?><span class="amenity-tag">📺 Tivi</span><?php endif; ?>
                                <?php if($room['has_ac']): ?><span class="amenity-tag">❄️ Điều hòa</span><?php endif; ?>
                                <?php if($room['has_heater']): ?><span class="amenity-tag">🔥 Bình nóng lạnh</span><?php endif; ?>
                                <?php if($room['has_projector']): ?><span class="amenity-tag">🎬 Máy chiếu</span><?php endif; ?>
                            </div>
                            <div class="room-actions">
                                <?php
                                    // Thêm ngày checkin/checkout vào link để trang booking.php có thể nhận
                                    $booking_link = "booking.php?room_id={$room['id']}";
                                    if (!empty($checkin) && !empty($checkout)) {
                                        $booking_link .= "&checkin={$checkin}&checkout={$checkout}";
                                    }
                                ?>
                                <a href="room_details.php?id=<?= $room['id'] ?>" class="btn-details">Chi tiết</a> <a href="<?= $booking_link ?>" class="btn-booking">Đặt ngay</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="text-align:center;width:100%;padding:18px;">
                    <?php if (isset($_GET['search']) && empty($errors)): ?>
                        <p>Rất tiếc, không có phòng trống cho khoảng thời gian bạn đã chọn. Vui lòng thử ngày khác.</p>
                    <?php else: ?>
                        <p>Chưa có phòng khả dụng để hiển thị.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            </div>
        </section>
    </main>

<?php 
include_once(__DIR__ . '/footer.php'); 
?>