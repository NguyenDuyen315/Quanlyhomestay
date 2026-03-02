<?php
// Bắt đầu session nếu chưa có
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
$user = $_SESSION['user'];
$role = $user['mavaitro'] ?? null; // SYS, QL, NV, KH
if (!$role) die("Không xác định được vai trò.");

// Lấy mã homestay từ GET
$mahomestay = $_GET['mahomestay'] ?? '';
if (!$mahomestay) die("Thiếu mã homestay!");

// Lấy thông tin homestay
$stmt = $conn->prepare("SELECT * FROM homestay WHERE mahomestay=?");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$ht = $stmt->get_result()->fetch_assoc();
if (!$ht) die("Không tìm thấy homestay với mã $mahomestay");

// Đường dẫn hiển thị ảnh (URL từ web root)
$imgUrl = !empty($ht['hinhanh']) ? "../uploads/homestay/" . htmlspecialchars($ht['hinhanh']) : '';
?>

<h2 class="text-2xl font-bold mb-4">Sửa Homestay</h2>

<form method="POST" action="/quanlyhomestay/admin/homestay/xuly.php?act=sua" 
      class="space-y-4" enctype="multipart/form-data">
    
    <input type="hidden" name="mahomestay" value="<?= htmlspecialchars($ht['mahomestay']) ?>">

    <input type="text" name="tenhomestay" 
           value="<?= htmlspecialchars($ht['tenhomestay']) ?>"
           class="w-full border p-2 rounded" 
           placeholder="Tên Homestay" required>

    <input type="text" name="thanhpho" 
           value="<?= htmlspecialchars($ht['thanhpho']) ?>"
           class="w-full border p-2 rounded" 
           placeholder="Thành phố" required>

    <input type="text" name="diachi"
           value="<?= htmlspecialchars($ht['diachi']) ?>"
           class="w-full border p-2 rounded"
           placeholder="Địa chỉ cụ thể">

    <textarea name="mota" 
        class="w-full border p-2 rounded" 
        rows="4" 
        placeholder="Mô tả homestay"><?= htmlspecialchars($ht['mota']) ?></textarea>

    <select name="trangthai" class="w-full border p-2 rounded">
        <option value="hoatdong" <?= $ht['trangthai']=="hoatdong"?"selected":"" ?>>Hoạt động</option>
        <option value="ngunghoatdong" <?= $ht['trangthai']=="ngunghoatdong"?"selected":"" ?>>Tạm ngưng</option>
    </select>

    <?php if ($role === "SYS"): ?>
        <select name="chuphu" class="w-full border p-2 rounded">
            <?php
            $res = $conn->query("SELECT manguoidung, hoten FROM nguoidung WHERE mavaitro='SYS' OR mavaitro='QL' ORDER BY hoten ASC");
            while ($row = $res->fetch_assoc()):
            ?>
            <option value="<?= $row['manguoidung'] ?>" <?= $ht['machu']==$row['manguoidung']?"selected":"" ?>>
                <?= htmlspecialchars($row['hoten']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    <?php else: ?>
        <input type="hidden" name="chuphu" value="<?= htmlspecialchars($ht['machu']) ?>">
    <?php endif; ?>

    <!-- Upload ảnh -->
    <label class="block font-bold">Hình ảnh homestay:</label>
    <input type="file" name="hinhanh" accept="image/*" class="w-full border p-2 rounded">

    <?php if ($imgUrl): ?>
        <div class="mt-2">
            <p>Ảnh hiện tại:</p>
            <img src="<?= $imgUrl ?>" width="200" class="rounded">
        </div>
    <?php endif; ?>

    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded">
        Cập nhật
    </button>
</form>
