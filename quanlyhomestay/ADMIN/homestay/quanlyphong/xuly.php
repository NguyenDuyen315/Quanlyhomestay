<?php
session_start();
include "../../../config.php";

// ================= KIỂM TRA ĐĂNG NHẬP =================
if (!isset($_SESSION['user'])) {
    header("Location: ../../home.php");
    exit;
}

// Chỉ xử lý POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../dashboard.php?page=quanlyphong");
    exit;
}

$action      = $_POST['action'] ?? '';   // add | edit
$maphong     = $_POST['maphong'] ?? '';
$mahomestay  = $_POST['mahomestay'] ?? '';
$maloai      = $_POST['maloai'] ?? '';
$tenphong    = trim($_POST['tenphong'] ?? '');
$giamoidem   = floatval($_POST['giamoidem'] ?? 0);
$succhua     = intval($_POST['succhua'] ?? 1);
$mota        = trim($_POST['mota'] ?? '');
$trangthai   = $_POST['trangthai'] ?? 'trong';
$tiennghi    = $_POST['tiennghi'] ?? [];

// ======================================================
// HÀM THÊM TIỆN NGHI CHO PHÒNG
// ======================================================
function addTienNghi($conn, $maphong, $tiennghi, $mahomestay) {
    if (empty($tiennghi)) return;

    $placeholders = implode(',', array_fill(0, count($tiennghi), '?'));
    $types = str_repeat('s', count($tiennghi) + 1);

    $stmtValid = $conn->prepare("
        SELECT ma_tiennghi
        FROM tiennghihomestay
        WHERE mahomestay=? AND ma_tiennghi IN ($placeholders)
    ");

    $params = array_merge([$mahomestay], $tiennghi);
    $stmtValid->bind_param($types, ...$params);
    $stmtValid->execute();
    $res = $stmtValid->get_result();

    $stmt = $conn->prepare("
        INSERT INTO tiennghiphong (maphong, ma_tiennghi)
        VALUES (?, ?)
    ");

    while ($row = $res->fetch_assoc()) {
        $stmt->bind_param("ss", $maphong, $row['ma_tiennghi']);
        $stmt->execute();
    }
}

// ======================================================
// UPLOAD ẢNH (PATH THẬT)
// ======================================================
$targetDir = $_SERVER['DOCUMENT_ROOT'] . "/quanlyhomestay/uploads/phong/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$hinhanh = null;

// ======================================================
// 1. THÊM PHÒNG
// ======================================================
if ($action === 'add') {

    // ===== SINH MÃ PHÒNG KHÔNG TRÙNG =====
    if (empty($maphong)) {
        $rs = $conn->query("
            SELECT MAX(CAST(SUBSTRING(maphong,2) AS UNSIGNED)) AS max_id
            FROM phong
        ");
        $row = $rs->fetch_assoc();
        $next = intval($row['max_id']) + 1;
        $maphong = 'P' . str_pad($next, 2, '0', STR_PAD_LEFT);
    }

    // Upload hình
    if (!empty($_FILES['hinhanh']['name'])) {
        $ext = pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION);
        $hinhanh = $maphong . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetDir . $hinhanh);
    }

    // Thêm phòng
    $stmt = $conn->prepare("
        INSERT INTO phong
        (maphong, mahomestay, maloai, tenphong, giamoidem, succhua, mota, hinhanh, trangthai)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssdiiss",
        $maphong, $mahomestay, $maloai, $tenphong,
        $giamoidem, $succhua, $mota, $hinhanh, $trangthai
    );

    if (!$stmt->execute()) {
        echo "<script>alert('Lỗi: {$stmt->error}');history.back();</script>";
        exit;
    }

    addTienNghi($conn, $maphong, $tiennghi, $mahomestay);

    echo "<script>
        alert('Thêm phòng thành công!');
        window.location.href='/quanlyhomestay/admin/dashboard.php?page=quanlyphong&act=danhsachphong&mahomestay=$mahomestay';
    </script>";
    exit;
}

// ======================================================
// 2. SỬA PHÒNG
// ======================================================
if ($action === 'edit') {

    // Lấy ảnh cũ
    $old = $conn->prepare("SELECT hinhanh FROM phong WHERE maphong=?");
    $old->bind_param("s", $maphong);
    $old->execute();
    $oldImg = $old->get_result()->fetch_assoc()['hinhanh'];

    $hinhanh = $oldImg;

    // Upload ảnh mới
    if (!empty($_FILES['hinhanh']['name'])) {

        // Xoá ảnh cũ
        if ($oldImg && file_exists($targetDir . $oldImg)) {
            unlink($targetDir . $oldImg);
        }

        $ext = pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION);
        $hinhanh = $maphong . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetDir . $hinhanh);
    }

    // Update phòng
    $stmt = $conn->prepare("
        UPDATE phong SET
            mahomestay=?,
            maloai=?,
            tenphong=?,
            giamoidem=?,
            succhua=?,
            mota=?,
            hinhanh=?,
            trangthai=?
        WHERE maphong=?
    ");

    $stmt->bind_param(
        "sssdissss",
        $mahomestay, $maloai, $tenphong,
        $giamoidem, $succhua, $mota,
        $hinhanh, $trangthai, $maphong
    );

    if (!$stmt->execute()) {
        echo "<script>alert('Lỗi: {$stmt->error}');history.back();</script>";
        exit;
    }

    // Cập nhật tiện nghi
    $conn->query("DELETE FROM tiennghiphong WHERE maphong='$maphong'");
    addTienNghi($conn, $maphong, $tiennghi, $mahomestay);

    echo "<script>
        alert('Cập nhật phòng thành công!');
        window.location.href='../../dashboard.php?page=quanlyphong&act=danhsachphong&mahomestay=$mahomestay';
    </script>";
    exit;
}

echo "Hành động không hợp lệ!";
