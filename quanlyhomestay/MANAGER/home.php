<?php
require_once "check_login.php";
include "../config.php";

$user = $_SESSION['user'];
$maND = $user['manguoidung'];

$stmt = $conn->prepare("
    SELECT mahomestay, tenhomestay, thanhpho
    FROM homestay
    WHERE machu = ?
    LIMIT 1
");
$stmt->bind_param("s", $maND);
$stmt->execute();
$hs = $stmt->get_result()->fetch_assoc();
?>

<!-- GRID -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- CARD CHÀO MỪNG -->
    <div class="bg-white rounded-lg p-6 shadow">
        <div class="flex items-center space-x-3 mb-3">
            <i class="fas fa-user-circle text-2xl text-emerald-600"></i>
            <h2 class="text-xl font-bold">
                Xin chào, <?= htmlspecialchars($user['hoten']) ?>
            </h2>
        </div>

        <p class="text-gray-600">
            Chào mừng bạn đến với trang quản lý homestay.
            Tại đây bạn có thể quản lý phòng, tiện nghi, đặt phòng và doanh thu.
        </p>
    </div>

    <!-- CARD THÔNG TIN HOMESTAY -->
    <div class="bg-white rounded-lg p-6 shadow">
        <div class="flex items-center space-x-3 mb-3">
            <i class="fas fa-house-chimney text-2xl text-emerald-600"></i>
            <h2 class="text-xl font-bold">Thông tin homestay</h2>
        </div>

        <?php if ($hs): ?>
            <ul class="space-y-2 text-gray-700">
                <li>
                    <i class="fas fa-building text-emerald-500 w-5"></i>
                    <b>Tên:</b> <?= htmlspecialchars($hs['tenhomestay']) ?>
                </li>
                <li>
                    <i class="fas fa-barcode text-emerald-500 w-5"></i>
                    <b>Mã:</b> <?= htmlspecialchars($hs['mahomestay']) ?>
                </li>
                <li>
                    <i class="fas fa-location-dot text-emerald-500 w-5"></i>
                    <b>Thành phố:</b> <?= htmlspecialchars($hs['thanhpho']) ?>
                </li>
            </ul>
        <?php else: ?>
            <p class="text-red-600">
                <i class="fas fa-triangle-exclamation"></i>
                Bạn chưa được gán homestay nào.
            </p>
        <?php endif; ?>
    </div>

</div>


