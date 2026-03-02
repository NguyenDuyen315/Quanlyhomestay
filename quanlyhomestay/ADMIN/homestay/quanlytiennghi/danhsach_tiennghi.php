<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

include "../config.php"; // vì file nằm trong /admin/homestay/quanlytiennghi/

// Lấy mã homestay
$mahomestay = $_GET['mahomestay'] ?? '';

if ($mahomestay == '') {
    die("<h3 style='color:red;'>Thiếu mã Homestay!</h3>");
}

// Lấy tên homestay
$rsHS = $conn->query("SELECT tenhomestay FROM homestay WHERE mahomestay='$mahomestay'");
$hs = $rsHS->fetch_assoc();
$tenhs = $hs['tenhomestay'] ?? "Không xác định";

?>

<h2 class="text-2xl font-bold mb-4">Danh sách tiện nghi của: <span class="text-blue-600"><?= $tenhs ?></span></h2>

<table class="table-auto w-full mt-4 border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-3 py-2">STT</th>
            <th class="border px-3 py-2">Tên tiện nghi</th>
            <th class="border px-3 py-2">Icon</th>
        </tr>
    </thead>
    <tbody>

<?php
// Lấy danh sách tiện nghi của Homestay
$sql = "
    SELECT tn.tentiennghi, tn.icon
    FROM tiennghihomestay th
    JOIN tiennghi tn ON th.ma_tiennghi = tn.matiennghi
    WHERE th.mahomestay = '$mahomestay'
    ORDER BY tn.tentiennghi
";

$rs = $conn->query($sql);

if ($rs->num_rows > 0) {
    $i = 1;
    while ($row = $rs->fetch_assoc()) {
        echo "
        <tr>
            <td class='border px-3 py-2 text-center'>{$i}</td>
            <td class='border px-3 py-2'>{$row['tentiennghi']}</td>
            <td class='border px-3 py-2'><i class='{$row['icon']}'></i> {$row['icon']}</td>
        </tr>";
        $i++;
    }
} else {
    echo "
    <tr>
        <td colspan='3' class='text-center py-3 text-gray-500'>
            Homestay này chưa có tiện nghi nào
        </td>
    </tr>";
}
?>

    </tbody>
</table>


<div class="mt-6">
    <a href="dashboard.php?page=coso&act=chitiet_homestay&ma=<?= $mahomestay ?>"
       class="px-6 py-4 text-xl bg-gray-700 text-white rounded-lg hover:bg-gray-800 font-bold transition">
       ← Quay lại homestay
    </a>
</div>