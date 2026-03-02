<?php
session_start();
include "../config.php"; 

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
$user = $_SESSION['user'];
$role = $user['capdo']; // capdo = super, quanly, nhanvien
$uid  = $user['manguoidung'];

$mahomestay = $_GET['mahomestay'] ?? "";
if (!$mahomestay) die("Thiếu ID!");

// Lấy thông tin homestay
$sql = "SELECT machu FROM homestay WHERE mahomestay=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) die("Homestay không tồn tại!");
$chu_hientai = $row['machu'];

// Kiểm tra quyền xóa
if ($role !== "super" && $uid !== $chu_hientai) {
    die("Bạn không có quyền xóa homestay này!");
}

// Xóa homestay
$sql = "DELETE FROM homestay WHERE mahomestay=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mahomestay);
$stmt->execute();

header("Location: ./dashboard.php?page=coso&act=list");
exit;
