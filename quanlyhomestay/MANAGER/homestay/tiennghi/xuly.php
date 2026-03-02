<?php
session_start();
require_once "check_login.php";
include "../config.php";

$user = $_SESSION['user'];
$mahomestay = $user['mahomestay'];

/* ===== LẤY DỮ LIỆU POST ===== */
$phong_tiennghi_post = $_POST['phong_tiennghi'] ?? [];

// Lấy danh sách tất cả phòng của homestay
$sql_phong = "SELECT maphong FROM phong WHERE mahomestay = ?";
$stmt_phong = $conn->prepare($sql_phong);
$stmt_phong->bind_param("s", $mahomestay);
$stmt_phong->execute();
$result_phong = $stmt_phong->get_result();

$maphong_list = [];
while ($row = $result_phong->fetch_assoc()) {
    $maphong_list[] = $row['maphong'];
}

/* ===== XÓA HẾT TIỆN NGHI CỦA PHÒNG TRONG HOMESTAY ===== */
if (!empty($maphong_list)) {
    $in_placeholders = implode(',', array_fill(0, count($maphong_list), '?'));
    $types = str_repeat('s', count($maphong_list));
    $sql_delete = "DELETE FROM tiennghiphong WHERE maphong IN ($in_placeholders)";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param($types, ...$maphong_list);
    $stmt_delete->execute();
}

/* ===== THÊM LẠI TIỆN NGHI ĐƯỢC CHỌN ===== */
$sql_insert = "INSERT INTO tiennghiphong (maphong, ma_tiennghi) VALUES (?, ?)";
$stmt_insert = $conn->prepare($sql_insert);

foreach ($phong_tiennghi_post as $maphong => $tiennghi_list) {
    foreach ($tiennghi_list as $matiennghi) {
        $stmt_insert->bind_param("ss", $maphong, $matiennghi);
        $stmt_insert->execute();
    }
}

/* ===== HOÀN THÀNH ===== */
$_SESSION['success_msg'] = "✅ Cập nhật tiện nghi thành công!";
header("Location: dashboard.php?page=tiennghi");
exit;
