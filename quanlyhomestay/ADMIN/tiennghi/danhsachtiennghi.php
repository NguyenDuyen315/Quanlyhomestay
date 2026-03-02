<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

include "../config.php";
?>

<h2 class="text-xl font-bold mb-4">Quản lý Tiện Nghi</h2>

<!-- Nút thêm tiện nghi -->
<a href="dashboard.php?page=tiennghi&act=xuly_tiennghi&mode=add" 
   class="bg-blue-600 text-white px-4 py-2 rounded">+ Thêm tiện nghi</a>

<!-- ===================================================== -->
<!-- FORM GÁN TIỆN NGHI VÀO HOMESTAY -->
<!-- ===================================================== -->
<h3 class="text-lg font-semibold mt-6 mb-2">Gán tiện nghi vào Homestay</h3>

<form method="post" 
      action="dashboard.php?page=tiennghi&act=xuly_tiennghi&mode=gan_homestay"
      class="flex gap-3 items-end">

    <div>
        <label>Chọn tiện nghi:</label>
        <select name="id_tiennghi" class="border p-2">
            <?php
            $rsTN = $conn->query("SELECT * FROM tiennghi ORDER BY tentiennghi");
            while ($tn = $rsTN->fetch_assoc()) {
                echo "<option value='{$tn['matiennghi']}'>{$tn['tentiennghi']}</option>";
            }
            ?>
        </select>
    </div>

    <div>
        <label>Chọn homestay:</label>
        <select name="mahomestay" class="border p-2">
            <?php
            $rsHS = $conn->query("SELECT * FROM homestay ORDER BY tenhomestay");
            while ($hs = $rsHS->fetch_assoc()) {
                echo "<option value='{$hs['mahomestay']}'>{$hs['tenhomestay']}</option>";
            }
            ?>
        </select>
    </div>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Gán</button>
</form>

<!-- ===================================================== -->
<!-- DANH SÁCH TIỆN NGHI TỔNG -->
<!-- ===================================================== -->
<h3 class="text-lg font-semibold mt-10 mb-2">Danh sách Tiện Nghi</h3>

<table class="table-auto w-full mt-4 border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-2 py-2">Mã</th>
            <th class="border px-2 py-2">Tên tiện nghi</th>
            <th class="border px-2 py-2">Icon</th>
            <th class="border px-2 py-2">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM tiennghi ORDER BY matiennghi DESC";
        $rs = $conn->query($sql);

        if ($rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
                echo "
                <tr>
                    <td class='border px-2 py-2'>{$row['matiennghi']}</td>
                    <td class='border px-2 py-2'>{$row['tentiennghi']}</td>
                    <td class='border px-2 py-2'><i class='{$row['icon']}'></i> {$row['icon']}</td>

                    <td class='border px-2 py-2'>
                        <a class='text-blue-600' 
                           href='dashboard.php?page=tiennghi&act=xuly_tiennghi&mode=edit&id={$row['matiennghi']}'>
                           Sửa
                        </a> |

                        <a class='text-red-600'
                           onclick='return confirm(\"Xóa tiện nghi này?\")'
                           href='dashboard.php?page=tiennghi&act=xuly_tiennghi&mode=delete&id={$row['matiennghi']}'>
                           Xóa
                        </a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-center py-3'>Chưa có tiện nghi nào</td></tr>";
        }
        ?>
    </tbody>
</table>

<!-- ===================================================== -->
<!-- DANH SÁCH TIỆN NGHI THEO TỪNG HOMESTAY -->
<!-- ===================================================== -->

<h3 class="text-lg font-semibold mt-10 mb-2">Tiện nghi theo từng Homestay</h3>

<?php
$rsHS = $conn->query("SELECT * FROM homestay ORDER BY tenhomestay");

while ($hs = $rsHS->fetch_assoc()) {
    $mahs = $hs['mahomestay'];

    echo "
    <div class='mt-6 border p-4 rounded'>
        <h4 class='font-bold text-blue-700 mb-3'>🏠 {$hs['tenhomestay']}</h4>";

    $sqlTN = "
        SELECT tn.matiennghi, tn.tentiennghi, tn.icon
        FROM tiennghihomestay th
        JOIN tiennghi tn ON th.ma_tiennghi = tn.matiennghi
        WHERE th.mahomestay = '$mahs'
    ";

    $rsTN = $conn->query($sqlTN);

    echo "
    <table class='table-auto w-full border mb-3'>
        <thead>
            <tr class='bg-gray-200'>
                <th class='border px-2 py-2'>Tên tiện nghi</th>
                <th class='border px-2 py-2'>Icon</th>
                <th class='border px-2 py-2'>Hành động</th>
            </tr>
        </thead>
        <tbody>";

    if ($rsTN->num_rows > 0) {
        while ($tn = $rsTN->fetch_assoc()) {
            echo "
            <tr>
                <td class='border px-2 py-2'>{$tn['tentiennghi']}</td>
                <td class='border px-2 py-2'><i class='{$tn['icon']}'></i> {$tn['icon']}</td>

                <td class='border px-2 py-2'>
                    <a class='text-red-600'
                       onclick='return confirm(\"Xóa tiện nghi này khỏi homestay?\")'
                       href='dashboard.php?page=tiennghi&act=xuly_tiennghi&mode=remove_tn_homestay&id_tn={$tn['matiennghi']}&mahs={$mahs}'>
                       Xóa
                    </a>
                </td>
            </tr>";
        }
    } else {
        echo "
        <tr>
            <td colspan='3' class='text-center py-2 text-gray-500'>
                Homestay này chưa có tiện nghi nào
            </td>
        </tr>";
    }

    echo "</tbody></table></div>";
}
?>
