<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

$user = $_SESSION['user'] ?? null;
if (!$user) {
    header("Location: ../home.php");
    exit;
}

if ($user['capdo'] !== 'super') {
    die("Bạn không có quyền truy cập trang quản trị hệ thống");
}

// ====================
// THỐNG KÊ TỔNG QUAN
// ====================

// 1. Tổng doanh thu (chỉ tính đơn đã thanh toán)
$sql = "SELECT SUM(tt.sotien) AS doanhthu FROM thanhtoan tt WHERE tt.trangthai='dathanhtoan'";
$res = $conn->query($sql);
$totals['doanhthu'] = $res->fetch_assoc()['doanhthu'] ?? 0;

// 2. Số đơn
$sql = "
SELECT 
    COUNT(*) AS tong_don,
    SUM(CASE WHEN dp.trangthai='hoanthanh' THEN 1 ELSE 0 END) AS hoanthanh,
    SUM(CASE WHEN dp.trangthai='cho_thanhtoan' THEN 1 ELSE 0 END) AS chothanhtoan,
    SUM(CASE WHEN dp.trangthai='huy' THEN 1 ELSE 0 END) AS huy
FROM datphong dp
";
$res = $conn->query($sql);
$totals['don'] = $res->fetch_assoc();

// 3. Số lượng homestay, phòng, khách
$totals['homestay'] = $conn->query("SELECT COUNT(*) AS tong_homestay FROM homestay")->fetch_assoc()['tong_homestay'];
$totals['phong']    = $conn->query("SELECT COUNT(*) AS tong_phong FROM phong")->fetch_assoc()['tong_phong'];
$totals['khach']    = $conn->query("SELECT COUNT(*) AS tong_khach FROM nguoidung")->fetch_assoc()['tong_khach'];

// 4. Doanh thu theo 7 ngày gần nhất
$sql = "
SELECT DATE(tt.ngaythanhtoan) AS ngay, SUM(tt.sotien) AS doanhthu
FROM thanhtoan tt
WHERE tt.trangthai='dathanhtoan' AND tt.ngaythanhtoan >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY DATE(tt.ngaythanhtoan)
ORDER BY DATE(tt.ngaythanhtoan)
";
$res = $conn->query($sql);
$chart_labels = [];
$chart_data   = [];
while($row = $res->fetch_assoc()){
    $chart_labels[] = $row['ngay'];
    $chart_data[]   = (float)$row['doanhthu'];
}

// 5. Tỷ lệ trạng thái đơn
$sql = "
SELECT dp.trangthai, COUNT(*) AS soluong
FROM datphong dp
GROUP BY dp.trangthai
";
$res = $conn->query($sql);
$status_labels = [];
$status_data   = [];
while($row = $res->fetch_assoc()){
    $status_labels[] = $row['trangthai'];
    $status_data[]   = (int)$row['soluong'];
}

// 6. Doanh thu từng homestay
$homestay_revenue = [];
$sql = "
SELECT h.tenhomestay, IFNULL(SUM(tt.sotien),0) AS doanhthu
FROM homestay h
LEFT JOIN phong p ON h.mahomestay = p.mahomestay
LEFT JOIN ctdatphong ct ON p.maphong = ct.maphong
LEFT JOIN datphong dp ON ct.madatphong = dp.madatphong
LEFT JOIN thanhtoan tt ON dp.madatphong = tt.madatphong AND tt.trangthai='dathanhtoan'
GROUP BY h.mahomestay
ORDER BY doanhthu DESC
";
$res = $conn->query($sql);
while($row = $res->fetch_assoc()){
    $homestay_revenue[] = $row;
}

// Dữ liệu cho biểu đồ cột
$hs_labels = [];
$hs_data   = [];
foreach($homestay_revenue as $h){
    $hs_labels[] = $h['tenhomestay'];
    $hs_data[]   = (float)$h['doanhthu'];
}
?>

<h2 class="text-2xl font-bold mb-4">🏠 Dashboard tổng quan</h2>

<div style="display:flex; gap:16px; flex-wrap:wrap; margin-bottom:20px;">
    <div class="box p-4 shadow bg-white">
        <b>Tổng doanh thu:</b> <span style="color:green; font-weight:bold;"><?= number_format($totals['doanhthu']) ?> đ</span>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Tổng số đơn:</b> <?= $totals['don']['tong_don'] ?>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Đơn hoàn thành:</b> <?= $totals['don']['hoanthanh'] ?>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Đơn chờ thanh toán:</b> <?= $totals['don']['chothanhtoan'] ?>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Đơn hủy:</b> <?= $totals['don']['huy'] ?>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Tổng homestay:</b> <?= $totals['homestay'] ?>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Tổng phòng:</b> <?= $totals['phong'] ?>
    </div>
    <div class="box p-4 shadow bg-white">
        <b>Tổng khách:</b> <?= $totals['khach'] ?>
    </div>
</div>

<h3 class="text-xl font-bold mt-6 mb-2">📈 Doanh thu 7 ngày gần nhất</h3>
<canvas id="doanhthuChart" width="600" height="250"></canvas>

<h3 class="text-xl font-bold mt-6 mb-2">📊 Tỷ lệ trạng thái đơn</h3>
<canvas id="statusChart" width="600" height="250"></canvas>

<h3 class="text-xl font-bold mt-6 mb-2">🏠 Doanh thu theo từng homestay</h3>
<div style="display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
<?php foreach($homestay_revenue as $h): ?>
    <div class="box p-3 shadow bg-white">
        <b><?= htmlspecialchars($h['tenhomestay']) ?>:</b> 
        <span style="color:green; font-weight:bold;"><?= number_format($h['doanhthu']) ?> đ</span>
    </div>
<?php endforeach; ?>
</div>
<canvas id="homestayChart" width="600" height="250"></canvas>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Biểu đồ doanh thu 7 ngày gần nhất
const ctx1 = document.getElementById('doanhthuChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Doanh thu (đ)',
            data: <?= json_encode($chart_data) ?>,
            backgroundColor: 'rgba(54,162,235,0.2)',
            borderColor: 'rgba(54,162,235,1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive:true, plugins:{legend:{display:true}} }
});

// Biểu đồ tỷ lệ trạng thái đơn
const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($status_labels) ?>,
        datasets: [{
            data: <?= json_encode($status_data) ?>,
            backgroundColor: ['#36A2EB','#FFCE56','#FF6384','#4BC0C0','#9966FF','#FF9F40']
        }]
    },
    options: { responsive:true, plugins:{legend:{position:'bottom'}} }
});

// Biểu đồ doanh thu từng homestay
const ctx3 = document.getElementById('homestayChart').getContext('2d');
new Chart(ctx3, {
    type: 'bar',
    data: {
        labels: <?= json_encode($hs_labels) ?>,
        datasets: [{
            label: 'Doanh thu (đ)',
            data: <?= json_encode($hs_data) ?>,
            backgroundColor: 'rgba(75, 192, 192, 0.6)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive:true, plugins:{legend:{display:true}}, scales:{y:{beginAtZero:true}} }
});
</script>
<style>
/* =============== DASHBOARD QUẢN TRỊ - MÀU TRẮNG XÁM + XANH ĐẬM =============== */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    color: #1e293b;
    margin: 0;
    padding: 40px 20px;
    min-height: 100vh;
}

h2.text-2xl {
    font-size: 2.8rem;
    font-weight: 700;
    color: #0f172a;
    text-align: center;
    margin-bottom: 50px;
    position: relative;
}

h2.text-2xl::after {
    content: '';
    width: 120px;
    height: 5px;
    background: linear-gradient(90deg, #0ea5e9, #0369a1);
    border-radius: 10px;
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
}

h3.text-xl {
    font-size: 2rem;
    font-weight: 600;
    color: #0f172a;
    margin: 60px 0 30px;
    text-align: center;
    position: relative;
}

h3.text-xl::after {
    content: '';
    width: 80px;
    height: 4px;
    background: #0ea5e9;
    border-radius: 10px;
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
}

/* Các box thống kê tổng quan */
.box {
    background: white;
    padding: 28px 32px;
    border-radius: 24px;
    box-shadow: 0 15px 40px rgba(148, 163, 184, 0.15);
    flex: 1;
    min-width: 220px;
    text-align: center;
    transition: all 0.4s ease;
    border: 1px solid #e2e8f0;
}

.box:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(148, 163, 184, 0.25);
}

.box b {
    display: block;
    font-size: 1.1rem;
    color: #64748b;
    margin-bottom: 12px;
    font-weight: 500;
}

.box span {
    font-size: 2rem;
    font-weight: 700;
    color: #0369a1; /* Xanh đậm cho số liệu nổi bật */
}

/* Doanh thu giữ màu xanh đậm */
.box span[style*="green"] {
    color: #0369a1 !important;
}

/* Layout grid cho các box */
div[style*="display:flex; gap:16px"] {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
    max-width: 1400px;
    margin-left: auto;
    margin-right: auto;
}

/* Danh sách doanh thu từng homestay */
div[style*="display:flex; flex-wrap:wrap; gap:12px"] {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    max-width: 1400px;
    margin: 40px auto 60px;
}

/* Biểu đồ */
canvas {
    background: white;
    padding: 30px;
    border-radius: 28px;
    box-shadow: 0 20px 50px rgba(148, 163, 184, 0.15);
    max-width: 100%;
    height: auto !important;
    margin: 0 auto;
    display: block;
    border: 1px solid #e2e8f0;
}

/* Responsive */
@media (max-width: 992px) {
    div[style*="display:flex; gap:16px"],
    div[style*="display:flex; flex-wrap:wrap; gap:12px"] {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }
    
    h2.text-2xl { font-size: 2.4rem; }
    h3.text-xl { font-size: 1.8rem; }
}

@media (max-width: 768px) {
    body { padding: 30px 15px; }
    
    h2.text-2xl { font-size: 2.2rem; }
    h3.text-xl { font-size: 1.7rem; }
    
    .box {
        padding: 24px;
    }
    
    .box span {
        font-size: 1.8rem;
    }
    
    canvas {
        padding: 20px;
    }
}
</style>