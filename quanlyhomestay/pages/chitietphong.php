<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

/* ===== LẤY MAPHONG ===== */
$maphong = $_GET['maphong'] ?? '';
if ($maphong == '') die("Thiếu mã phòng");

/* ===== THÔNG TIN PHÒNG + HOMESTAY ===== */
$stmt = $conn->prepare("
    SELECT 
        p.*, 
        l.tenloai,
        h.tenhomestay,
        h.diachi,
        h.thanhpho
    FROM phong p
    JOIN homestay h ON p.mahomestay = h.mahomestay
    LEFT JOIN loaiphong l ON p.maloai = l.maloai
    WHERE p.maphong = ?
");
$stmt->bind_param("s", $maphong);
$stmt->execute();
$phong = $stmt->get_result()->fetch_assoc();
if (!$phong) die("Phòng không tồn tại");

/* ===== TIỆN NGHI PHÒNG ===== */
$tiennghi = [];
$stmt = $conn->prepare("
    SELECT t.tentiennghi, t.icon
    FROM tiennghiphong tp
    JOIN tiennghi t ON tp.ma_tiennghi = t.matiennghi
    WHERE tp.maphong = ?
");
$stmt->bind_param("s", $maphong);
$stmt->execute();
$rs = $stmt->get_result();
while ($r = $rs->fetch_assoc()) $tiennghi[] = $r;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($phong['tenphong']) ?> - Nhà Của Gió</title>
<link rel="stylesheet" href="/quanlyhomestay/css/home.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ===== STYLE CHI TIẾT PHÒNG ===== */
body { font-family: 'Poppins', sans-serif; background:#f0fffe; color:#2d4a4e; }
.room-detail { max-width: 1300px; margin:0 auto; padding:40px 20px; }
.room-header { text-align:center; margin-bottom:30px; }
.room-header h1 { font-size:3.2rem; color:#1a3c40; margin-bottom:12px; }
.room-location { font-size:1.3rem; color:#40e0d0; font-weight:500; }
.main-image { width:100%; max-height:600px; border-radius:24px; overflow:hidden; box-shadow:0 20px 50px rgba(64,224,208,0.25); margin-bottom:50px; }
.main-image img { width:100%; height:100%; object-fit:cover; transition:transform 0.6s ease; }
.main-image img:hover { transform: scale(1.05); }
.room-content { display:grid; grid-template-columns:1fr 420px; gap:60px; align-items:start; }
.room-info h3 { font-size:1.8rem; color:#1a3c40; margin:35px 0 18px; padding-bottom:10px; border-bottom:3px solid #40e0d0; display:inline-block; }
.price-highlight { font-size:2.4rem; font-weight:700; color:#00bfa6; margin:10px 0; }
.info-item { margin:18px 0; font-size:1.1rem; display:flex; align-items:center; gap:10px; }
.info-item i { color:#40e0d0; font-size:1.3rem; }
.amenities { display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:16px; margin:20px 0; }
.amenity-item { background:#e0f2f1; padding:14px 18px; border-radius:16px; text-align:center; font-weight:500; box-shadow:0 4px 15px rgba(64,224,208,0.1); transition:0.3s; }
.amenity-item:hover { transform: translateY(-5px); background:#b2ebe3; }
.amenity-item i { font-size:1.6rem; color:#00bfa6; margin-bottom:8px; display:block; }
.booking-card { background:white; padding:36px; border-radius:24px; box-shadow:0 20px 50px rgba(64,224,208,0.2); position:sticky; top:120px; border:1px solid #e0f2f1; }
.booking-card h2 { font-size:2rem; color:#1a3c40; margin-bottom:24px; text-align:center; }
.booking-form label { display:block; font-weight:600; margin:16px 0 8px; color:#2d4a4e; }
.booking-form input[type="date"], .booking-form textarea { width:100%; padding:14px 16px; border:2px solid #e0f2f1; border-radius:12px; font-size:1rem; background:#f8fffe; transition:0.3s; }
.booking-form input:focus, .booking-form textarea:focus { outline:none; border-color:#40e0d0; background:white; box-shadow:0 0 0 4px rgba(64,224,208,0.15); }
.booking-form textarea { resize:vertical; min-height:100px; }
.booking-btn { margin-top:30px; width:100%; padding:16px; background:linear-gradient(135deg,#40e0d0,#00bfa6); color:white; border:none; border-radius:16px; font-size:1.2rem; font-weight:600; cursor:pointer; box-shadow:0 10px 30px rgba(64,224,208,0.3); transition:0.4s; }
.booking-btn:hover { transform:translateY(-4px); box-shadow:0 15px 40px rgba(64,224,208,0.4); }

@media(max-width:992px){ .room-content{grid-template-columns:1fr; gap:40px;} .booking-card{position:static;} }
@media(max-width:768px){ .room-header h1{font-size:2.5rem;} .main-image{max-height:400px;} .amenities{grid-template-columns:1fr 1fr;} .booking-card{padding:28px;} }
</style>
</head>
<body>

<div class="room-detail">
    <div class="room-header">
        <h1><?= htmlspecialchars($phong['tenphong']) ?></h1>
        <p class="room-location">
            <?= htmlspecialchars($phong['tenhomestay']) ?> – 
            <?= htmlspecialchars($phong['diachi']) ?>, 
            <?= htmlspecialchars($phong['thanhpho']) ?>
        </p>
    </div>

    <?php if (!empty($phong['hinhanh'])): ?>
    <div class="main-image">
        <img src="/quanlyhomestay/uploads/phong/<?= htmlspecialchars($phong['hinhanh']) ?>" alt="<?= htmlspecialchars($phong['tenphong']) ?>">
    </div>
    <?php endif; ?>

    <div class="room-content">

        <div class="room-info">
            <h3>💰 Giá phòng / đêm</h3>
            <div class="price-highlight"><?= number_format($phong['giamoidem']) ?> đ</div>

            <h3>👥 Sức chứa</h3>
            <div class="info-item"><i class="fas fa-users"></i> <?= $phong['succhua'] ?> khách</div>

            <h3>🏷️ Loại phòng</h3>
            <div class="info-item"><i class="fas fa-bed"></i> <?= htmlspecialchars($phong['tenloai']) ?></div>

            <h3>📝 Mô tả phòng</h3>
            <p style="font-size:1.1rem;line-height:1.8;color:#444;">
                <?= nl2br(htmlspecialchars($phong['mota'] ?: 'Phòng được trang bị đầy đủ tiện nghi, mang đến trải nghiệm lưu trú thoải mái và thư giãn.')) ?>
            </p>

            <h3>⭐ Tiện nghi nổi bật</h3>
            <?php if (!empty($tiennghi)): ?>
            <div class="amenities">
                <?php foreach ($tiennghi as $tn): ?>
                <div class="amenity-item">
                    <i class="<?= htmlspecialchars($tn['icon']) ?>"></i>
                    <?= htmlspecialchars($tn['tentiennghi']) ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p>Đang cập nhật tiện nghi...</p>
            <?php endif; ?>
        </div>

        <!-- FORM ĐẶT PHÒNG -->
        <div class="booking-card">
            <h2>📅 Đặt phòng ngay</h2>

            <form class="booking-form" action="/quanlyhomestay/pages/xulydatphong.php" method="POST">
                <input type="hidden" name="maphong" value="<?= $maphong ?>">
                <input type="hidden" name="tenphong" value="<?= htmlspecialchars($phong['tenphong']) ?>">

                <label>Ngày nhận phòng</label>
                <input type="date" name="ngaynhan" required min="<?= date('Y-m-d') ?>">

                <label>Ngày trả phòng</label>
                <input type="date" name="ngaytra" required>

                <label>Ghi chú (tùy chọn)</label>
                <textarea name="ghichu" placeholder="Ví dụ: Muốn phòng view biển, có trẻ em đi cùng..."></textarea>

                <label>Phương thức thanh toán</label>
                <div style="margin:10px 0">
                    <label style="display:block;margin-bottom:8px;">
                        <input type="radio" name="phuongthuc" value="tienmat" required>
                        💵 Thanh toán khi nhận phòng
                    </label>

                    <label style="display:block;">
                        <input type="radio" name="phuongthuc" value="vietqr">
                        📱 Thanh toán VietQR
                    </label>
                </div>

                <button type="submit" class="booking-btn">
                    ✅ Đặt phòng ngay
                </button>
            </form>
        </div>

    </div>
</div>

</body>
</html>
