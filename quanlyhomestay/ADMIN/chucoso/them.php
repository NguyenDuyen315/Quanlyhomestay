<?php
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
include "../config.php";

// Lấy danh sách vai trò
$roles = $conn->query("SELECT * FROM vaitro WHERE capdo IN ('quanly', 'nhanvien') ORDER BY capdo ASC");

?>

<h2 class="text-2xl font-bold mb-4">Thêm người dùng</h2>

<form method="POST" action="dashboard.php?page=chucoso&act=xuly">
    <input type="hidden" name="act" value="them">

    <label>Họ tên:</label>
    <input type="text" name="hoten" required class="border px-2 py-1 mb-2 w-full">

    <label>Email:</label>
    <input type="email" name="email" required class="border px-2 py-1 mb-2 w-full">

    <label>Mật khẩu:</label>
    <input type="password" name="matkhau" required class="border px-2 py-1 mb-2 w-full">

    <label>SĐT:</label>
    <input type="text" name="sodienthoai" class="border px-2 py-1 mb-2 w-full">

    <label>Địa chỉ:</label>
    <input type="text" name="diachi" class="border px-2 py-1 mb-2 w-full">

    <label>Vai trò:</label>
    <select name="mavaitro" required class="border px-2 py-1 mb-2 w-full">
        <?php while($r = $roles->fetch_assoc()): ?>
        <option value="<?= $r['mavaitro'] ?>"><?= htmlspecialchars($r['tenvaitro']) ?> (<?= $r['capdo'] ?>)</option>
        <?php endwhile; ?>
    </select>

    <label>Trạng thái:</label>
    <select name="trangthai" class="border px-2 py-1 mb-2 w-full">
        <option value="1">Kích hoạt</option>
        <option value="0">Khóa</option>
    </select>

    <label>Xác thực:</label>
    <select name="daxacthuc" class="border px-2 py-1 mb-2 w-full">
        <option value="1">Đã xác thực</option>
        <option value="0">Chưa xác thực</option>
    </select>

    <label>Loại xác thực:</label>
    <select name="loai_xacthuc" class="border px-2 py-1 mb-2 w-full">
        <option value="email">Email</option>
        <option value="sdt">SĐT</option>
    </select>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Lưu</button>
</form>
