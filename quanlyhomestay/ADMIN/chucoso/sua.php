<?php
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
include "../config.php";

// Lấy mã người dùng từ GET
$manguoidung = $_GET['manguoidung'] ?? '';
if (!$manguoidung) die("Thiếu mã người dùng!");

// Lấy thông tin người dùng
$stmt = $conn->prepare("SELECT * FROM nguoidung WHERE manguoidung=?");
$stmt->bind_param("s", $manguoidung);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Lấy danh sách vai trò
$roles = $conn->query("SELECT * FROM vaitro WHERE capdo IN ('super','quanly', 'nhanvien') ORDER BY capdo ASC");

?>

<h2 class="text-2xl font-bold mb-4">Sửa người dùng</h2>

<form method="POST" action="dashboard.php?page=chucoso&act=xuly">
    <input type="hidden" name="act" value="sua">
    <input type="hidden" name="manguoidung" value="<?= htmlspecialchars($user['manguoidung']) ?>">

    <label>Họ tên:</label>
    <input type="text" name="hoten" required class="border px-2 py-1 mb-2 w-full" value="<?= htmlspecialchars($user['hoten']) ?>">

    <label>Email:</label>
    <input type="email" name="email" required class="border px-2 py-1 mb-2 w-full" value="<?= htmlspecialchars($user['email']) ?>">

    <label>Mật khẩu (để trống nếu không đổi):</label>
    <input type="password" name="matkhau" class="border px-2 py-1 mb-2 w-full">

    <label>SĐT:</label>
    <input type="text" name="sodienthoai" class="border px-2 py-1 mb-2 w-full" value="<?= htmlspecialchars($user['sodienthoai']) ?>">

    <label>Địa chỉ:</label>
    <input type="text" name="diachi" class="border px-2 py-1 mb-2 w-full" value="<?= htmlspecialchars($user['diachi']) ?>">

    <label>Vai trò:</label>
    <select name="mavaitro" required class="border px-2 py-1 mb-2 w-full">
        <?php while($r = $roles->fetch_assoc()): ?>
        <option value="<?= $r['mavaitro'] ?>" <?= $r['mavaitro']==$user['mavaitro'] ? "selected" : "" ?>>
            <?= htmlspecialchars($r['tenvaitro']) ?> (<?= $r['capdo'] ?>)
        </option>
        <?php endwhile; ?>
    </select>

    <label>Trạng thái:</label>
    <select name="trangthai" class="border px-2 py-1 mb-2 w-full">
        <option value="1" <?= $user['trangthai']==1 ? "selected" : "" ?>>Kích hoạt</option>
        <option value="0" <?= $user['trangthai']==0 ? "selected" : "" ?>>Khóa</option>
    </select>

    <label>Xác thực:</label>
    <select name="daxacthuc" class="border px-2 py-1 mb-2 w-full">
        <option value="1" <?= $user['daxacthuc']==1 ? "selected" : "" ?>>Đã xác thực</option>
        <option value="0" <?= $user['daxacthuc']==0 ? "selected" : "" ?>>Chưa xác thực</option>
    </select>

    <label>Loại xác thực:</label>
    <select name="loai_xacthuc" class="border px-2 py-1 mb-2 w-full">
        <option value="email" <?= $user['loai_xacthuc']=="email" ? "selected" : "" ?>>Email</option>
        <option value="sdt" <?= $user['loai_xacthuc']=="sdt" ? "selected" : "" ?>>SĐT</option>
    </select>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Lưu</button>
</form>
