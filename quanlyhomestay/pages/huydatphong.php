<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

/* ===== KIỂM TRA ĐĂNG NHẬP ===== */
if (!isset($_SESSION['user'])) {
    die("⚠️ Chưa đăng nhập!");
}

/* ===== LẤY MADATPHONG ===== */
$madatphong = $_GET['madatphong'] ?? '';
if (!$madatphong) {
    die("⚠️ ID đơn không hợp lệ!");
}

/* ===== KIỂM TRA ĐƠN ===== */
$stmt_check = $conn->prepare("SELECT trangthai, manguoidung FROM datphong WHERE madatphong=?");
$stmt_check->bind_param("s", $madatphong);
$stmt_check->execute();
$res_check = $stmt_check->get_result();

if ($res_check->num_rows === 0) {
    die("⚠️ Không tìm thấy đơn đặt phòng!");
}

$row = $res_check->fetch_assoc();

/* ===== CHỈ CHO USER THUỘC ĐƠN HỦY ===== */
if ($row['manguoidung'] !== $_SESSION['user']['manguoidung']) {
    die("⚠️ Bạn không có quyền hủy đơn này!");
}

/* ===== KIỂM TRA TRẠNG THÁI ===== */
if (in_array($row['trangthai'], ['huy', 'hoanthanh'])) {
    die("⚠️ Đơn này không thể hủy!");
}

/* ===== CẬP NHẬT TRẠNG THÁI ===== */
$stmt = $conn->prepare("UPDATE datphong SET trangthai='huy', ngaycapnhat=NOW() WHERE madatphong=?");
$stmt->bind_param("s", $madatphong);

if ($stmt->execute()) {
    // Ghi vào lichsudatphong
    $trangthai_cu = $row['trangthai'];
    $trangthai_moi = 'huy';
    $stmt2 = $conn->prepare("INSERT INTO lichsudatphong (malichsu, madatphong, trangthaicu, trangthaimoi) VALUES (UUID(), ?, ?, ?)");
    $stmt2->bind_param("sss", $madatphong, $trangthai_cu, $trangthai_moi);
    $stmt2->execute();

    // Quay về lịch sử
    header("Location: home.php?page=lichsudatphong");
    exit;
} else {
    die("⚠️ Lỗi khi hủy đơn!");
}
