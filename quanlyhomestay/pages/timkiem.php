<?php
include "config.php";

$diadiem  = $_GET['diadiem'] ?? '';
$ngaynhan = $_GET['ngaynhan'] ?? '';
$ngaytra  = $_GET['ngaytra'] ?? '';
$khach    = (int)($_GET['khach'] ?? 1);

/* ===== KIỂM TRA DỮ LIỆU ===== */
if (!$diadiem || !$ngaynhan || !$ngaytra) {
    echo "<p>❌ Thiếu thông tin tìm kiếm</p>";
    return;
}

if ($ngaynhan >= $ngaytra) {
    echo "<p>❌ Ngày trả phòng phải sau ngày nhận phòng</p>";
    return;
}

/*
 LOGIC:
 - Phòng thuộc homestay đúng địa điểm
 - Sức chứa >= số khách
 - Phòng KHÔNG bị trùng lịch trong khoảng ngày nhận → ngày trả
*/

$sql = "
SELECT 
    p.maphong,
    p.tenphong,
    p.giamoidem,
    p.hinhanh,
    p.succhua,
    h.tenhomestay,
    h.thanhpho
FROM phong p
JOIN homestay h ON p.mahomestay = h.mahomestay
WHERE 
    p.trangthai = 'trong'
    AND p.succhua >= ?
    AND (
        h.thanhpho LIKE ?
        OR h.tenhomestay LIKE ?
    )
    AND p.maphong NOT IN (
        SELECT ct.maphong
        FROM ctdatphong ct
        JOIN datphong dp ON ct.madatphong = dp.madatphong
        WHERE dp.trangthai IN ('dadat','dang_o','cho_thanhtoan')
        AND NOT (
            dp.ngaytra <= ?
            OR dp.ngaynhan >= ?
        )
    )
";

$stmt = $conn->prepare($sql);
$like = "%$diadiem%";
$stmt->bind_param(
    "issss",
    $khach,
    $like,
    $like,
    $ngaynhan,
    $ngaytra
);
$stmt->execute();
$result = $stmt->get_result();
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* =============== TRANG KẾT QUẢ TÌM KIẾM - DESIGN ĐẸP 2025 =============== */
body {
    font-family: 'Poppins', sans-serif;
    background: #f0fffe;
    color: #2d4a4e;
    margin: 0;
    padding-top: 120px; /* để tránh bị navbar che */
}

.locations {
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 20px;
}

.section-title {
    font-size: 2.8rem;
    color: #1a3c40;
    text-align: center;
    margin-bottom: 60px;
    position: relative;
}

.section-title b {
    color: #00bfa6;
}

.section-title::after {
    content: '';
    width: 100px;
    height: 5px;
    background: linear-gradient(90deg, #40e0d0, #00bfa6);
    border-radius: 10px;
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
}

/* Grid kết quả */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 40px;
}

/* Card phòng */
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
    height: 260px;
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

.card-body h3 {
    font-size: 1.9rem;
    color: #1a3c40;
    margin-bottom: 16px;
}

.card-body p {
    font-size: 1.1rem;
    color: #555;
    line-height: 1.8;
    margin-bottom: 20px;
}

.price {
    font-size: 2rem;
    font-weight: 700;
    color: #00bfa6;
    margin: 20px 0;
}

.btn {
    display: inline-block;
    background: linear-gradient(135deg, #40e0d0, #00bfa6);
    color: white;
    padding: 16px 40px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(64,224,208,0.3);
}

.btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 40px rgba(64,224,208,0.4);
}

/* Thông báo không có kết quả */
.grid p {
    grid-column: 1 / -1;
    text-align: center;
    font-size: 1.6rem;
    color: #dc2626;
    background: #fee2e2;
    padding: 40px;
    border-radius: 20px;
    border: 2px dashed #fca5a5;
}

/* Responsive */
@media (max-width: 992px) {
    .grid {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }
    .section-title {
        font-size: 2.4rem;
    }
}

@media (max-width: 768px) {
    .section-title {
        font-size: 2.1rem;
    }
    .card-body {
        padding: 24px;
    }
    .card-body h3 {
        font-size: 1.7rem;
    }
    .price {
        font-size: 1.8rem;
    }
}
</style>

<!-- ===== HIỂN THỊ KẾT QUẢ ===== -->
<section class="locations">
    <h2 class="section-title">
        🔍 Kết quả tìm kiếm tại
        "<b><?= htmlspecialchars($diadiem) ?></b>"
        (<?= date('d/m/Y', strtotime($ngaynhan)) ?> →
        <?= date('d/m/Y', strtotime($ngaytra)) ?>)
    </h2>

    <div class="grid">
        <?php if ($result->num_rows == 0): ?>
            <p style="color:red;font-weight:bold">
                ❌ Không có phòng trống phù hợp trong khoảng thời gian này
            </p>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img
                    src="/quanlyhomestay/uploads/phong/<?= htmlspecialchars($row['hinhanh'] ?: 'default.jpg') ?>"
                    alt="Phòng">

                <div class="card-body">
                    <h3><?= htmlspecialchars($row['tenphong']) ?></h3>

                    <p>
                        🏠 <?= htmlspecialchars($row['tenhomestay']) ?><br>
                        📍 <?= htmlspecialchars($row['thanhpho']) ?><br>
                        👥 Sức chứa: <?= $row['succhua'] ?> khách
                    </p>

                    <div class="price">
                        💰 <?= number_format($row['giamoidem']) ?> đ / đêm
                    </div>

                    <a
                        href="home.php?page=chitietphong&maphong=<?= $row['maphong'] ?>&ngaynhan=<?= $ngaynhan ?>&ngaytra=<?= $ngaytra ?>"
                        class="btn">
                        Xem phòng
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>