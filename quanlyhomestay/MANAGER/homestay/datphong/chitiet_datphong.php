<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

if (!isset($_SESSION['user'])) die("⚠️ Chưa đăng nhập!");

$madatphong = $_GET['madatphong'] ?? '';
if ($madatphong == '') die("⚠️ Thiếu mã đặt phòng");

/* ===== ĐƠN + KHÁCH ===== */
$sql = "
    SELECT dp.*, 
           COALESCE(u.hoten, dp.tenkhach) AS hoten,
           u.email, u.sodienthoai
    FROM datphong dp
    LEFT JOIN nguoidung u ON dp.manguoidung = u.manguoidung
    WHERE dp.madatphong = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $madatphong);
$stmt->execute();
$dp = $stmt->get_result()->fetch_assoc();
if (!$dp) die("Không tìm thấy đơn");

/* ===== PHÒNG ===== */
$sql2 = "
    SELECT h.tenhomestay, p.tenphong, ct.giatien, ct.songay, ct.thanhtien
    FROM ctdatphong ct
    JOIN phong p ON ct.maphong = p.maphong
    JOIN homestay h ON p.mahomestay = h.mahomestay
    WHERE ct.madatphong = ?
";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $madatphong);
$stmt2->execute();
$ct = $stmt2->get_result();

/* ===== TRẠNG THÁI ===== */
function statusBadge($tt) {
    return match($tt) {
        'dadat'     => "<span class='badge badge-warn'>Chờ nhận phòng</span>",
        'dang_o'    => "<span class='badge badge-blue'>Đang ở</span>",
        'hoanthanh' => "<span class='badge badge-green'>Đã thanh toán</span>",
        'huy'       => "<span class='badge badge-red'>Đã hủy</span>",
        default     => "<span class='badge'>Không rõ</span>",
    };
}
?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-5">
    <a href="dashboard.php?page=datphong"
       class="px-4 py-2 bg-gray-600 text-black rounded hover:bg-gray-700">
        ⬅ Quay lại
    </a>

    <?php if ($dp['trangthai'] === 'hoanthanh' || 'dang_o'): ?>
        <button
            onclick="window.open(
                'print_datphong.php?madatphong=<?= urlencode($madatphong) ?>',
                '_blank'
            )"
            class="px-4 py-2 bg-green-600 text-black rounded hover:bg-green-700">
            🖨 In hóa đơn
        </button>
    <?php else: ?>
        <button disabled
            class="px-4 py-2 bg-gray-400 text-black rounded hover:bg-green-700">
            🖨 Chưa thể in
        </button>
    <?php endif; ?>
</div>

<h2 class="text-2xl font-bold mb-4">
    Chi tiết đặt phòng <span class="text-gray-500">(<?= $madatphong ?>)</span>
</h2>

<!-- THÔNG TIN KHÁCH -->
<div class="card">
    <h3 class="card-title">👤 Thông tin khách hàng</h3>
    <div class="grid grid-cols-2 gap-3">
        <p><b>Tên:</b> <?= htmlspecialchars($dp['hoten']) ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($dp['email'] ?? '—') ?></p>
        <p><b>SĐT:</b> <?= htmlspecialchars($dp['sodienthoai'] ?? '—') ?></p>
        <p><b>Trạng thái:</b> <?= statusBadge($dp['trangthai']) ?></p>
        <p><b>Ngày tạo:</b> <?= $dp['ngaytao'] ?></p>
    </div>
</div>

<!-- THỜI GIAN -->
<div class="card">
    <h3 class="card-title">📅 Thời gian lưu trú</h3>
    <p><b>Nhận phòng:</b> <?= $dp['ngaynhan'] ?></p>
    <p><b>Trả phòng:</b> <?= $dp['ngaytra'] ?></p>
</div>

<!-- PHÒNG -->
<div class="card">
    <h3 class="card-title">🏠 Phòng đã đặt</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Homestay</th>
                <th>Phòng</th>
                <th>Giá/đêm</th>
                <th>Số ngày</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($r = $ct->fetch_assoc()): ?>
            <tr>
                <td><?= $r['tenhomestay'] ?></td>
                <td><?= $r['tenphong'] ?></td>
                <td><?= number_format($r['giatien']) ?> đ</td>
                <td><?= $r['songay'] ?></td>
                <td class="text-green-700 font-semibold">
                    <?= number_format($r['thanhtien']) ?> đ
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- TỔNG TIỀN -->
<div class="card text-right">
    <h3 class="text-xl font-bold">
        Tổng cộng:
        <span class="text-green-700">
            <?= number_format($dp['tongtien']) ?> đ
        </span>
    </h3>
</div>

<!-- STYLE -->
<style>
.card {
    background:#fff;
    padding:16px;
    border-radius:8px;
    box-shadow:0 1px 3px rgba(0,0,0,.1);
    margin-bottom:16px;
}
.card-title {
    font-weight:600;
    margin-bottom:10px;
}
.table {
    width:100%;
    border-collapse:collapse;
}
.table th, .table td {
    border:1px solid #e5e7eb;
    padding:8px;
}
.table th {
    background:#f3f4f6;
    text-align:left;
}
.badge {
    padding:3px 8px;
    border-radius:6px;
    font-size:12px;
    color:#fff;
}
.badge-warn { background:#f59e0b; }
.badge-blue { background:#2563eb; }
.badge-green{ background:#16a34a; }
.badge-red  { background:#dc2626; }
</style>
