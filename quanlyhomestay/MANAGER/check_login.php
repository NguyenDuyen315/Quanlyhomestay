<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chưa đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: /quanlyhomestay/home.php");
    exit;
}

$user = $_SESSION['user'];

// Không phải quản lý
if ($user['capdo'] !== 'quanly') {
    die("Bạn không có quyền truy cập trang quản lý cơ sở!");
}

// Quản lý nhưng chưa gán cơ sở
if (empty($user['mahomestay'])) {
    die("Tài khoản quản lý chưa được gán homestay!");
}
