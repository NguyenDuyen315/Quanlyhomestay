<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config.php";

$mahomestay = $_SESSION['user']['mahomestay'];

$tungay = $_GET['tungay'] ?? '';
$denngay = $_GET['denngay'] ?? '';

// =====================
// THỐNG KÊ TỔNG
// =====================
$sql_stat = "
SELECT 
    COUNT(DISTINCT dp.madatphong) AS sodon,
    SUM(tt.sotien) AS doanhthu
FROM datphong dp
JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
JOIN phong p ON ct.maphong = p.maphong
JOIN thanhtoan tt ON dp.madatphong = tt.madatphong AND tt.trangthai='dathanhtoan'
WHERE p.mahomestay = ?
";

$params = [$mahomestay];
$types = "s";

if ($tungay && $denngay) {
    $sql_stat .= " AND tt.ngaythanhtoan BETWEEN ? AND ?";
    $params[] = $tungay . " 00:00:00";
    $params[] = $denngay . " 23:59:59";
    $types .= "ss";
}

$stmt = $conn->prepare($sql_stat);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$stat = $stmt->get_result()->fetch_assoc();

// =====================
// DANH SÁCH CHI TIẾT
// =====================
$sql_list = "
SELECT 
    dp.madatphong,
    COALESCE(nd.hoten, dp.tenkhach) AS tenkhach,
    dp.ngaynhan,
    dp.ngaytra,
    dp.tongtien,
    tt.sotien AS thanhtoan,
    pt.tenphuongthuc,
    dp.trangthai AS trangthai_datphong,
    h.tenhomestay,
    tt.ngaythanhtoan
FROM datphong dp
JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
JOIN phong p ON ct.maphong = p.maphong
JOIN homestay h ON p.mahomestay = h.mahomestay
JOIN thanhtoan tt ON dp.madatphong = tt.madatphong AND tt.trangthai='dathanhtoan'
LEFT JOIN nguoidung nd ON dp.manguoidung = nd.manguoidung
LEFT JOIN phuongthucthanhtoan pt ON tt.maphuongthuc = pt.maphuongthuc
WHERE p.mahomestay = ?
";

$params_list = [$mahomestay];
$types_list = "s";

if ($tungay && $denngay) {
    $sql_list .= " AND tt.ngaythanhtoan BETWEEN ? AND ?";
    $params_list[] = $tungay . " 00:00:00";
    $params_list[] = $denngay . " 23:59:59";
    $types_list .= "ss";
}

$sql_list .= " ORDER BY tt.ngaythanhtoan DESC";

$stmt2 = $conn->prepare($sql_list);
$stmt2->bind_param($types_list, ...$params_list);
$stmt2->execute();
$list = $stmt2->get_result();
?>

<h2 class="text-xl font-bold mb-4">📊 Doanh thu chi tiết homestay</h2>

<form method="get" action="dashboard.php" class="mb-4">
    <input type="hidden" name="page" value="doanhthu">

    Từ ngày:
    <input type="date" name="tungay" value="<?= htmlspecialchars($tungay) ?>">

    Đến ngày:
    <input type="date" name="denngay" value="<?= htmlspecialchars($denngay) ?>">

    <button type="submit">Lọc</button>
</form>

<div style="font-size:18px; margin-bottom:15px">
    <p>🧾 Số đơn đã thanh toán: <b><?= $stat['sodon'] ?? 0 ?></b></p>
    <p>💰 Tổng doanh thu: <b style="color:green"><?= number_format($stat['doanhthu'] ?? 0) ?> đ</b></p>
</div>

<table border="1" width="100%" cellpadding="6" cellspacing="0">
    <thead style="background:#eee">
        <tr>
            <th>Mã đặt phòng</th>
            <th>Khách</th>
            <th>Homestay</th>
            <th>Ngày nhận</th>
            <th>Ngày trả</th>
            <th>Tổng tiền</th>
            <th>Thanh toán</th>
            <th>Phương thức</th>
            <th>Ngày thanh toán</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($list->num_rows > 0): ?>
            <?php while ($row = $list->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['madatphong']) ?></td>
                    <td><?= htmlspecialchars($row['tenkhach']) ?></td>
                    <td><?= htmlspecialchars($row['tenhomestay']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['ngaynhan'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['ngaytra'])) ?></td>
                    <td><?= number_format($row['tongtien'],0,',','.') ?> đ</td>
                    <td><?= number_format($row['thanhtoan'],0,',','.') ?> đ</td>
                    <td><?= htmlspecialchars($row['tenphuongthuc'] ?? '-') ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['ngaythanhtoan'])) ?></td>
                    <td><?= htmlspecialchars($row['trangthai_datphong']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="10" style="text-align:center;color:gray">Chưa có thanh toán nào</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
