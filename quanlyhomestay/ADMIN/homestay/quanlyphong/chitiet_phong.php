<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config.php"; // điều chỉnh đường dẫn đến config

if (!isset($_SESSION['user'])) {
    header("Location: ../../home.php");
    exit;
}

$maphong = $_GET['maphong'] ?? '';
if (!$maphong) {
    echo "<script>alert('Mã phòng không tồn tại'); history.back();</script>";
    exit;
}

// Lấy thông tin phòng, homestay, loại phòng
$stmt = $conn->prepare("
    SELECT p.*, h.tenhomestay, l.tenloai 
    FROM phong p
    JOIN homestay h ON p.mahomestay = h.mahomestay
    JOIN loaiphong l ON p.maloai = l.maloai
    WHERE p.maphong = ?
");
$stmt->bind_param("s", $maphong);
$stmt->execute();
$result = $stmt->get_result();
$phong = $result->fetch_assoc();

if (!$phong) {
    echo "<script>alert('Phòng không tồn tại'); history.back();</script>";
    exit;
}

// Lấy tiện nghi phòng
$tiendnghiphong = [];
$res1 = $conn->query("
    SELECT t.matiennghi, t.tentiennghi, t.icon
    FROM tiennghiphong tp
    JOIN tiennghi t ON tp.ma_tiennghi = t.matiennghi
    WHERE tp.maphong='$maphong'
");
while ($row = $res1->fetch_assoc()) {
    $tiendnghiphong[] = $row;
}


// Lấy tiện nghi homestay
$tiendnghihomestay = [];
$res2 = $conn->query("
    SELECT t.matiennghi, t.tentiennghi, t.icon
    FROM tiennghihomestay th
    JOIN tiennghi t ON th.ma_tiennghi = t.matiennghi
    WHERE th.mahomestay='{$phong['mahomestay']}'
");
while ($row = $res2->fetch_assoc()) {
    $tiendnghihomestay[] = $row;
}

?>

<h2 class="text-2xl font-bold mb-4">Chi tiết phòng: <?= htmlspecialchars($phong['tenphong']) ?></h2>

<div class="border p-4 rounded bg-white shadow-md space-y-4">

    <div class="flex gap-4">
        <?php if ($phong['hinhanh']): ?>
            <img src="../../uploads/phong/<?= $phong['hinhanh'] ?>" width="200" class="rounded border">
        <?php endif; ?>

        <div class="space-y-1">
            <p><strong>Homestay:</strong> <?= htmlspecialchars($phong['tenhomestay']) ?></p>
            <p><strong>Loại phòng:</strong> <?= htmlspecialchars($phong['tenloai']) ?></p>
            <p><strong>Giá mỗi đêm:</strong> <?= number_format($phong['giamoidem']) ?> VND</p>
            <p><strong>Sức chứa:</strong> <?= $phong['succhua'] ?> người</p>
            <p><strong>Trạng thái:</strong> <?= ucfirst($phong['trangthai']) ?></p>
            <p><strong>Mô tả:</strong> <?= nl2br(htmlspecialchars($phong['mota'])) ?></p>
        </div>
    </div>

    <!-- Tiện nghi phòng -->
    <div>
        <h3 class="font-bold mb-2">Tiện nghi phòng:</h3>
        <?php if (!empty($tiendnghiphong)): ?>
            <ul class="list-disc list-inside">
                <?php foreach ($tiendnghiphong as $tn): ?>
                    <li>
                        <?php if ($tn['icon']): ?>
                            <img src="../../uploads/tiennghi/<?= $tn['icon'] ?>" width="20" class="inline-block mr-1">
                        <?php endif; ?>
                        <?= htmlspecialchars($tn['tentiennghi']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Không có tiện nghi nào cho phòng này.</p>
        <?php endif; ?>
    </div>

    <!-- Tiện nghi homestay -->
    <div>
        <h3 class="font-bold mb-2">Tiện nghi homestay:</h3>
        <?php if (!empty($tiendnghihomestay)): ?>
            <ul class="list-disc list-inside">
                <?php foreach ($tiendnghihomestay as $tn): ?>
                    <li>
                        <?php if ($tn['icon']): ?>
                            <img src="../../uploads/tiennghi/<?= $tn['icon'] ?>" width="20" class="inline-block mr-1">
                        <?php endif; ?>
                        <?= htmlspecialchars($tn['tentiennghi']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Không có tiện nghi nào cho homestay này.</p>
        <?php endif; ?>
    </div>

    <p><strong>Ngày tạo:</strong> <?= $phong['ngaytao'] ?></p>
    <p><strong>Ngày cập nhật:</strong> <?= $phong['ngaycapnhat'] ?></p>
</div>
<div class="mt-6">
    <a href="dashboard.php?page=quanlyphong&act=danhsachphong&mahomestay=<?= $phong['mahomestay'] ?>"
       class="px-6 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-800 font-bold transition">
       ← Quay lại danh sách phòng
    </a>
</div>
