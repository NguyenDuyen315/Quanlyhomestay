<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
include "../config.php";

$manguoidung = $_POST['manguoidung'] ?? '';
$act = $_POST['act'] ?? '';

if (!$manguoidung || !in_array($act, ['hoatdong','khoa'])) die("Thiếu thông tin");

$stmt = $conn->prepare("UPDATE nguoidung SET trangthai=? WHERE manguoidung=?");
$stmt->bind_param("ss", $act, $manguoidung);
$stmt->execute();
echo "OK"; // trả về AJAX
