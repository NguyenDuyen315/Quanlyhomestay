<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
$user = $_SESSION['user'];
if ($user['mavaitro'] !== 'SYS') die("Bạn không có quyền truy cập!");

// Lọc ngày
$from = $_GET['from'] ?? "";
$to   = $_GET['to'] ?? "";

// Chỉ lấy những đơn đã thanh toán
$where = " WHERE tt.trangthai = 'dathanhtoan' ";
$params = [];
$types = "";

if ($from !== "") {
    $where .= " AND dp.ngaynhan >= ? ";
    $params[] = $from;
    $types .= "s";
}
if ($to !== "") {
    $where .= " AND dp.ngaytra <= ? ";
    $params[] = $to;
    $types .= "s";
}

/* =====================
   THỐNG KÊ TỔNG CHUỖI
===================== */
$sql_stat = "
    SELECT
        COUNT(DISTINCT dp.madatphong) AS tong_don,
        COUNT(DISTINCT h.mahomestay) AS tong_homestay,
        SUM(dp.tongtien) AS tong_doanhthu
    FROM datphong dp
    JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
    JOIN phong p ON ct.maphong = p.maphong
    JOIN homestay h ON p.mahomestay = h.mahomestay
    JOIN thanhtoan tt ON dp.madatphong = tt.madatphong
    $where
";

$stmt = $conn->prepare($sql_stat);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$stat = $stmt->get_result()->fetch_assoc();

/* =====================
   DOANH THU THEO HOMESTAY
===================== */
$sql_list = "
    SELECT
        h.mahomestay,
        h.tenhomestay,
        COUNT(DISTINCT dp.madatphong) AS tong_don,
        SUM(dp.tongtien) AS doanhthu
    FROM datphong dp
    JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
    JOIN phong p ON ct.maphong = p.maphong
    JOIN homestay h ON p.mahomestay = h.mahomestay
    JOIN thanhtoan tt ON dp.madatphong = tt.madatphong
    $where
    GROUP BY h.mahomestay
    ORDER BY doanhthu DESC
";

$stmt2 = $conn->prepare($sql_list);
if (!empty($params)) $stmt2->bind_param($types, ...$params);
$stmt2->execute();
$list = $stmt2->get_result();
?>

<h2 class="text-2xl font-bold mb-4">📊 Doanh thu toàn chuỗi Homestay</h2>

<form method="GET" class="mb-4">
    <input type="hidden" name="page" value="doanhthu">

    Từ ngày:
    <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">
    Đến ngày:
    <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">

    <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">
        Lọc
    </button>
</form>

<div style="display:flex; gap:16px; margin-bottom:20px;">
    <div class="box"><b>Tổng đơn:</b> <?= $stat['tong_don'] ?: 0 ?></div>
    <div class="box"><b>Số homestay:</b> <?= $stat['tong_homestay'] ?: 0 ?></div>
    <div class="box">
        <b>Tổng doanh thu:</b>
        <span style="color:green;font-weight:bold;">
            <?= number_format($stat['tong_doanhthu'] ?: 0) ?> đ
        </span>
    </div>
</div>

<table border="1" width="100%" cellpadding="6" cellspacing="0">
    <tr style="background:#eee">
        <th>Homestay</th>
        <th>Số đơn</th>
        <th>Doanh thu</th>
        <th>Xem chi tiết</th>
    </tr>

    <?php while ($row = $list->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['tenhomestay']) ?></td>
        <td><?= $row['tong_don'] ?></td>
        <td><b><?= number_format($row['doanhthu']) ?> đ</b></td>
        <td>
            <a href="dashboard.php?page=quanlydoanhthu&mahomestay=<?= $row['mahomestay'] ?>"
               style="color:blue;font-weight:bold">
                Chi tiết
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
