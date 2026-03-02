<?php
include "../config.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// Kiểm tra quyền
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
$user = $_SESSION['user'];
$role = $user['capdo'];
if ($role !== 'super' && $role !== 'quanly') die("❌ Bạn không có quyền truy cập.");

// Lấy mã homestay
$mahomestay = $_GET['mahomestay'] ?? '';
if (!$mahomestay) die("Không có homestay.");

// Lấy thông tin homestay
$stmt = $conn->prepare("SELECT tenhomestay FROM homestay WHERE mahomestay=?");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$homestay = $stmt->get_result()->fetch_assoc();

// Lấy danh sách phòng
$stmt = $conn->prepare("
    SELECT p.*, l.tenloai
    FROM phong p
    LEFT JOIN loaiphong l ON p.maloai=l.maloai
    WHERE p.mahomestay=?
    ORDER BY p.tenphong
");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$phongList = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Lấy tiện nghi theo phòng
$tienNghiData = [];
$q = "
    SELECT tp.maphong, t.tentiennghi, t.icon
    FROM tiennghiphong tp
    JOIN tiennghi t ON tp.ma_tiennghi=t.matiennghi
    JOIN phong p ON tp.maphong=p.maphong
    WHERE p.mahomestay=?
";
$stmt2 = $conn->prepare($q);
$stmt2->bind_param("s", $mahomestay);
$stmt2->execute();
$rs = $stmt2->get_result();
while($r = $rs->fetch_assoc()){
    $tienNghiData[$r['maphong']][] = $r;
}

// Lấy trạng thái phòng dựa vào đặt phòng
$statusData = [];
$q = "
    SELECT p.maphong, dp.trangthai
    FROM phong p
    LEFT JOIN ctdatphong ct ON p.maphong = ct.maphong
    LEFT JOIN datphong dp ON ct.madatphong = dp.madatphong
    WHERE p.mahomestay = ?
    ORDER BY dp.ngaynhan DESC
";
$stmt3 = $conn->prepare($q);
$stmt3->bind_param("s", $mahomestay);
$stmt3->execute();
$rs = $stmt3->get_result();
while($r = $rs->fetch_assoc()){
    if (!isset($statusData[$r['maphong']])) {
        $statusData[$r['maphong']] = $r['trangthai'];
    } else {
        $current = $statusData[$r['maphong']];
        if ($r['trangthai'] == 'dang_o' || ($r['trangthai'] == 'dadat' && $current != 'dang_o')) {
            $statusData[$r['maphong']] = $r['trangthai'];
        }
    }
}
?>

<h1 class="text-3xl font-bold mb-6">
    Danh sách phòng - <?= htmlspecialchars($homestay['tenhomestay']) ?>
</h1>

<div class="mb-4 flex justify-between items-center">
    <a href="dashboard.php?page=quanlyphong&act=them&mahomestay=<?= $mahomestay ?>"
       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
        ➕ Thêm phòng
    </a>
</div>

<a href="dashboard.php?page=coso&act=chitiet_homestay&ma=<?= $mahomestay ?>" 
   class="inline-block mb-4 px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">
   ⬅ Quay lại Homestay
</a>

<table class="w-full border">
<thead class="bg-gray-200">
<tr>
    <th class="border p-2">Ảnh</th>
    <th class="border p-2">Tên phòng</th>
    <th class="border p-2">Loại</th>
    <th class="border p-2">Giá/đêm</th>
    <th class="border p-2">Sức chứa</th>
    <th class="border p-2">Tiện nghi</th>
    <th class="border p-2">Hành động</th>
</tr>
</thead>
<tbody>
<?php foreach($phongList as $p): ?>
<tr>
<td class="border p-2 text-center">
<?php if($p['hinhanh']): ?>
<img src="/quanlyhomestay/uploads/phong/<?= $p['hinhanh'] ?>"
     class="w-24 h-16 object-cover rounded mx-auto">
<?php else: ?>
<span class="text-gray-400">Không ảnh</span>
<?php endif; ?>
</td>

<td class="border p-2"><?= htmlspecialchars($p['tenphong']) ?></td>
<td class="border p-2"><?= htmlspecialchars($p['tenloai'] ?? '-') ?></td>
<td class="border p-2"><?= number_format($p['giamoidem']) ?>đ</td>
<td class="border p-2"><?= $p['succhua'] ?></td>

<td class="border p-2">
<?php if(isset($tienNghiData[$p['maphong']])): ?>
<?php foreach($tienNghiData[$p['maphong']] as $tn): ?>
<span class="inline-flex items-center px-2 bg-gray-100 rounded mr-1">
<?php if($tn['icon']): ?>
<img src="/quanlyhomestay/uploads/tiennghi/<?= $tn['icon'] ?>" class="w-4 h-4 mr-1">
<?php endif; ?>
<?= htmlspecialchars($tn['tentiennghi']) ?>
</span>
<?php endforeach; ?>
<?php else: ?>
<span class="text-gray-400">Chưa có</span>
<?php endif; ?>
</td>


<td class="border p-2 space-x-2">
<a class="bg-yellow-500 px-2 py-1 text-white rounded"
   href="dashboard.php?page=quanlyphong&act=sua&maphong=<?= $p['maphong'] ?>&mahomestay=<?= $mahomestay ?>">Sửa</a>
<a class="bg-red-500 px-2 py-1 text-white rounded"
   onclick="return confirm('Xóa phòng?')"
   href="dashboard.php?page=quanlyphong&act=xoa&maphong=<?= $p['maphong'] ?>&mahomestay=<?= $mahomestay ?>">Xóa</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
