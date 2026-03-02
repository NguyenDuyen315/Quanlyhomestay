<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

$user = $_SESSION['user'] ?? null;

$ten   = $_POST['tenkhach'] ?? '';
$email = $_POST['email'] ?? '';
$sdt   = $_POST['sodienthoai'] ?? '';
$tieude  = $_POST['tieude'] ?? '';
$noidung = $_POST['noidung'] ?? '';

if ($ten && $email && $sdt && $tieude && $noidung) {

    $malienhe = uniqid('LH');
    $manguoidung = $user['manguoidung'] ?? null;

    $stmt = $conn->prepare("
        INSERT INTO lienhe
        (malienhe, manguoidung, tenkhach, email, sodienthoai, tieude, noidung)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssss",
        $malienhe,
        $manguoidung,
        $ten,
        $email,
        $sdt,
        $tieude,
        $noidung
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "✅ Gửi liên hệ thành công!";
    } else {
        $_SESSION['error'] = "❌ Lỗi khi lưu dữ liệu!";
    }

} else {
    $_SESSION['error'] = "⚠️ Vui lòng điền đầy đủ thông tin!";
}

// 🔥 QUAY VỀ TRANG LIÊN HỆ
header("Location: home.php?page=lienhe");
exit;
