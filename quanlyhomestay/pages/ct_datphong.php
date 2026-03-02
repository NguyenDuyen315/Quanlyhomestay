<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

/* ===== KIỂM TRA ĐĂNG NHẬP ===== */
if (!isset($_SESSION['user'])) {
    die("⚠️ Vui lòng đăng nhập để xem chi tiết đơn đặt phòng");
}

$manguoidung = $_SESSION['user']['manguoidung'];
$madatphong = $_GET['id'] ?? '';

if (!$madatphong) {
    die("⚠️ ID đơn không hợp lệ!");
}

/* ===== LẤY THÔNG TIN ĐƠN ===== */
$stmt = $conn->prepare("
    SELECT dp.*, u.hoten, u.email, u.sodienthoai
    FROM datphong dp
    LEFT JOIN nguoidung u ON dp.manguoidung = u.manguoidung
    WHERE dp.madatphong = ?
");
$stmt->bind_param("s", $madatphong);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("⚠️ Không tìm thấy đơn đặt phòng!");
}

$dp = $res->fetch_assoc();

/* ===== KIỂM TRA QUYỀN ===== */
if ($dp['manguoidung'] !== $manguoidung) {
    die("⚠️ Bạn không có quyền xem đơn này!");
}

/* ===== LẤY CHI TIẾT PHÒNG ===== */
$stmt2 = $conn->prepare("
    SELECT ct.*, p.tenphong, h.tenhomestay, h.diachi
    FROM ctdatphong ct
    JOIN phong p ON ct.maphong = p.maphong
    JOIN homestay h ON p.mahomestay = h.mahomestay
    WHERE ct.madatphong = ?
");
$stmt2->bind_param("s", $madatphong);
$stmt2->execute();
$res2 = $stmt2->get_result();
?>

<style>
.page-container { padding: 140px 20px 50px; }
.page-title { text-align: center; margin-bottom: 30px; color: #2d4a4e; }

.info-table, .room-table { width: 90%; margin: 0 auto 30px; border-collapse: collapse;
    border-radius: 12px; overflow: hidden; box-shadow: 0 8px 20px rgba(100,201,184,0.1); }
.info-table th, .info-table td, .room-table th, .room-table td { padding: 12px 15px; border: 1px solid #e5e7eb; }
.info-table th { background: #64C9B8; color: white; width: 200px; text-align: left; }
.room-table th { background: #48b8a5; color: white; }
.room-table tr:nth-child(even) { background: #f9f9f9; }

.status.orange { color: orange; font-weight: bold; }
.status.blue { color: blue; font-weight: bold; }
.status.green { color: green; font-weight: bold; }
.status.red { color: red; font-weight: bold; }
.status.gray { color: gray; font-weight: bold; }

.no-room { text-align: center; color: #777; }

.action-buttons { text-align: center; margin-top: 25px; display: flex; justify-content: center; gap: 15px; }
.btn { padding: 10px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; }
.gray-btn { background: #ccc; color: #333; }
.gray-btn:hover { background: #e5e7eb; }
.red-btn { background: red; color: white; }
.red-btn:hover { background: darkred; }
</style>

<div class="page-container">
    <h2 class="page-title">📄 Chi tiết đặt phòng: <?= htmlspecialchars($madatphong) ?></h2>

    <h3>👤 Thông tin khách hàng</h3>
    <table class="info-table">
        <tr><th>Tên khách</th><td><?= htmlspecialchars($dp['hoten']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($dp['email']) ?></td></tr>
        <tr><th>Số điện thoại</th><td><?= htmlspecialchars($dp['sodienthoai']) ?></td></tr>
        <tr><th>Ngày nhận</th><td><?= date('d/m/Y', strtotime($dp['ngaynhan'])) ?></td></tr>
        <tr><th>Ngày trả</th><td><?= date('d/m/Y', strtotime($dp['ngaytra'])) ?></td></tr>
        <tr><th>Ghi chú</th><td><?= htmlspecialchars($dp['ghichu']) ?></td></tr>
        <tr><th>Trạng thái đơn</th>
            <td>
                <?php
                switch ($dp['trangthai']) {
                    case 'dadat': echo "<span class='status orange'>✅ Đã thanh toán</span>"; break;
                    case 'cho_thanhtoan': echo "<span class='status red'>💰 Chưa thanh toán</span>"; break;
                    case 'dang_o': echo "<span class='status blue'>🏠 Đang ở</span>"; break;
                    case 'hoanthanh': echo "<span class='status green'>✅ Hoàn thành</span>"; break;
                    case 'huy': echo "<span class='status gray'>❌ Đã hủy</span>"; break;
                    default: echo "<span class='status gray'>Chưa xác định</span>";
                }
                ?>
            </td>
        </tr>
        <tr><th>Tổng tiền</th><td><?= number_format($dp['tongtien']) ?> đ</td></tr>
    </table>

    <h3>🏨 Chi tiết phòng đã đặt</h3>
    <table class="room-table">
        <tr>
            <th>Homestay</th>
            <th>Phòng</th>
            <th>Giá/đêm</th>
            <th>Số ngày</th>
            <th>Thành tiền</th>
        </tr>
        <?php if ($res2 && $res2->num_rows > 0): ?>
            <?php while ($ct = $res2->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($ct['tenhomestay']) ?></td>
                    <td><?= htmlspecialchars($ct['tenphong']) ?></td>
                    <td><?= number_format($ct['giatien']) ?> đ</td>
                    <td><?= intval($ct['songay']) ?></td>
                    <td><?= number_format($ct['thanhtien']) ?> đ</td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="no-room">Chưa có phòng nào</td></tr>
        <?php endif; ?>
    </table>

    <div class="action-buttons">
        <a href="home.php?page=lichsudatphong" class="btn gray-btn">⬅️ Quay lại</a>
        <?php if (in_array($dp['trangthai'], ['dadat','cho_thanhtoan'])): ?>
            <a href="home.php?page=huydatphong&madatphong=<?= urlencode($madatphong) ?>" 
               onclick="return confirm('Bạn có chắc chắn muốn hủy đơn này?');" 
               class="btn red-btn">❌ Hủy đơn</a>
        <?php endif; ?>
    </div>
</div>
