<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

/* ===== KIỂM TRA ĐĂNG NHẬP ===== */
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

$user = $_SESSION['user'];
$role = $user['capdo'];
$manguoidung = $user['manguoidung'];

/* ===== LẤY MÃ HOMESTAY ===== */
$mahomestay = $_GET['mahomestay'] ?? "";
if ($mahomestay == "") die("Thiếu mã homestay");

/* ===== KIỂM TRA QUYỀN ===== */
if ($role !== "super") {
    $check = $conn->prepare(
        "SELECT 1 FROM homestay WHERE mahomestay=? AND machu=?"
    );
    $check->bind_param("ss", $mahomestay, $manguoidung);
    $check->execute();
    if ($check->get_result()->num_rows == 0) {
        die("Bạn không có quyền xem homestay này!");
    }
}

/* ===== LẤY DANH SÁCH ĐẶT PHÒNG ===== */
$sql = "
    SELECT 
        dp.madatphong,
        COALESCE(nd.hoten, dp.tenkhach) AS tenkhach,
        dp.ngaynhan,
        dp.ngaytra,
        dp.tongtien,
        dp.trangthai,
        dp.ngaytao,
        COUNT(ct.maphong) AS sophong
    FROM datphong dp
    JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
    JOIN phong p ON ct.maphong = p.maphong
    LEFT JOIN nguoidung nd ON dp.manguoidung = nd.manguoidung
    WHERE p.mahomestay = ?
    GROUP BY dp.madatphong
    ORDER BY dp.ngaytao DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$ds = $stmt->get_result();
?>

<style>
.tag {
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 12px;
    color: #fff;
    font-weight: bold;
}
.tag.cho { background:#f59e0b; }         /* Chờ thanh toán */
.tag.dathanhtoan { background:#16a34a; } /* Đã thanh toán */
.tag.dang_o { background:#2563eb; }      /* Đang ở */
.tag.hoanthanh { background:#10b981; }   /* Hoàn thành */
.tag.huy { background:#dc2626; } 
.tag.gray { background:#4a3524;} 
.tag.gra { background:#16a34a;}      /* Đã hủy */
</style>

<a href="dashboard.php?page=coso&act=chitiet_homestay&ma=<?= $mahomestay ?>"
   class="inline-block mb-4 px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">
   ⬅ Quay lại Homestay
</a>

<h2 class="text-2xl font-bold mb-4">
    Danh sách đặt phòng – Homestay <?= htmlspecialchars($mahomestay) ?>
</h2>

<table class="w-full border-collapse shadow">
    <thead>
        <tr class="bg-gray-200 text-sm">
            <th class="p-2 border">Mã đặt</th>
            <th class="p-2 border">Tên khách</th>
            <th class="p-2 border">Số phòng</th>
            <th class="p-2 border">Ngày nhận</th>
            <th class="p-2 border">Ngày trả</th>
            <th class="p-2 border">Tổng tiền</th>
            <th class="p-2 border">Thanh toán</th>
            <th class="p-2 border">Trạng thái đơn</th>
            <th class="p-2 border">Hành động</th>
        </tr>
    </thead>
    <tbody>

<?php while ($row = $ds->fetch_assoc()): ?>

<?php
$tt = strtolower(trim($row['trangthai'] ?? ''));

// XỬ LÝ THUỘC CỘT THANH TOÁN
switch ($tt) {
    case 'cho_thanhtoan': $payment = "<span class='tag cho'>Chờ thanh toán</span>"; break;
    case 'dadat': $payment = "<span class='tag dathanhtoan'>Đã thanh toán</span>"; break;
    default: $payment = "<span class='tag gra'>Đã thanh toán</span>";
}

// XỬ LÝ THUỘC CỘT TRẠNG THÁI ĐƠN
switch ($tt) {
    case 'dang_o': $status = "<span class='tag dang_o'>Đang ở</span>"; break;
    case 'hoanthanh': $status = "<span class='tag hoanthanh'>Hoàn thành</span>"; break;
    case 'huy': $status = "<span class='tag huy'>Đã hủy</span>"; break;
    default: $status = "<span class='tag gray'>Chờ nhận phòng</span>";
}
?>

        <tr class="hover:bg-gray-100">
            <td class="p-2 border"><?= $row['madatphong'] ?></td>
            <td class="p-2 border"><?= htmlspecialchars($row['tenkhach'] ?? 'Không có tên') ?></td>
            <td class="p-2 border text-center"><?= $row['sophong'] ?></td>
            <td class="p-2 border"><?= $row['ngaynhan'] ?></td>
            <td class="p-2 border"><?= $row['ngaytra'] ?></td>
            <td class="p-2 border font-semibold text-green-700"><?= number_format($row['tongtien'], 0, ',', '.') ?> đ</td>
            <td class="p-2 border text-center"><?= $payment ?></td>
            <td class="p-2 border text-center"><?= $status ?></td>
            <td class="p-2 border text-center">
                <a href="dashboard.php?page=quanlydatphong&act=chitiet_datphong&madatphong=<?= $row['madatphong'] ?>&mahomestay=<?= $mahomestay ?>"
                   class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                    🔍 Xem
                </a>
            </td>
        </tr>

<?php endwhile; ?>

    </tbody>
</table>
