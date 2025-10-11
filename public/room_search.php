<?php

/**
 * Tìm các phòng còn trống dựa trên ngày nhận và trả phòng.
 *
 * @param mysqli $conn Đối tượng kết nối cơ sở dữ liệu.
 * @param string $checkin Ngày nhận phòng (định dạng 'Y-m-d').
 * @param string $checkout Ngày trả phòng (định dạng 'Y-m-d').
 * @return mysqli_result|false Kết quả truy vấn chứa các phòng còn trống, hoặc false nếu có lỗi.
 */
function findAvailableRooms(mysqli $conn, string $checkin, string $checkout, string $keyword = '')
{
    $whereConditions = [];
    $params = [];
    $types = "";
    
    // Add date conditions if dates are provided
    if (!empty($checkin) && !empty($checkout)) {
        $whereConditions[] = "b.checkin < ? AND b.checkout > ?";
        $params[] = $checkout;
        $params[] = $checkin;
        $types .= "ss";
    }
    
    // Add keyword search condition if keyword is provided
    if (!empty($keyword)) {
        $whereConditions[] = "(r.room_name LIKE ? OR r.description LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
        $types .= "ss";
    }
    
    $whereClause = "";
    if (!empty($whereConditions)) {
        $whereClause = "WHERE " . implode(" AND ", $whereConditions);
    }
    
    $sql = "
        SELECT
            r.*,
            AVG(rev.rating) as avg_rating,
            COUNT(DISTINCT rev.id) as review_count,
            (r.quantity - COUNT(DISTINCT b.id)) as available_quantity
        FROM
            rooms r
        LEFT JOIN
            reviews rev ON r.id = rev.room_id AND rev.status = 'approved'
        LEFT JOIN
            bookings b ON b.room_id = r.id
                      AND b.status IN ('pending', 'confirmed')
                      " . (!empty($checkin) && !empty($checkout) ? "AND b.checkin < ? AND b.checkout > ?" : "") . "
        " . $whereClause . "
        GROUP BY
            r.id
        HAVING
            available_quantity > 0
        ORDER BY r.id DESC
    ";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // Ghi lại lỗi nếu cần thiết, ví dụ: error_log($conn->error);
        return false;
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    return $result;
}

/**
 * Lấy tất cả các phòng đang có sẵn.
 *
 * @param mysqli $conn Đối tượng kết nối cơ sở dữ liệu.
 * @param string $keyword Từ khóa tìm kiếm (tùy chọn).
 * @return mysqli_result|false Kết quả truy vấn.
 */
function getAllAvailableRooms(mysqli $conn, string $keyword = '') {
    $whereClause = "";
    $params = [];
    $types = "";
    
    if (!empty($keyword)) {
        $whereClause = "WHERE (r.room_name LIKE ? OR r.description LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
        $types = "ss";
    }
    
    $sql = "
        SELECT
            r.*,
            r.has_wifi, r.has_tv, r.has_ac, r.has_heater, r.has_projector,
            AVG(rev.rating) as avg_rating,
            COUNT(DISTINCT rev.id) as review_count,
            r.quantity as available_quantity
        FROM
            rooms r
        LEFT JOIN
            reviews rev ON r.id = rev.room_id AND rev.status = 'approved'
        " . $whereClause . "
        GROUP BY r.id, r.room_name, r.price, r.description, r.img, r.quantity, r.status, r.has_wifi, r.has_tv, r.has_ac, r.has_heater, r.has_projector
        ORDER BY r.id DESC
    ";
    
    if (empty($params)) {
        return $conn->query($sql);
    } else {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result;
    }
}