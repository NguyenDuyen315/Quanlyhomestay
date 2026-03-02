<?php
require_once "check_login.php";
include "../config.php";

$user = $_SESSION['user'];
$mahomestay = $user['mahomestay'];

/* ===== LẤY DANH SÁCH TIỆN NGHI HOMESTAY ===== */
$sql_tn = "SELECT tn.matiennghi, tn.tentiennghi, tn.icon
           FROM tiennghi tn
           INNER JOIN tiennghihomestay tnh ON tn.matiennghi = tnh.ma_tiennghi
           WHERE tnh.mahomestay = ?
           ORDER BY tn.matiennghi";
$stmt_tn = $conn->prepare($sql_tn);
$stmt_tn->bind_param("s", $mahomestay);
$stmt_tn->execute();
$result_tn = $stmt_tn->get_result();

/* ===== LẤY DANH SÁCH PHÒNG ===== */
$sql_phong = "SELECT maphong, tenphong FROM phong WHERE mahomestay = ? ORDER BY tenphong";
$stmt_phong = $conn->prepare($sql_phong);
$stmt_phong->bind_param("s", $mahomestay);
$stmt_phong->execute();
$result_phong = $stmt_phong->get_result();

/* ===== LẤY TIỆN NGHI THEO PHÒNG (từ bảng tiennghiphong) ===== */
$phong_tiennghi = [];
$sql_ptn = "SELECT maphong, ma_tiennghi FROM tiennghiphong WHERE maphong IN (
                SELECT maphong FROM phong WHERE mahomestay = ?
            )";
$stmt_ptn = $conn->prepare($sql_ptn);
$stmt_ptn->bind_param("s", $mahomestay);
$stmt_ptn->execute();
$res_ptn = $stmt_ptn->get_result();
while ($row = $res_ptn->fetch_assoc()) {
    $phong_tiennghi[$row['maphong']][] = $row['ma_tiennghi'];
}

/* ===== CHUYỂN DỮ LIỆU TIỆN NGHI HOMESTAY RA MẢNG ===== */
$all_tn = [];
$result_tn->data_seek(0);
while ($tn = $result_tn->fetch_assoc()) {
    $all_tn[] = $tn;
}
?>

<h2 class="text-2xl font-bold mb-4"><i class="fas fa-wrench"></i> Danh sách tiện nghi homestay</h2>
<?php if (!empty($_SESSION['success_msg'])): ?>
    <div style="
        border:1px solid #000;
        background:#dcfce7;
        color:#065f46;
        padding:10px;
        margin-bottom:15px;
        font-weight:600;
    ">
        <?= $_SESSION['success_msg'] ?>
    </div>
    <?php unset($_SESSION['success_msg']); ?>
<?php endif; ?>

<div class="box-table mb-6 overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th class="th">Icon</th>
                <th class="th">Tên tiện nghi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($all_tn)): ?>
            <?php foreach ($all_tn as $tn): ?>
                <tr class="tr">
                    <td class="td text-center"><?= $tn['icon'] ? "<i class='{$tn['icon']} text-xl'></i>" : "—" ?></td>
                    <td class="td"><?= htmlspecialchars($tn['tentiennghi']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="2" class="td text-center text-gray-600">Chưa có tiện nghi nào</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<h3 class="text-xl font-semibold mb-2">Quản lý tiện nghi cho từng phòng</h3>
<form action="dashboard.php?page=tiennghi" method="post">
<table>
    <thead>
        <tr>
            <th class="th">Phòng</th>
            <?php foreach ($all_tn as $tn): ?>
                <th class="th text-center"><?= htmlspecialchars($tn['tentiennghi']) ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($phong = $result_phong->fetch_assoc()): ?>
            <tr class="tr">
                <td class="td"><?= htmlspecialchars($phong['tenphong']) ?></td>
                <?php foreach ($all_tn as $tn): ?>
                    <td class="td text-center">
                        <input type="checkbox" name="phong_tiennghi[<?= $phong['maphong'] ?>][]" value="<?= $tn['matiennghi'] ?>"
                        <?= isset($phong_tiennghi[$phong['maphong']]) && in_array($tn['matiennghi'], $phong_tiennghi[$phong['maphong']]) ? 'checked' : '' ?>>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<button type="submit" class="bg-emerald-600 text-black px-4 py-2 rounded mt-3 hover:bg-emerald-700">Lưu thay đổi</button>
</form>

<style>
.box-table table, table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
.box-table th, .box-table td, table th, table td { border: 1px solid #000; padding: 8px; }
.box-table th, table th { background-color: #e2e8f0; text-align: left; }
</style>
