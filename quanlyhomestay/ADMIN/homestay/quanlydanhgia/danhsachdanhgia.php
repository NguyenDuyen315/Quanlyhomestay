<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

// Lấy mã homestay
$mahomestay = $_GET['mahomestay'] ?? '';
if (!$mahomestay) die("Thiếu mã homestay!");

// Lấy danh sách đánh giá + tên người dùng + số bình luận
$sql = "
    SELECT d.*, u.hoten,
           (SELECT COUNT(*) FROM binhluan b WHERE b.madanhgia = d.madanhgia) AS tong_binhluan
    FROM danhgia d
    LEFT JOIN nguoidung u ON d.manguoidung = u.manguoidung
    WHERE d.mahomestay = ?
    ORDER BY d.ngaytao DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$ds = $stmt->get_result();
?>

<h2 class="text-3xl font-bold mb-6">Danh sách đánh giá Homestay</h2>

<a href="dashboard.php?page=coso&act=chitiet_homestay&ma=<?= $mahomestay ?>" 
   class="px-6 py-4 text-xl bg-gray-700 text-white rounded-lg hover:bg-gray-800 font-bold transition">
    ← Quay lại chi tiết homestay
</a>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-4">
<?php while ($row = $ds->fetch_assoc()): ?>

    <div class="border shadow rounded-xl p-4 bg-white">
        
        <!-- Người đánh giá + điểm -->
        <div class="flex justify-between items-center mb-3">
            <div>
                <h3 class="text-xl font-bold"><?= htmlspecialchars($row['hoten']) ?></h3>
                <span class="text-gray-500 text-sm"><?= $row['ngaytao'] ?></span>
            </div>

            <div class="bg-yellow-400 text-black px-3 py-1 rounded-full text-lg font-bold">
                ⭐ <?= $row['diem'] ?>/5
            </div>
        </div>

        <!-- Nội dung đánh giá -->
        <p class="text-gray-700 mb-4">
            <?= nl2br(htmlspecialchars($row['noidung'])) ?>
        </p>

        <!-- Lấy hình ảnh -->
        <?php
        $madg = $row['madanhgia'];
        $hsql = $conn->prepare("SELECT duongdan FROM hinhdanhgia WHERE madanhgia=?");
        $hsql->bind_param("s", $madg);
        $hsql->execute();
        $hinh = $hsql->get_result();
        ?>

        <?php if ($hinh->num_rows > 0): ?>
            <div class="grid grid-cols-3 gap-2 mb-4">
                <?php while ($h = $hinh->fetch_assoc()): ?>
                    <img src="../../uploads/danhgia/<?= $h['duongdan'] ?>"
                         class="rounded shadow object-cover h-24 w-full">
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        

        
        

    </div>

<?php endwhile; ?>
</div>
