<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php"; // đường dẫn tới file config.php

// Lấy dữ liệu lọc ngày nếu có
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$mahomestay = $_GET['mahomestay'] ?? '';

// SQL lấy doanh thu chi tiết
$sql = "
SELECT 
    dp.madatphong,
    dp.tenkhach,
    dp.ngaynhan,
    dp.ngaytra,
    dp.tongtien,
    IFNULL(SUM(tt.sotien),0) AS thanhtoan,
    GROUP_CONCAT(DISTINCT pt.tenphuongthuc SEPARATOR ', ') AS phuongthuctt,
    dp.trangthai AS trangthai_datphong,
    h.tenhomestay
FROM datphong dp
LEFT JOIN ctdatphong ctdp ON dp.madatphong = ctdp.madatphong
LEFT JOIN phong p ON ctdp.maphong = p.maphong
LEFT JOIN homestay h ON p.mahomestay = h.mahomestay
JOIN thanhtoan tt ON dp.madatphong = tt.madatphong AND tt.trangthai = 'dathanhtoan'
LEFT JOIN phuongthucthanhtoan pt ON tt.maphuongthuc = pt.maphuongthuc
WHERE 1
";

if($from && $to){
    $sql .= " AND dp.ngaynhan BETWEEN '$from' AND '$to'";
}

if($mahomestay){
    $sql .= " AND h.mahomestay = '$mahomestay'";
}

$sql .= " GROUP BY dp.madatphong
          ORDER BY dp.ngaynhan DESC
";

$result = $conn->query($sql);

$doanhthu = [];
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $doanhthu[] = $row;
    }
}
?>

<h1 class="text-3xl font-bold mb-6">
    <?= ($mahomestay && !empty($doanhthu)) ? htmlspecialchars($doanhthu[0]['tenhomestay']) : "Tất cả homestay" ?>
</h1>

<!-- Form lọc ngày -->
<form method="GET" class="mb-4 flex gap-2 items-center">
    <input type="hidden" name="page" value="quanlydoanhthu">
    <input type="hidden" name="act" value="thongke">
    <input type="hidden" name="mahomestay" value="<?= htmlspecialchars($mahomestay) ?>">

    <label>From: <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="border p-1"></label>
    <label>To: <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="border p-1"></label>
    <button type="submit" class="px-4 py-1 bg-blue-500 text-white rounded">Lọc</button>
</form>

<table class="table-auto border-collapse border border-gray-300 w-full">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-2 py-1">Mã đặt phòng</th>
            <th class="border px-2 py-1">Khách</th>
            <th class="border px-2 py-1">Homestay</th>
            <th class="border px-2 py-1">Ngày nhận</th>
            <th class="border px-2 py-1">Ngày trả</th>
            <th class="border px-2 py-1">Tổng tiền</th>
            <th class="border px-2 py-1">Thanh toán</th>
            <th class="border px-2 py-1">Phương thức TT</th>
            <th class="border px-2 py-1">Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($doanhthu)): ?>
            <?php foreach($doanhthu as $dt): ?>
                <tr>
                    <td class="border px-2 py-1"><?= htmlspecialchars($dt['madatphong']) ?></td>
                    <td class="border px-2 py-1"><?= htmlspecialchars($dt['tenkhach']) ?></td>
                    <td class="border px-2 py-1"><?= htmlspecialchars($dt['tenhomestay'] ?? '-') ?></td>
                    <td class="border px-2 py-1"><?= date('d/m/Y', strtotime($dt['ngaynhan'])) ?></td>
                    <td class="border px-2 py-1"><?= date('d/m/Y', strtotime($dt['ngaytra'])) ?></td>
                    <td class="border px-2 py-1 text-right"><?= number_format($dt['tongtien'],0,',','.') ?> đ</td>
                    <td class="border px-2 py-1 text-right"><?= number_format($dt['thanhtoan'],0,',','.') ?> đ</td>
                    <td class="border px-2 py-1"><?= htmlspecialchars($dt['phuongthuctt'] ?? '-') ?></td>
                    <td class="border px-2 py-1"><?= htmlspecialchars($dt['trangthai_datphong']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="border px-2 py-1 text-center text-gray-500">Chưa có thanh toán nào</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
