<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../../config.php";

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

$user = $_SESSION['user'];
$role = $user['mavaitro'] ?? null; // SYS, QL, NV, KH
$capdo = $user['capdo'] ?? '';    // super
$uid   = $user['manguoidung'];

$act  = $_GET['act'] ?? '';
$mota = $_POST['mota'] ?? '';

// ================= THƯ MỤC ẢNH (CHUẨN) =================
$targetDir = $_SERVER['DOCUMENT_ROOT'] . "/quanlyhomestay/uploads/homestay/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// ================= HÀM XOÁ ẢNH =================
function deleteImage($fileName, $dir) {
    if ($fileName) {
        $path = $dir . $fileName;
        if (file_exists($path)) unlink($path);
    }
}

// ================= THÊM HOMESTAY =================
if ($act === 'them' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $ten = trim($_POST['tenhomestay'] ?? '');
    $tp  = trim($_POST['thanhpho'] ?? '');
    $dc  = trim($_POST['diachi'] ?? '');
    $tt  = $_POST['trangthai'] ?? 'hoatdong';
    $chu = $_POST['chuphu'] ?? $uid;

    if ($ten === '' || $tp === '') die("Tên homestay và thành phố không được để trống!");

    // Sinh mã HS01, HS02...
    $rs = $conn->query("SELECT mahomestay FROM homestay ORDER BY mahomestay DESC LIMIT 1");
    if ($rs && $row = $rs->fetch_assoc()) {
        $num = (int)substr($row['mahomestay'], 2) + 1;
        $mahomestay = 'HS' . str_pad($num, 2, '0', STR_PAD_LEFT);
    } else {
        $mahomestay = 'HS01';
    }

    // Upload ảnh
    $hinhanh = null;
    if (!empty($_FILES['hinhanh']['name'])) {
        $ext = pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION);
        $hinhanh = $mahomestay . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetDir . $hinhanh);
    }

    $stmt = $conn->prepare("
        INSERT INTO homestay
        (mahomestay, tenhomestay, thanhpho, diachi, trangthai, machu, mota, hinhanh, ngaytao)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("ssssssss",
        $mahomestay, $ten, $tp, $dc, $tt, $chu, $mota, $hinhanh
    );
    $stmt->execute();

    header("Location: ../dashboard.php?page=coso&act=list");
    exit;
}

// ================= SỬA HOMESTAY =================
if ($act === 'sua' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $mahomestay = $_POST['mahomestay'] ?? '';
    $ten = trim($_POST['tenhomestay'] ?? '');
    $tp  = trim($_POST['thanhpho'] ?? '');
    $dc  = trim($_POST['diachi'] ?? '');
    $tt  = $_POST['trangthai'] ?? 'hoatdong';

    if ($mahomestay === '' || $ten === '' || $tp === '') {
        die("Dữ liệu không hợp lệ!");
    }

    // Lấy dữ liệu cũ
    $stmt = $conn->prepare("SELECT machu, hinhanh FROM homestay WHERE mahomestay=?");
    $stmt->bind_param("s", $mahomestay);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();
    if (!$old) die("Homestay không tồn tại!");

    // Chỉ SYS mới được đổi chủ
    $chu = ($role === 'SYS') ? ($_POST['chuphu'] ?? $old['machu']) : $old['machu'];

    $hinhanh = $old['hinhanh'];
    if (!empty($_FILES['hinhanh']['name'])) {
        deleteImage($hinhanh, $targetDir);
        $ext = pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION);
        $hinhanh = $mahomestay . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetDir . $hinhanh);
    }

    $stmt = $conn->prepare("
        UPDATE homestay SET
        tenhomestay=?, thanhpho=?, diachi=?, trangthai=?, mota=?, machu=?, hinhanh=?, ngaycapnhat=NOW()
        WHERE mahomestay=?
    ");
    $stmt->bind_param("ssssssss",
        $ten, $tp, $dc, $tt, $mota, $chu, $hinhanh, $mahomestay
    );
    $stmt->execute();

    header("Location: ../dashboard.php?page=coso&act=list");
    exit;
}

// ================= XOÁ HOMESTAY =================
if ($act === 'xoa') {

    $mahomestay = $_GET['mahomestay'] ?? '';
    if ($mahomestay === '') die("Thiếu mã homestay!");

    $stmt = $conn->prepare("SELECT machu, hinhanh FROM homestay WHERE mahomestay=?");
    $stmt->bind_param("s", $mahomestay);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) die("Homestay không tồn tại!");

    if ($capdo !== 'super' && $uid !== $row['machu']) {
        die("Bạn không có quyền xóa homestay này!");
    }

    deleteImage($row['hinhanh'], $targetDir);

    $stmt = $conn->prepare("DELETE FROM homestay WHERE mahomestay=?");
    $stmt->bind_param("s", $mahomestay);
    $stmt->execute();

    header("Location: ../dashboard.php?page=coso&act=list");
    exit;
}

die("Hành động không hợp lệ!");
