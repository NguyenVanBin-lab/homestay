<?php
include_once(__DIR__ . '/../config/db.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Kiểm tra đăng nhập và các tham số cần thiết
if (!isset($_SESSION['customer'])) {
    header("Location: ../admin/login.php");
    exit();
}

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
if ($booking_id <= 0) {
    header("Location: my_bookings.php");
    exit();
}

// 2. Lấy thông tin booking và customer_id để xác thực
$stmt_verify = $conn->prepare(
    "SELECT b.id, b.room_id, c.id as customer_id 
     FROM bookings b JOIN customers c ON b.customer_id = c.id 
     WHERE b.id = ? AND c.username = ? AND b.status = 'completed'"
);
$stmt_verify->bind_param("is", $booking_id, $_SESSION['customer']);
$stmt_verify->execute();
$verification_result = $stmt_verify->get_result();

if ($verification_result->num_rows === 0) {
    $_SESSION['error'] = "Đơn đặt phòng không hợp lệ hoặc chưa hoàn thành.";
    header("Location: my_bookings.php");
    exit();
}
$booking_data = $verification_result->fetch_assoc();
$customer_id = $booking_data['customer_id'];
$room_id = $booking_data['room_id'];
$stmt_verify->close();

// 3. Xử lý khi form được gửi đi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5) {
        $error = "Vui lòng chọn số sao đánh giá.";
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO reviews (booking_id, customer_id, room_id, rating, comment, status) VALUES (?, ?, ?, ?, ?, 'approved') ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment)");
        $stmt_insert->bind_param("iiiis", $booking_id, $customer_id, $room_id, $rating, $comment);
        
        if ($stmt_insert->execute()) {
            $_SESSION['message'] = "Cảm ơn bạn đã gửi đánh giá!";
            header("Location: my_bookings.php");
            exit();
        } else {
            $error = "Đã có lỗi xảy ra. Vui lòng thử lại.";
        }
        $stmt_insert->close();
    }
}

$page_title = 'Viết đánh giá';
ob_start();
?>
<style>
    .rating-stars { display: inline-block; }
    .rating-stars input[type="radio"] { display: none; }
    .rating-stars label {
        font-size: 2.5rem;
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s;
    }
    .rating-stars input[type="radio"]:checked ~ label,
    .rating-stars label:hover,
    .rating-stars label:hover ~ label {
        color: #f1c40f;
    }
    /* Đảo ngược thứ tự để hiệu ứng hover hoạt động đúng */
    .rating-stars { display: flex; flex-direction: row-reverse; justify-content: center; }
</style>
<?php
$extra_css = ob_get_clean();
include_once(__DIR__ . '/header.php');
?>

<main class="content-wrapper">
    <div class="container" style="max-width: 700px;">
        <div class="card p-4 shadow-sm">
            <h2 class="text-center mb-4">Đánh giá của bạn</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-4 text-center">
                    <label class="form-label d-block">Xếp hạng của bạn</label>
                    <div class="rating-stars">
                        <input type="radio" id="star5" name="rating" value="5" /><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1" /><label for="star1">★</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="comment" class="form-label">Bình luận của bạn</label>
                    <textarea id="comment" name="comment" class="form-control" rows="5" placeholder="Chia sẻ cảm nhận của bạn về căn phòng và dịch vụ..."></textarea>
                </div>
                <button type="submit" name="submit_review" class="btn btn-primary w-100">Gửi đánh giá</button>
            </form>
        </div>
    </div>
</main>

<?php
include_once(__DIR__ . '/footer.php');
?>
```

### Bước 4: Cập nhật Trang "Phòng đã đặt" (`my_bookings.php`)

Thêm nút "Viết đánh giá" cho các đơn hàng đã hoàn thành và chưa có đánh giá.

```diff