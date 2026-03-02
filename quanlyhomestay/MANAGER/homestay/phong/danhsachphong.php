<?php
require_once "check_login.php";
include "../config.php";

$user = $_SESSION['user'];
$mahomestay = $user['mahomestay'];

// Lấy danh sách phòng của homestay
$sql = "
    SELECT p.*, lp.tenloai
    FROM phong p
    LEFT JOIN loaiphong lp ON p.maloai = lp.maloai
    WHERE p.mahomestay = ?
    ORDER BY p.ngaytao DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">
        <i class="fas fa-bed"></i> Quản lý phòng
    </h2>

    
</div>

<!-- TABLE -->
<div class="box-table overflow-x-auto">

    <table style="width:100%; border-collapse: collapse;">
        <thead style="background:#f1f5f9;">
            <tr>
                <th class="th">Hình</th>
                <th class="th">Tên phòng</th>
                <th class="th">Loại</th>
                <th class="th">Giá / đêm</th>
                <th class="th">Sức chứa</th>
                
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="tr">
                    <td class="td">
                        <?php if ($row['hinhanh']): ?>
                            <img src="/quanlyhomestay/uploads/phong/<?= $row['hinhanh'] ?>"
                                 style="width:80px;height:60px;object-fit:cover;border-radius:6px;">
                        <?php else: ?>
                            <span class="text-sm text-gray-600">Không có ảnh</span>
                        <?php endif; ?>
                    </td>

                    <td class="td">
                        <b><?= htmlspecialchars($row['tenphong']) ?></b>
                    </td>

                    <td class="td">
                        <?= htmlspecialchars($row['tenloai'] ?? '—') ?>
                    </td>

                    <td class="td">
                        <?= number_format($row['giamoidem']) ?> đ
                    </td>

                    <td class="td">
                        <?= $row['succhua'] ?> người
                    </td>

                    

                    
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="td text-center text-gray-600">
                    Chưa có phòng nào
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
