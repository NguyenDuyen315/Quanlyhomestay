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

// Lấy mã homestay từ GET nếu có
$mahomestay = $_GET['mahomestay'] ?? '';

// Lấy danh sách homestay (nếu bạn muốn hiển thị dropdown)
$homestays = $conn->query("SELECT mahomestay, tenhomestay FROM homestay WHERE trangthai='hoatdong'");

// Lấy danh sách loại phòng
$loaiphongs = $conn->query("SELECT maloai, tenloai FROM loaiphong");

// Lấy danh sách tiện nghi của homestay (chỉ những tiện nghi đã gán cho homestay)
$tiennghis = [];
if ($mahomestay) {
    $stmt = $conn->prepare("
        SELECT t.matiennghi, t.tentiennghi 
        FROM tiennghi t
        JOIN tiennghihomestay th ON t.matiennghi = th.ma_tiennghi
        WHERE th.mahomestay = ?
        ORDER BY t.tentiennghi
    ");
    $stmt->bind_param("s", $mahomestay);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()) {
        $tiennghis[] = $row;
    }
}
?>

<h2 class="text-2xl font-bold mb-4">Thêm Phòng</h2>

<form method="POST"
      action="/quanlyhomestay/admin/homestay/quanlyphong/xuly.php"
      enctype="multipart/form-data"
      class="space-y-4">

    <!-- BẮT BUỘC: gửi action add -->
    <input type="hidden" name="action" value="add">

    <select name="mahomestay" class="w-full border p-2 rounded" required>
        <option value="">-- Chọn Homestay --</option>
        <?php while($row = $homestays->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($row['mahomestay']) ?>" <?= $row['mahomestay']==$mahomestay?'selected':'' ?>>
                <?= htmlspecialchars($row['tenhomestay']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <select name="maloai" class="w-full border p-2 rounded" required>
        <option value="">-- Chọn Loại Phòng --</option>
        <?php while($row = $loaiphongs->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($row['maloai']) ?>">
                <?= htmlspecialchars($row['tenloai']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="tenphong" placeholder="Tên phòng" class="w-full border p-2 rounded" required>

    <input type="number" name="giamoidem" placeholder="Giá mỗi đêm" class="w-full border p-2 rounded" required>

    <input type="number" name="succhua" placeholder="Sức chứa" class="w-full border p-2 rounded" required>

    <textarea name="mota" placeholder="Mô tả phòng" class="w-full border p-2 rounded" rows="4"></textarea>

    <select name="trangthai" class="w-full border p-2 rounded">
        <option value="trong">Hoạt động</option>
        <option value="baotri">Bảo trì</option>
    </select>

    <!-- TIỆN NGHI -->
    <div>
        <label class="font-bold block mb-2">Tiện nghi (chỉ tiện nghi của homestay này):</label>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 border p-3 rounded bg-gray-50">
            <?php if (!empty($tiennghis)): ?>
                <?php foreach($tiennghis as $tn): ?>
                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                               name="tiennghi[]"
                               value="<?= htmlspecialchars($tn['matiennghi']) ?>">
                        <?= htmlspecialchars($tn['tentiennghi']) ?>
                    </label>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500">Homestay này chưa có tiện nghi nào.</p>
            <?php endif; ?>
        </div>
    </div>

    <input type="file" name="hinhanh" class="w-full border p-2 rounded">

    <button type="submit"
            class="px-4 py-2 bg-emerald-600 text-white rounded">
        Lưu
    </button>

</form>
