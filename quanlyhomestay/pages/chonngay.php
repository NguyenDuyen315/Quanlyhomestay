<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

$maphong = $_GET['maphong'] ?? '';
if ($maphong == '') exit("Thiếu phòng");

$stmt = $conn->prepare("
    SELECT tenphong, giamoidem 
    FROM phong 
    WHERE maphong=? AND trangthai='trong'
");
$stmt->bind_param("s", $maphong);
$stmt->execute();
$phong = $stmt->get_result()->fetch_assoc();
if (!$phong) exit("Phòng không tồn tại");

$today = date('Y-m-d');
?>


<form method="post" action="home.php?page=xuly_datphong">
    <input type="hidden" name="maphong" value="<?= $maphong ?>">
    <input type="hidden" name="tenphong" value="<?= htmlspecialchars($phong['tenphong']) ?>">

    <label>Ngày nhận:</label><br>
    <input type="date" name="ngaynhan" min="<?= $today ?>" required><br><br>

    <label>Ngày trả:</label><br>
    <input type="date" name="ngaytra" min="<?= $today ?>" required><br><br>

    <label>Ghi chú:</label><br>
    <textarea name="ghichu"></textarea><br><br>

    <label>Phương thức thanh toán:</label><br>
    <select name="phuongthuc" required>
        <option value="">-- Chọn phương thức --</option>
        <option value="tienmat">Thanh toán khi nhận phòng</option>
        <option value="vietqr">Thanh toán VietQR</option>
    </select><br><br>

    <button type="submit" class="btn">
        ✅ Xác nhận đặt phòng
    </button>
</form>
