<?php
// Kiểm tra session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../home.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['mavaitro']; // SYS, QL, NV, KH

// Chỉ cho chủ hệ thống (SYS) mới được thêm homestay với chủ phụ
$showChuphu = $role === 'SYS';

// Lấy danh sách các user có vai trò 'quanly' (QL)
$qlList = [];
if ($showChuphu) {
    $res = $conn->query("
        SELECT n.manguoidung, n.hoten
        FROM nguoidung n
        JOIN vaitro v ON n.mavaitro = v.mavaitro
        WHERE v.capdo = 'quanly'
    ");
    while ($row = $res->fetch_assoc()) {
        $qlList[] = $row;
    }
}
?>

<h2 class="text-2xl font-bold mb-4">Thêm Homestay</h2>

<form method="POST" action="/quanlyhomestay/admin/homestay/xuly.php?act=them" 
      class="space-y-4" enctype="multipart/form-data">

    <input type="text" name="tenhomestay" placeholder="Tên homestay"
           class="w-full border p-2 rounded" required>

    <input type="text" name="thanhpho" placeholder="Thành phố"
           class="w-full border p-2 rounded" required>

    <input type="text" name="diachi" placeholder="Địa chỉ cụ thể"
           class="w-full border p-2 rounded">

    <textarea name="mota" placeholder="Mô tả homestay"
              class="w-full border p-2 rounded" rows="4"></textarea>

    <select name="trangthai" class="w-full border p-2 rounded">
        <option value="hoatdong">Hoạt động</option>
        <option value="ngunghoatdong">Đang sửa chữa</option>
    </select>

    <!-- Chủ phụ nếu SYS -->
    <?php if ($showChuphu && count($qlList) > 0): ?>
        <select name="chuphu" class="w-full border p-2 rounded">
            <option value="">-- Chủ phụ (mặc định bạn) --</option>
            <?php foreach ($qlList as $ql): ?>
                <option value="<?= htmlspecialchars($ql['manguoidung']) ?>"><?= htmlspecialchars($ql['hoten']) ?></option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <!-- Upload ảnh -->
    <label class="block font-bold">Hình ảnh homestay:</label>
    <input type="file" name="hinhanh" accept="image/*" class="w-full border p-2 rounded">

    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded">Lưu</button>
</form>
