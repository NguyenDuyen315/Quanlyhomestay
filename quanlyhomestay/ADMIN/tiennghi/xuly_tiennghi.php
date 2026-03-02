<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

include "../config.php";

$mode = $_GET['mode'] ?? '';
$id   = $_GET['id'] ?? 0;

/* =======================
   XOÁ TIỆN NGHI
======================= */
if ($mode == 'delete' && $id > 0) {

    // xóa cả trong bảng liên kết
    $conn->query("DELETE FROM tiennghihomestay WHERE ma_tiennghi='$id'");

    // xóa trong bảng chính
    $conn->query("DELETE FROM tiennghi WHERE matiennghi = '$id'");

    header("Location: dashboard.php?page=tiennghi");
    exit;
}

/* =======================
   GÁN TIỆN NGHI VÀO HOMESTAY
======================= */
if ($mode == 'gan_homestay') {

    $id_tn = $_POST['id_tiennghi'];
    $hs    = $_POST['mahomestay'];

    // Kiểm tra trùng
    $check = $conn->query("SELECT * FROM tiennghihomestay 
                           WHERE ma_tiennghi='$id_tn' AND mahomestay='$hs'");

    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO tiennghihomestay(mahomestay, ma_tiennghi)
                      VALUES('$hs', '$id_tn')");
    }

    header("Location: dashboard.php?page=tiennghi");
    exit;
}

/* =======================
   LẤY DỮ LIỆU KHI SỬA
======================= */
$data = ['tentiennghi' => '', 'icon' => ''];

if ($mode == 'edit' && $id > 0) {
    $rs = $conn->query("SELECT * FROM tiennghi WHERE matiennghi = '$id'");
    if ($rs->num_rows > 0) {
        $data = $rs->fetch_assoc();
    }
}

/* =======================
   XỬ LÝ THÊM / SỬA
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($mode == 'add' || $mode == 'edit')) {

    $ten  = $_POST['tentiennghi'];
    $icon = $_POST['icon'];

    if ($mode == 'add') {
        $conn->query("INSERT INTO tiennghi(tentiennghi, icon)
                      VALUES ('$ten', '$icon')");
    } else if ($mode == 'edit') {
        $conn->query("UPDATE tiennghi SET 
                        tentiennghi='$ten', 
                        icon='$icon' 
                      WHERE matiennghi='$id'");
    }

    header("Location: dashboard.php?page=tiennghi");
    exit;
}

// ============================================
// XÓA TIỆN NGHI RA KHỎI HOMESTAY
// mode=remove_tn_homestay
// ============================================
if ($mode == "remove_tn_homestay") {
    $id_tn = $_GET['id_tn'];
    $mahs = $_GET['mahs'];

    $conn->query("DELETE FROM tiennghihomestay 
                  WHERE mahomestay='$mahs' AND ma_tiennghi='$id_tn' ");

    header("Location: dashboard.php?page=tiennghi");
    exit;
}


?>

<!-- FORM THÊM / SỬA TIỆN NGHI -->
<h2 class="text-xl font-bold mb-4">
    <?= ($mode == 'edit') ? "Sửa tiện nghi" : "Thêm tiện nghi" ?>
</h2>

<form method="post" class="w-1/2">
    <label class="block mb-2">Tên tiện nghi:</label>
    <input type="text" name="tentiennghi" value="<?= $data['tentiennghi'] ?>" 
           class="border p-2 w-full mb-4" required>

    <label class="block mb-2">Icon (FontAwesome):</label>
    <input type="text" name="icon" value="<?= $data['icon'] ?>" 
           class="border p-2 w-full mb-4" required>

    <button class="bg-green-600 text-white px-5 py-2 rounded">Lưu</button>
    <a href="dashboard.php?page=tiennghi" class="ml-3 text-gray-600">Hủy</a>
</form>
