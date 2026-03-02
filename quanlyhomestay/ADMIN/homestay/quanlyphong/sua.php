<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../config.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../../home.php");
    exit;
}

// Lấy mã phòng
$maphong = $_GET['maphong'] ?? '';
if (!$maphong) {
    echo "<script>alert('Mã phòng không tồn tại'); history.back();</script>";
    exit;
}

// Lấy dữ liệu phòng
$stmt = $conn->prepare("SELECT * FROM phong WHERE maphong=?");
$stmt->bind_param("s", $maphong);
$stmt->execute();
$phong = $stmt->get_result()->fetch_assoc();
if (!$phong) {
    echo "<script>alert('Phòng không tồn tại'); history.back();</script>";
    exit;
}

// Lấy danh sách homestay và loại phòng
$homestays = $conn->query("SELECT mahomestay, tenhomestay FROM homestay WHERE trangthai='hoatdong'");
$loaiphongs = $conn->query("SELECT maloai, tenloai FROM loaiphong");

// Lấy tiện nghi của homestay (chỉ hiển thị tiện nghi đã gán cho homestay)
$tiennghis = [];
$stmt2 = $conn->prepare("
    SELECT t.matiennghi, t.tentiennghi 
    FROM tiennghi t
    JOIN tiennghihomestay th ON t.matiennghi = th.ma_tiennghi
    WHERE th.mahomestay = ?
    ORDER BY t.tentiennghi
");
$stmt2->bind_param("s", $phong['mahomestay']);
$stmt2->execute();
$res = $stmt2->get_result();
while($row = $res->fetch_assoc()){
    $tiennghis[] = $row;
}

// Lấy tiện nghi đã chọn của phòng
$tnPhong = [];
$res2 = $conn->query("SELECT ma_tiennghi FROM tiennghiphong WHERE maphong='$maphong'");
while ($row = $res2->fetch_assoc()) {
    $tnPhong[] = $row['ma_tiennghi'];
}
?>

<h2 class="text-2xl font-bold mb-4">Sửa Phòng</h2>

<form method="POST" action="/quanlyhomestay/admin/homestay/quanlyphong/xuly.php"
      enctype="multipart/form-data" class="space-y-4">

    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="maphong" value="<?= $phong['maphong'] ?>">

    <label>Homestay:</label>
    <select name="mahomestay" class="w-full border p-2 rounded" required>
        <?php while($row = $homestays->fetch_assoc()): ?>
            <option value="<?= $row['mahomestay'] ?>" <?= $row['mahomestay']==$phong['mahomestay']?'selected':'' ?>>
                <?= htmlspecialchars($row['tenhomestay']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Loại phòng:</label>
    <select name="maloai" class="w-full border p-2 rounded" required>
        <?php while($row = $loaiphongs->fetch_assoc()): ?>
            <option value="<?= $row['maloai'] ?>" <?= $row['maloai']==$phong['maloai']?'selected':'' ?>>
                <?= htmlspecialchars($row['tenloai']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="tenphong" value="<?= htmlspecialchars($phong['tenphong']) ?>" class="w-full border p-2 rounded" required>
    <input type="number" name="giamoidem" value="<?= $phong['giamoidem'] ?>" class="w-full border p-2 rounded" required>
    <input type="number" name="succhua" value="<?= $phong['succhua'] ?>" class="w-full border p-2 rounded" required>

    <textarea name="mota" class="w-full border p-2 rounded"><?= htmlspecialchars($phong['mota']) ?></textarea>

    <select name="trangthai" class="w-full border p-2 rounded">
        <option value="trong" <?= $phong['trangthai']=='trong'?'selected':'' ?>>Hoạt động</option>
        
        <option value="baotri" <?= $phong['trangthai']=='baotri'?'selected':'' ?>>Bảo trì</option>
    </select>

    <!-- TIỆN NGHI -->
    <label class="font-bold block">Tiện nghi (chỉ tiện nghi homestay này):</label>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 border p-3 rounded bg-gray-50">
        <?php if(!empty($tiennghis)): ?>
            <?php foreach($tiennghis as $tn): ?>
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           name="tiennghi[]"
                           value="<?= $tn['matiennghi'] ?>"
                           <?= in_array($tn['matiennghi'], $tnPhong)?'checked':'' ?>>
                    <?= htmlspecialchars($tn['tentiennghi']) ?>
                </label>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-gray-500">Homestay này chưa có tiện nghi nào.</p>
        <?php endif; ?>
    </div>

    <label>Hình ảnh:</label>
    <input type="file" name="hinhanh">
    <?php if ($phong['hinhanh']): ?>
<img src="/quanlyhomestay/uploads/phong/<?= htmlspecialchars($phong['hinhanh']) ?>"
     class="w-40 mt-2 rounded border">
<?php endif; ?>


    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Cập nhật phòng</button>

</form>
