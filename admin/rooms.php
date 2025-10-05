<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Đặt lại AUTO_INCREMENT cho bảng rooms
$conn->query("ALTER TABLE rooms AUTO_INCREMENT = 1");

// Xóa toàn bộ dữ liệu
if (isset($_POST['clear_all'])) {
    $conn->query("DELETE FROM bookings");
    $conn->query("DELETE FROM customers");
    $conn->query("DELETE FROM rooms");
    echo "<p style='color:green'>Đã xóa toàn bộ dữ liệu các bảng!</p>";
}

// Thêm phòng
if (isset($_POST['add'])) {
    $name = $conn->real_escape_string($_POST['room_name']);
    $price = (int)$_POST['price'];
    $desc = $conn->real_escape_string($_POST['description']);
    $img = '';

    if (isset($_FILES['room_img']) && $_FILES['room_img']['error'] == 0) {
        $img_name = time() . "_" . basename($_FILES['room_img']['name']);
        $target = "../assets/img/" . $img_name;
        if (move_uploaded_file($_FILES['room_img']['tmp_name'], $target)) {
            $img = $img_name;
        }
    }

    $sql = "INSERT INTO rooms (room_name, price, description, img) VALUES ('$name','$price','$desc','$img')";
    $conn->query($sql);
    header("Location: rooms.php");
    exit();
}

// Xóa phòng
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE room_id=$id");
    if (!$conn->query("DELETE FROM rooms WHERE id=$id")) {
        echo "<p style='color:red'>Lỗi khi xóa phòng: " . $conn->error . "</p>";
    }
}

// Cập nhật phòng
if (isset($_POST['update'])) {
    $id = (int)$_POST['edit_id'];
    $name = $conn->real_escape_string($_POST['room_name']);
    $price = (int)$_POST['price'];
    $desc = $conn->real_escape_string($_POST['description']);
    $img_sql = '';

    if (isset($_FILES['room_img']) && $_FILES['room_img']['error'] == 0) {
        $img_name = time() . "_" . basename($_FILES['room_img']['name']);
        $target = "../assets/img/" . $img_name;
        if (move_uploaded_file($_FILES['room_img']['tmp_name'], $target)) {
            $img_sql = ", img='$img_name'";
        }
    }

    $sql = "UPDATE rooms SET room_name='$name', price='$price', description='$desc' $img_sql WHERE id=$id";
    $conn->query($sql);
    header("Location: rooms.php");
    exit();
}

$result = $conn->query("SELECT * FROM rooms");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản lý phòng</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <form method="post" style="margin-bottom:20px;">
        <button type="submit" name="clear_all" style="background:red;color:#fff;padding:8px 16px;border:none;border-radius:4px;">Xóa toàn bộ dữ liệu</button>
    </form>
    <h2>Danh sách phòng</h2>
    <table style="margin-bottom:28px;max-width:1000px;width:100%;background:rgba(0,0,0,0.7);border-radius:12px;border:2px solid var(--color-primary);overflow:hidden;">
        <tr>
            <th>ID</th><th>Tên phòng</th><th>Giá</th><th>Mô tả</th><th>Ảnh</th><th>Trạng thái</th><th>Hành động</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['room_name']) ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?php if($row['img']){ ?><img src="../assets/img/<?= $row['img'] ?>" alt="img" style="width:60px;max-height:60px;object-fit:cover;"/><?php } ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <div class="action-btns">
                    <a href="rooms.php?edit=<?= $row['id'] ?>" class="btn-edit">✏️ Sửa</a>
                    <a href="rooms.php?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Xóa phòng này?')">🗑️ Xóa</a>
                </div>
            </td>

            </td>
        </tr>
        <?php } ?>
    </table>

    <?php if (isset($_GET['edit'])) {
        $edit_id = (int)$_GET['edit'];
        $edit_room = $conn->query("SELECT * FROM rooms WHERE id=$edit_id")->fetch_assoc();
    ?>
    <h2>Sửa phòng</h2>
    <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="edit_id" value="<?= $edit_room['id'] ?>">
    <table style="margin-bottom:18px;max-width:480px;width:100%;background:rgba(0,0,0,0.7);border-radius:10px;">
        <tr><th style="width:140px">Trường</th><th>Giá trị</th></tr>
        <tr><td>ID</td><td><?= $edit_room['id'] ?></td></tr>
        <tr><td>Tên phòng</td><td><input type="text" name="room_name" value="<?= htmlspecialchars($edit_room['room_name']) ?>"></td></tr>
        <tr><td>Giá</td><td><input type="number" name="price" value="<?= $edit_room['price'] ?>"></td></tr>
        <tr><td>Mô tả</td><td><textarea name="description" style="width:100%;min-height:60px;"><?= htmlspecialchars($edit_room['description']) ?></textarea></td></tr>
        <tr><td>Ảnh hiện tại</td><td><?php if($edit_room['img']){ ?><img src="../assets/img/<?= $edit_room['img'] ?>" style="width:60px;max-height:60px;object-fit:cover;"/><?php } ?></td></tr>
        <tr><td>Đổi ảnh mới</td><td><input type="file" name="room_img" accept="image/*"></td></tr>
        <tr><td colspan="2" style="text-align:center">
            <button type="submit" name="update">Cập nhật</button>
            <a href="rooms.php" class="btn-back">Hủy</a>
        </td></tr>
    </table>
    </form>
    <?php } else { ?>
    <h2>Thêm phòng mới</h2>
    <form method="post" enctype="multipart/form-data">
    <table style="margin-bottom:18px;max-width:480px;width:100%;background:rgba(0,0,0,0.7);border-radius:10px;">
        <tr><th style="width:140px">Trường</th><th>Nhập thông tin</th></tr>
        <tr><td>Tên phòng</td><td><input type="text" name="room_name"></td></tr>
        <tr><td>Giá</td><td><input type="number" name="price"></td></tr>
        <tr><td>Mô tả</td><td><textarea name="description" style="width:100%;min-height:60px;"></textarea></td></tr>
        <tr><td>Ảnh phòng</td><td><input type="file" name="room_img" accept="image/*"></td></tr>
        <tr><td colspan="2" style="text-align:center">
            <button type="submit" name="add">Thêm</button>
        </td></tr>
    </table>
    </form>
    <?php } ?>
    <p style="margin-top: 20px;"><a href="dashboard.php" style="color: var(--color-primary); text-decoration: none; font-weight: bold;">
        ⬅ Quay lại Dashboard
    </a></p>
</div>
</body>
</html>
