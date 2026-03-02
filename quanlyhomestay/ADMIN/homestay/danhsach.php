<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
$user = $_SESSION['user'];
$role = $user['capdo']; // super, ... (trong xuly.php bạn dùng capdo)

// Lấy danh sách homestay kèm tên người quản lý
if ($role === 'super') {
    $stmt = $conn->prepare("
        SELECT h.*, u.hoten AS tenchu
        FROM homestay h
        LEFT JOIN nguoidung u ON h.machu = u.manguoidung
        ORDER BY h.ngaytao DESC
    ");
} else {
    $stmt = $conn->prepare("
        SELECT h.*, u.hoten AS tenchu
        FROM homestay h
        LEFT JOIN nguoidung u ON h.machu = u.manguoidung
        WHERE h.machu = ?
        ORDER BY h.ngaytao DESC
    ");
    $stmt->bind_param("s", $user['manguoidung']);
}
$stmt->execute();
$ds = $stmt->get_result();
?>

<h1 class="text-3xl font-bold mb-6">Danh sách Homestay</h1>

<!-- Link thêm homestay -->
<a href="dashboard.php?page=coso&act=them" class="bg-emerald-600 text-white px-4 py-2 rounded">+ Thêm Homestay</a>

<div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while($row = $ds->fetch_assoc()): ?>
        <div class="border rounded-xl shadow p-4 hover:shadow-lg transition flex flex-col">

            <!-- Ảnh homestay -->
            <?php 
            $imgPath = !empty($row['hinhanh']) ? "/quanlyhomestay/uploads/homestay/" . htmlspecialchars($row['hinhanh']) : null;
            ?>
            <?php if($imgPath): ?>
                <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($row['tenhomestay']) ?>" class="w-full h-48 object-cover rounded mb-4">
            <?php else: ?>
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center rounded mb-4 text-gray-500">
                    Chưa có ảnh
                </div>
            <?php endif; ?>


            <h3 class="text-xl font-bold mb-1"><?= htmlspecialchars($row['tenhomestay']) ?></h3>
            <p class="text-gray-600 mb-1">Thành phố: <?= htmlspecialchars($row['thanhpho']) ?></p>
            <p class="text-gray-600 mb-1">Chủ cơ sở: <?= htmlspecialchars($row['tenchu']) ?></p>
            <p class="text-gray-600 mb-2">Trạng thái: <?= htmlspecialchars($row['trangthai']) ?></p>

            <div class="mt-auto flex gap-2">
                <a href="dashboard.php?page=coso&act=chitiet_homestay&ma=<?= htmlspecialchars($row['mahomestay']) ?>" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-center flex-1">
                    Xem chi tiết
                </a>
                <?php if($role === "super" || $user['manguoidung'] === $row['machu']): ?>
                    <a href="dashboard.php?page=coso&act=sua&mahomestay=<?= htmlspecialchars($row['mahomestay']) ?>" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-center flex-1">
                        Sửa
                    </a>
                    <a href="dashboard.php?page=coso&act=xoa&mahomestay=<?= htmlspecialchars($row['mahomestay']) ?>" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-center flex-1"
                       onclick="return confirm('Bạn có chắc muốn xóa homestay này?');">
                        Xóa
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>
