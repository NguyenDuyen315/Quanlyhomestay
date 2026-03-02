<?php
include "../config.php";
if (!isset($_SESSION)) session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

$user = $_SESSION['user'];
$role = $user['capdo'];
if ($role !== 'super' && $role !== 'quanly') die("❌ Bạn không có quyền truy cập.");

// Lấy mã homestay
$mahomestay = $_GET['ma'] ?? '';
if (!$mahomestay) die("Không có homestay được chọn.");

// Thông tin homestay
$stmt = $conn->prepare("
    SELECT h.*, u.hoten AS tenchu
    FROM homestay h
    LEFT JOIN nguoidung u ON h.machu = u.manguoidung
    WHERE h.mahomestay = ?
");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$homestay = $stmt->get_result()->fetch_assoc();
if (!$homestay) die("Homestay không tồn tại.");
?>

<h1 class="text-3xl font-bold mb-6"><?= htmlspecialchars($homestay['tenhomestay']) ?></h1>
<!-- Nút quay lại -->
<div class="mb-6">
    <a href="dashboard.php?page=coso&act=danhsach.php"
       class="inline-block px-6 py-3 text-xl bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition font-bold">
       ← Quay lại danh sách homestay
    </a>
</div>
<!-- Thông tin cơ bản -->
<div class="border rounded-xl shadow p-4 mb-4">
    <h2 class="font-bold text-xl mb-2">Thông tin cơ bản</h2>
    <p>Mô tả: <?= htmlspecialchars($homestay['mota'] ?? '') ?></p>
    <p>Địa chỉ: <?= htmlspecialchars($homestay['diachi'] ?? '') ?>, <?= htmlspecialchars($homestay['thanhpho'] ?? '') ?></p>
    <p>Chủ cơ sở: <?= htmlspecialchars($homestay['tenchu'] ?? '') ?></p>
    <p>Trạng thái: <?= htmlspecialchars($homestay['trangthai']) ?></p>
    <?php if (!empty($homestay['hinhanh'])): ?>
        <img src="../uploads/homestay/<?= htmlspecialchars($homestay['hinhanh']) ?>" class="w-64 mt-2 rounded">
    <?php endif; ?>
</div>

<!-- Nút dẫn đến các trang quản lý -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <a href="dashboard.php?page=quanlyphong&act=danhsachphong&mahomestay=<?= $homestay['mahomestay'] ?>"
       class="w-full py-6 text-2xl bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition text-center font-bold">
       Danh sách phòng
    </a>

    <a href="dashboard.php?page=quanlytiennghi&act=danhsachtiennghi&mahomestay=<?= $homestay['mahomestay'] ?>"
       class="w-full py-6 text-2xl bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-center font-bold">
       Tiện nghi
    </a>

    <!-- <a href="dashboard.php?page=quanlydanhgia&act=danhsachdanhgia&mahomestay=<?= $homestay['mahomestay'] ?>"
       class="w-full py-6 text-2xl bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-center font-bold">
       Đánh giá
    </a> -->

    <a href="dashboard.php?page=quanlydatphong&act=danhsachdatphong&mahomestay=<?= $homestay['mahomestay'] ?>"
       class="w-full py-6 text-2xl bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition text-center font-bold">
       Đặt phòng
    </a>

    <a href="dashboard.php?page=quanlydoanhthu&act=thongke&mahomestay=<?= $homestay['mahomestay'] ?>"
       class="w-full py-6 text-2xl bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition text-center font-bold">
       Thống kê / Doanh thu
    </a>
</div>




