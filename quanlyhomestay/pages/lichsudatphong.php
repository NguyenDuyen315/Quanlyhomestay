<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

/* ===== KIỂM TRA ĐĂNG NHẬP ===== */
if (!isset($_SESSION['user'])) {
    echo "<p style='text-align:center;color:red'>⚠️ Vui lòng đăng nhập để xem lịch sử đặt phòng</p>";
    return;
}

$user = $_SESSION['user'];
$manguoidung = $user['manguoidung'];

/* ===== LẤY LỊCH SỬ ĐẶT PHÒNG ===== */
$sql = "
    SELECT dp.*, GROUP_CONCAT(p.tenphong SEPARATOR ', ') AS dsphong
    FROM datphong dp
    JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
    JOIN phong p ON ct.maphong = p.maphong
    WHERE dp.manguoidung = ?
    GROUP BY dp.madatphong
    ORDER BY dp.ngaytao DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $manguoidung);
$stmt->execute();
$res = $stmt->get_result();
?>

<style>
:root {
    --primary: #64C9B8;
    --primary-dark: #48b8a5;
    --accent: #FFD7E0;
    --dark: #2d4a4e;
    --light: #f8fffe;
    --gray: #e5e7eb;
}

.page-container {
    padding: 140px 20px 50px;
}

.page-container h2 {
    text-align: center;
    margin-bottom: 30px;
    color: var(--dark);
}

.history-table {
    width: 95%;
    margin: 0 auto 40px;
    border-collapse: collapse;
    font-size: 0.95rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(100,201,184,0.1);
}

.history-table th, .history-table td {
    padding: 12px 15px;
    border: 1px solid var(--gray);
    text-align: center;
}

.history-table th {
    background: var(--primary);
    color: white;
    font-weight: 600;
}

.history-table tr:nth-child(even) {
    background: #f9f9f9;
}

.history-table tr:hover {
    background: #e0f7f5;
    transition: 0.3s;
}

.status.orange { color: orange; font-weight: bold; }
.status.blue { color: blue; font-weight: bold; }
.status.green { color: green; font-weight: bold; }
.status.red { color: red; font-weight: bold; }
.status.gray { color: gray; font-weight: bold; }

.action-link {
    margin: 0 5px;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    color: white;
}

.view-link { background: var(--primary); }
.view-link:hover { background: var(--primary-dark); }
.cancel-link { background: red; }
.cancel-link:hover { background: darkred; }

@media (max-width: 768px) {
    .history-table { font-size: 0.85rem; }
    .page-container { padding: 100px 10px 50px; }
}
</style>

<div class="page-container">
<h2>📜 Lịch sử đặt phòng</h2>

<table class="history-table">
<tr>
    <th>Mã đơn</th>
    <th>Phòng</th>
    <th>Ngày đặt</th>
    <th>Ngày nhận</th>
    <th>Ngày trả</th>
    <th>Tổng tiền</th>
    <th>Thanh toán</th>
    <th>Tình trạng đơn</th>
    <th>Hành động</th>
</tr>

<?php if ($res && $res->num_rows > 0): ?>
    <?php while ($row = $res->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['madatphong']) ?></td>
        <td><?= htmlspecialchars($row['dsphong']) ?></td>
        <td><?= isset($row['ngaytao']) ? date('d/m/Y H:i', strtotime($row['ngaytao'])) : '-' ?></td>
        <td><?= isset($row['ngaynhan']) ? date('d/m/Y', strtotime($row['ngaynhan'])) : '-' ?></td>
        <td><?= isset($row['ngaytra']) ? date('d/m/Y', strtotime($row['ngaytra'])) : '-' ?></td>
        <td><?= isset($row['tongtien']) ? number_format($row['tongtien']) . " đ" : '-' ?></td>

        <?php
        $status = $row['trangthai'] ?? '';

        // Cột thanh toán
        if ($status === 'dadat') $thanhtoan = "<span class='status orange'>✅ Đã thanh toán</span>";
        elseif ($status === 'cho_thanhtoan') $thanhtoan = "<span class='status gray'>💰 Chưa thanh toán</span>";
        else $thanhtoan = "-";

        // Cột tình trạng đơn
        if ($status === 'dang_o') $tinhtrang = "<span class='status blue'>🏠 Đang ở</span>";
        elseif ($status === 'hoanthanh') $tinhtrang = "<span class='status green'>🎉 Hoàn thành</span>";
        elseif ($status === 'huy') $tinhtrang = "<span class='status red'>❌ Đã hủy</span>";
        elseif ($status === 'dadat' || $status === 'cho_thanhtoan') $tinhtrang = "<span class='status orange'>⏳ Đã đặt</span>";
        else $tinhtrang = "<span class='status gray'>Chưa xác định</span>";
        ?>

        <td><?= $thanhtoan ?></td>
        <td><?= $tinhtrang ?></td>

        <td>
            <a href="home.php?page=ct_datphong&id=<?= urlencode($row['madatphong']) ?>" class="action-link view-link">🔍 Xem</a>
            <?php if ($status === 'cho_thanhtoan'): ?>
            <a href="home.php?page=huydatphong&madatphong=<?= urlencode($row['madatphong']) ?>" 
               onclick="return confirm('Bạn có chắc chắn muốn hủy đơn này?');" 
               class="action-link cancel-link">❌ Hủy</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="9" style="text-align:center;color:#777">Bạn chưa có đơn đặt phòng nào</td>
    </tr>
<?php endif; ?>
</table>
</div>
