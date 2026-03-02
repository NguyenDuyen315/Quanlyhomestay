<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
include "../config.php";

// Lấy action
$act = $_POST['act'] ?? '';
if (!$act) die("Thiếu action!");

// Dữ liệu từ form
$hoten       = $_POST['hoten'] ?? '';
$email       = $_POST['email'] ?? '';
$matkhau     = $_POST['matkhau'] ?? '';
$sodienthoai = $_POST['sodienthoai'] ?? '';
$diachi      = $_POST['diachi'] ?? '';
$mavaitro    = $_POST['mavaitro'] ?? '';
$trangthai   = isset($_POST['trangthai']) ? intval($_POST['trangthai']) : 1;
$daxacthuc   = isset($_POST['daxacthuc']) ? intval($_POST['daxacthuc']) : 0;
$loai_xacthuc= $_POST['loai_xacthuc'] ?? 'email';

// --- Kiểm tra vai trò hợp lệ (chỉ quản lý và nhân viên)
$allowed_roles = ['quanly', 'nhanvien'];
$role_check = $conn->prepare("SELECT capdo FROM vaitro WHERE mavaitro=?");
$role_check->bind_param("s", $mavaitro);
$role_check->execute();
$role_result = $role_check->get_result()->fetch_assoc();
if (!$role_result || !in_array($role_result['capdo'], $allowed_roles)) {
    die("❌ Vai trò không hợp lệ!");
}

if ($act === 'them') {
    // --- Kiểm tra email trùng
    $check = $conn->prepare("SELECT 1 FROM nguoidung WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) die("❌ Email đã tồn tại!");

    // --- Sinh mã người dùng mới dựa trên MAX
    $res = $conn->query("SELECT MAX(manguoidung) AS maxid FROM nguoidung");
    $row = $res->fetch_assoc();
    $num = $row['maxid'] ? intval(substr($row['maxid'], 2)) + 1 : 1;
    $manguoidung = "ND" . str_pad($num, 2, "0", STR_PAD_LEFT);

    // --- Hash mật khẩu
    $pass_hash = password_hash($matkhau, PASSWORD_DEFAULT);

    // --- Thêm mới
    $stmt = $conn->prepare("INSERT INTO nguoidung 
        (manguoidung, hoten, email, matkhau, sodienthoai, diachi, mavaitro, trangthai, daxacthuc, loai_xacthuc, ngaytao, ngaycapnhat)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("sssssssiss", $manguoidung, $hoten, $email, $pass_hash, $sodienthoai, $diachi, $mavaitro, $trangthai, $daxacthuc, $loai_xacthuc);
    $stmt->execute();

    header("Location: dashboard.php?page=chucoso");
    exit;
}

if ($act === 'sua') {
    $manguoidung = $_POST['manguoidung'] ?? '';
    if (!$manguoidung) die("Thiếu mã người dùng!");

    // --- Kiểm tra email trùng với người dùng khác
    $check = $conn->prepare("SELECT 1 FROM nguoidung WHERE email=? AND manguoidung<>?");
    $check->bind_param("ss", $email, $manguoidung);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) die("❌ Email đã tồn tại!");

    if (!empty($matkhau)) {
        $pass_hash = password_hash($matkhau, PASSWORD_DEFAULT);
        $sql = "UPDATE nguoidung SET hoten=?, email=?, matkhau=?, sodienthoai=?, diachi=?, mavaitro=?, trangthai=?, daxacthuc=?, loai_xacthuc=?, ngaycapnhat=NOW() WHERE manguoidung=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssisss", $hoten, $email, $pass_hash, $sodienthoai, $diachi, $mavaitro, $trangthai, $daxacthuc, $loai_xacthuc, $manguoidung);
    } else {
        $sql = "UPDATE nguoidung SET hoten=?, email=?, sodienthoai=?, diachi=?, mavaitro=?, trangthai=?, daxacthuc=?, loai_xacthuc=?, ngaycapnhat=NOW() WHERE manguoidung=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssiisss", $hoten, $email, $sodienthoai, $diachi, $mavaitro, $trangthai, $daxacthuc, $loai_xacthuc, $manguoidung);
    }

    $stmt->execute();
    header("Location: dashboard.php?page=chucoso");
    exit;
}
