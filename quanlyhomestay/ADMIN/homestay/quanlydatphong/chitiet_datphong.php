<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

$user = $_SESSION['user'];
$role = $user['capdo'];
$manguoidung = $user['manguoidung'];

$madatphong = $_GET['madatphong'] ?? "";
if ($madatphong == "") die("Thiếu mã đặt phòng!");
$mahomestay = $_GET['mahomestay'] ?? "";

/* ================================
   LẤY THÔNG TIN ĐẶT PHÒNG + NGƯỜI ĐẶT
================================ */
$sql = "
    SELECT 
        dp.*,
        nd.hoten AS tennguoidat,
        nd.email,
        nd.sodienthoai
    FROM datphong dp
    LEFT JOIN nguoidung nd ON dp.manguoidung = nd.manguoidung
    WHERE dp.madatphong = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $madatphong);
$stmt->execute();
$dp = $stmt->get_result()->fetch_assoc();

if (!$dp) die("Không tìm thấy đơn đặt phòng!");

/* ================================
   LẤY DANH SÁCH PHÒNG ĐÃ ĐẶT
================================ */
$sql2 = "
    SELECT 
        ct.maphong,
        p.tenphong,
        p.maloai,
        ct.giatien,
        ct.songay,
        ct.thanhtien
    FROM ctdatphong ct
    JOIN phong p ON ct.maphong = p.maphong
    WHERE ct.madatphong = ?
";
$ct_stmt = $conn->prepare($sql2);
$ct_stmt->bind_param("s", $madatphong);
$ct_stmt->execute();
$ct = $ct_stmt->get_result();

/* ================================
   HÀM HIỂN THỊ TRẠNG THÁI
================================ */
function getPaymentTag($trangthai) {
    switch($trangthai){
        case "cho_thanhtoan": return "<span class='tag cho'>Chờ thanh toán</span>";
        case "dadat": return "<span class='tag dathanhtoan'>Đã thanh toán</span>";
        default: return "<span class='tag gra'>Đã thanh toán</span>";
    }
}

function getStatusTag($trangthai) {
    switch($trangthai){
        case "dang_o": return "<span class='tag dang_o'>Đang ở</span>";
        case "hoanthanh": return "<span class='tag hoanthanh'>Hoàn thành</span>";
        case "huy": return "<span class='tag huy'>Đã hủy</span>";
        case "dadat":
        case "cho_thanhtoan":
            return "<span class='tag cho'>Chờ nhận phòng</span>";
        default:
            return "<span class='tag gray'>Không rõ</span>";
    }
}

$paymentTag = getPaymentTag($dp["trangthai"] ?? '');
$statusTag  = getStatusTag($dp["trangthai"] ?? '');
?>

<style>
.box { padding:16px; border-radius:8px; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,0.1); margin-bottom:16px;}
.tag { padding:4px 8px; border-radius:5px; font-size:12px; font-weight:bold; color:white;}
.tag.cho { background:#f59e0b; }
.tag.dathanhtoan { background:#16a34a; }
.tag.dang_o { background:#2563eb; }
.tag.hoanthanh { background:#10b981; }
.tag.huy { background:#dc2626; }
.tag.gray { background:#6b7280; }
.tag.gra { background:#16a34a; }
table { width:100%; border-collapse:collapse; }
th, td { padding:8px; border:1px solid #ddd; text-align:left; }
tr:hover { background:#f9f9f9; }
</style>

<a href="dashboard.php?page=quanlydatphong&act=danhsachdatphong&mahomestay=<?= $mahomestay ?>"
   class="inline-block mb-4 px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">
   ⬅ Quay lại
</a>

<h2 class="text-2xl font-bold mb-4">Chi tiết đặt phòng: <?= htmlspecialchars($madatphong) ?></h2>

<!-- ================= THÔNG TIN KHÁCH ================= -->
<div class="box">
    <h3 class="font-semibold mb-2">Thông tin khách</h3>

    <p><b>Người đặt phòng:</b>
        <?= htmlspecialchars($dp['tennguoidat'] ?? 'Khách vãng lai') ?>
    </p>
    <p><b>Email:</b> <?= htmlspecialchars($dp['email'] ?? '—') ?></p>
    <p><b>Số điện thoại:</b> <?= htmlspecialchars($dp['sodienthoai'] ?? '—') ?></p>

    <hr style="margin:10px 0">

    <p><b>Tên khách lưu trú:</b> <?= htmlspecialchars($dp['tenkhach'] ?: "Không có") ?></p>
    <p><b>Ghi chú:</b> <?= nl2br(htmlspecialchars($dp['ghichu'] ?: "Không có")) ?></p>
    <p><b>Thanh toán:</b> <?= $paymentTag ?></p>
    <p><b>Trạng thái đơn:</b> <?= $statusTag ?></p>
    <p><b>Ngày tạo đơn:</b> <?= date('d/m/Y H:i', strtotime($dp['ngaytao'])) ?></p>
</div>

<div class="box">
    <h3 class="font-semibold mb-2">Thời gian lưu trú</h3>
    <p><b>Ngày nhận phòng:</b> <?= date('d/m/Y', strtotime($dp['ngaynhan'])) ?></p>
    <p><b>Ngày trả phòng:</b> <?= date('d/m/Y', strtotime($dp['ngaytra'])) ?></p>
</div>

<div class="box">
    <h3 class="font-semibold mb-2">Phòng đã đặt</h3>
    <table>
        <thead>
            <tr>
                <th>Phòng</th>
                <th>Loại</th>
                <th>Giá/đêm</th>
                <th>Số ngày</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $ct->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['tenphong']) ?></td>
                <td><?= htmlspecialchars($row['maloai']) ?></td>
                <td><?= number_format($row['giatien']) ?> đ</td>
                <td><?= $row['songay'] ?></td>
                <td><?= number_format($row['thanhtien']) ?> đ</td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="box">
    <h3 class="font-semibold mb-2">Tổng cộng</h3>
    <p><b>Tổng tiền:</b>
        <span class="text-green-700 font-bold">
            <?= number_format($dp['tongtien'] ?: 0) ?> đ
        </span>
    </p>
</div>
