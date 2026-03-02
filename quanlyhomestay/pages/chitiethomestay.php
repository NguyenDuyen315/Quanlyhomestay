<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

/* ===== LẤY MAHOMESTAY ===== */
$mahomestay = $_GET['mahomestay'] ?? '';
if ($mahomestay === '') die("Thiếu mã homestay");

/* ===== HOMESTAY ===== */
$stmt = $conn->prepare("
    SELECT * FROM homestay 
    WHERE mahomestay = ? AND trangthai='hoatdong'
");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$homestay = $stmt->get_result()->fetch_assoc();
if (!$homestay) die("Homestay không tồn tại");

/* ===== TIỆN NGHI HOMESTAY ===== */
$tiennghi_hs = [];
$stmt = $conn->prepare("
    SELECT t.tentiennghi, t.icon
    FROM tiennghihomestay th
    JOIN tiennghi t ON th.ma_tiennghi = t.matiennghi
    WHERE th.mahomestay = ?
");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$rs = $stmt->get_result();
while ($r = $rs->fetch_assoc()) $tiennghi_hs[] = $r;

/* ===== PHÒNG ===== */
$stmt = $conn->prepare("
    SELECT p.*, l.tenloai
    FROM phong p
    LEFT JOIN loaiphong l ON p.maloai = l.maloai
    WHERE p.mahomestay = ? AND p.trangthai='trong'
");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$phong = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

/* ===== TIỆN NGHI PHÒNG ===== */
$tiennghi_phong = [];
$rs = $conn->query("
    SELECT tp.maphong, t.tentiennghi, t.icon
    FROM tiennghiphong tp
    JOIN tiennghi t ON tp.ma_tiennghi = t.matiennghi
");
while ($r = $rs->fetch_assoc()) {
    $tiennghi_phong[$r['maphong']][] = $r;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($homestay['tenhomestay']) ?> - Nhà Của Gió</title>

<link rel="stylesheet" href="/quanlyhomestay/css/home.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =============== CHI TIẾT HOMESTAY - DESIGN SANG TRỌNG 2025 =============== */
body {
    font-family: 'Poppins', sans-serif;
    background: #f0fffe;
    color: #2d4a4e;
    line-height: 1.6;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* Hero ảnh lớn */
.hero-image {
    width: 100%;
    height: 700px;
    border-radius: 32px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(64,224,208,0.25);
    margin-bottom: 60px;
    position: relative;
}

.hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.hero-image:hover img {
    transform: scale(1.08);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.6));
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 50px 60px;
    color: white;
}

.hero-title {
    font-size: 3.8rem;
    margin-bottom: 12px;
    text-shadow: 0 4px 15px rgba(0,0,0,0.5);
}

.hero-subtitle {
    font-size: 1.5rem;
    opacity: 0.95;
}

/* Danh sách phòng */
.rooms-section {
    margin-top: 80px;
}

.section-title {
    font-size: 2.8rem;
    color: #1a3c40;
    text-align: center;
    margin-bottom: 50px;
    position: relative;
}

.section-title::after {
    content: '';
    width: 120px;
    height: 4px;
    background: #40e0d0;
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
}

/* Grid phòng */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 40px;
}

.card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(64,224,208,0.15);
    transition: all 0.4s ease;
    border: 1px solid #e0f2f1;
}

.card:hover {
    transform: translateY(-15px);
    box-shadow: 0 30px 70px rgba(64,224,208,0.25);
}

.card img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.card:hover img {
    transform: scale(1.1);
}

.card-body {
    padding: 32px;
    text-align: center;
}

.card-title {
    font-size: 1.9rem;
    color: #1a3c40;
    margin-bottom: 12px;
}

.card-info {
    font-size: 1.1rem;
    color: #555;
    margin-bottom: 18px;
}

.price {
    font-size: 1.8rem;
    font-weight: 700;
    color: #00bfa6;
    margin-bottom: 24px;
}

.card-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 14px 32px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.4s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-view {
    background: #40e0d0;
    color: white;
}

.btn-view:hover {
    background: #00bfa6;
    transform: translateY(-3px);
}

.btn-book {
    background: linear-gradient(135deg, #40e0d0, #00bfa6);
    color: white;
    box-shadow: 0 8px 25px rgba(64,224,208,0.3);
}

.btn-book:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(64,224,208,0.4);
}

/* Box chọn ngày (từ fetch) */
.chonngay-box {
    background: #f8fffe;
    padding: 24px;
    border-radius: 20px;
    margin-top: 20px;
    box-shadow: 0 10px 30px rgba(64,224,208,0.15);
    border: 2px solid #e0f2f1;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-image { height: 500px; }
    .hero-title { font-size: 3rem; }
    .grid { grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); }
}

@media (max-width: 768px) {
    .hero-image { height: 400px; }
    .hero-title { font-size: 2.5rem; }
    .section-title { font-size: 2.3rem; }
    .card-body { padding: 28px; }
}
</style>
</head>
<body>

<div class="container">

    <!-- Hero ảnh homestay -->
    <div class="hero-image">
        <img src="/quanlyhomestay/uploads/homestay/<?= htmlspecialchars($homestay['hinhanh']) ?>" alt="<?= htmlspecialchars($homestay['tenhomestay']) ?>">
        <div class="hero-overlay">
            <h1 class="hero-title"><?= htmlspecialchars($homestay['tenhomestay']) ?></h1>
            <p class="hero-subtitle"><?= htmlspecialchars($homestay['diachi']) ?> – <?= htmlspecialchars($homestay['thanhpho']) ?></p>
        </div>
    </div>

    <!-- Danh sách phòng -->
    <div class="rooms-section">
        <h2 class="section-title">Khám phá các phòng</h2>
        <div class="grid">
            <?php foreach ($phong as $p): ?>
            <div class="card">
                <img src="/quanlyhomestay/uploads/phong/<?= htmlspecialchars($p['hinhanh'] ?? 'noimg.png') ?>" alt="<?= htmlspecialchars($p['tenphong']) ?>">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($p['tenphong']) ?></h3>
                    <p class="card-info"><?= htmlspecialchars($p['tenloai']) ?> • <?= $p['succhua'] ?> khách</p>
                    <p class="price"><?= number_format($p['giamoidem']) ?>đ / đêm</p>

                    <div class="card-buttons">
                        <a href="home.php?page=chitietphong&maphong=<?= $p['maphong'] ?>" class="btn btn-view">
                            👁️ Xem chi tiết
                        </a>
                        <button class="btn btn-book" onclick="openChonNgay('<?= $p['maphong'] ?>')">
                            📅 Đặt phòng ngay
                        </button>
                    </div>

                    <div id="chonngay-<?= $p['maphong'] ?>" class="chonngay-box" style="display:none;"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<script>
function openChonNgay(maphong) {
    const box = document.getElementById("chonngay-" + maphong);

    // Ẩn các box khác
    document.querySelectorAll(".chonngay-box").forEach(b => {
        if (b !== box) b.style.display = "none";
    });

    fetch("/quanlyhomestay/pages/chonngay.php?maphong=" + maphong)
        .then(r => r.text())
        .then(html => {
            box.innerHTML = html;
            box.style.display = "block";
        });
}
</script>

</body>
</html>