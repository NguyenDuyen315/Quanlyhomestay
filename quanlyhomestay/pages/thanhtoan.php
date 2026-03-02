<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

/* ===== KIỂM TRA ĐĂNG NHẬP ===== */
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Vui lòng đăng nhập'); history.back();</script>";
    exit;
}

$user = $_SESSION['user'];
$manguoidung = $user['manguoidung'];

/* ===== NHẬN DATA TỪ FORM ===== */
$maphong  = $_POST['maphong']  ?? '';
$tenphong = $_POST['tenphong'] ?? '';
$giaphong = (int)($_POST['giaphong'] ?? 0);
$ngaynhan = $_POST['ngaynhan'] ?? '';
$ngaytra  = $_POST['ngaytra'] ?? '';
$ghichu   = $_POST['ghichu'] ?? '';

if ($maphong === '' || $ngaynhan === '' || $ngaytra === '') {
    echo "<script>alert('Thiếu thông tin'); history.back();</script>";
    exit;
}

/* ===== TÍNH SỐ NGÀY & THANH TIỀN ===== */
$songay = (int)((strtotime($ngaytra) - strtotime($ngaynhan)) / 86400);
$thanhtien = $songay * $giaphong;

/* ===== TẠO MÃ QR VIETQR ===== */
/* Đây là ví dụ cơ bản: dùng dữ liệu VietQR mẫu */
$vietqr_data = "VietQR:1234567890;amount:$thanhtien";

/* ===== HIỂN THỊ ===== */
?>

<h2>Thanh toán phòng: <?= htmlspecialchars($tenphong) ?></h2>
<p>Ngày nhận: <?= $ngaynhan ?> | Ngày trả: <?= $ngaytra ?></p>
<p>Số đêm: <?= $songay ?> | Giá/đêm: <?= number_format($giaphong) ?> đ</p>
<p><strong>Tổng tiền: <?= number_format($thanhtien) ?> đ</strong></p>

<h3>Quét QR để thanh toán VietQR</h3>
<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($vietqr_data) ?>" alt="QR VietQR">

<form method="post" action="/quanlyhomestay/pages/xuly_datphong.php">
    <input type="hidden" name="maphong" value="<?= $maphong ?>">
    <input type="hidden" name="ngaynhan" value="<?= $ngaynhan ?>">
    <input type="hidden" name="ngaytra" value="<?= $ngaytra ?>">
    <input type="hidden" name="ghichu" value="<?= htmlspecialchars($ghichu) ?>">

    <button type="submit" class="btn">
        ✅ Xác nhận đã thanh toán
    </button>
</form>
