<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include __DIR__ . "/../config.php";

/* ========= KIỂM TRA ĐĂNG NHẬP ========= */
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Vui lòng đăng nhập'); history.back();</script>";
    exit;
}

$user = $_SESSION['user'];
$manguoidung = $user['manguoidung'];

/* ========= NHẬN DATA ========= */
$maphong    = $_POST['maphong'] ?? '';
$ngaynhan   = $_POST['ngaynhan'] ?? '';
$ngaytra    = $_POST['ngaytra'] ?? '';
$ghichu     = $_POST['ghichu'] ?? '';
$phuongthuc = $_POST['phuongthuc'] ?? '';

if (!$maphong || !$ngaynhan || !$ngaytra || !$phuongthuc) {
    echo "<script>alert('Thiếu thông tin'); history.back();</script>";
    exit;
}

/* ========= KIỂM TRA NGÀY ========= */
$today = date('Y-m-d');
if ($ngaynhan < $today || $ngaytra <= $ngaynhan) {
    echo "<script>alert('Ngày nhận / trả không hợp lệ'); history.back();</script>";
    exit;
}

/* =====================================================
   KIỂM TRA TRÙNG LỊCH (CHUẨN – ĐÃ TEST)
===================================================== */
/* =====================================================
   KIỂM TRA TRÙNG LỊCH (CHUẨN KHÁCH SẠN / HOMESTAY)
   - dadat
   - dang_o
   - cho_thanhtoan
===================================================== */

$sql = "
    SELECT dp.ngaynhan, dp.ngaytra
    FROM ctdatphong ct
    JOIN datphong dp ON ct.madatphong = dp.madatphong
    WHERE ct.maphong = ?
      AND dp.trangthai IN ('dadat','dang_o','cho_thanhtoan')
      AND NOT (
            ? >= dp.ngaytra
            OR
            ? <= dp.ngaynhan
      )
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sss",
    $maphong,     // phòng đang đặt
    $ngaynhan,    // ngày nhận mới
    $ngaytra      // ngày trả mới
);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo "<script>
        alert('❌ Phòng đã được đặt từ " .
        date('d/m/Y', strtotime($row['ngaynhan'])) .
        " đến " .
        date('d/m/Y', strtotime($row['ngaytra'])) .
        "');
        history.back();
    </script>";
    exit;
}

$stmt->close();


/* ========= LẤY GIÁ PHÒNG ========= */
$stmt = $conn->prepare("SELECT giamoidem FROM phong WHERE maphong=?");
$stmt->bind_param("s", $maphong);
$stmt->execute();
$phong = $stmt->get_result()->fetch_assoc();

if (!$phong) {
    echo "<script>alert('Không tìm thấy phòng'); history.back();</script>";
    exit;
}

/* ========= TÍNH TIỀN ========= */
$songay    = (strtotime($ngaytra) - strtotime($ngaynhan)) / 86400;
$giatien   = (float)$phong['giamoidem'];
$thanhtien = $songay * $giatien;

/* ========= TẠO MÃ (SỬA LỖI CHÍNH Ở ĐÂY) ========= */
$madatphong  = uniqid("DP");
$mact        = uniqid("CT");
$mathanhtoan = uniqid("TT");

/* ========= TRẠNG THÁI ========= */
if ($phuongthuc === 'tienmat') {
    $trangthai_dp = 'cho_thanhtoan';
    $trangthai_tt = 'cho';
    $maphuongthuc = 'PT04';
    $ngaytt       = null;
    $ghichu_tt    = 'Thanh toán khi nhận phòng';
} else {
    $trangthai_dp = 'dadat';
    $trangthai_tt = 'dathanhtoan';
    $maphuongthuc = 'PT03';
    $ngaytt       = date('Y-m-d H:i:s');
    $ghichu_tt    = 'Thanh toán VietQR';
}

/* ========= TRANSACTION ========= */
$conn->begin_transaction();

try {

    /* ==== datphong ==== */
    $stmt = $conn->prepare("
        INSERT INTO datphong
        (madatphong, manguoidung, ngaynhan, ngaytra, tongtien, trangthai, ghichu)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssssiss",
        $madatphong,
        $manguoidung,
        $ngaynhan,
        $ngaytra,
        $thanhtien,
        $trangthai_dp,
        $ghichu
    );
    $stmt->execute();

    /* ==== ctdatphong ==== */
    $stmt = $conn->prepare("
        INSERT INTO ctdatphong
        (mact, madatphong, maphong, giatien, songay, thanhtien)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "sssidd",
        $mact,
        $madatphong,
        $maphong,
        $giatien,
        $songay,
        $thanhtien
    );
    $stmt->execute();

    /* ==== thanhtoan ==== */
    $stmt = $conn->prepare("
        INSERT INTO thanhtoan
        (mathanhtoan, madatphong, maphuongthuc, sotien, ngaythanhtoan, trangthai, ghichu)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "sssisss",
        $mathanhtoan,
        $madatphong,
        $maphuongthuc,
        $thanhtien,
        $ngaytt,
        $trangthai_tt,
        $ghichu_tt
    );
    $stmt->execute();

    $conn->commit();

    echo "<script>
        alert('🎉 Đặt phòng thành công');
        window.location = '../home.php';
    </script>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>
        alert('Lỗi hệ thống: " . addslashes($e->getMessage()) . "');
        history.back();
    </script>";
}
