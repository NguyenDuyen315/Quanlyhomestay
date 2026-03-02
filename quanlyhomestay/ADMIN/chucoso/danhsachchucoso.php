<?php
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");
include "../config.php";

// Lấy danh sách người dùng cùng vai trò
$sql = "SELECT u.manguoidung, u.hoten, u.email, u.sodienthoai, u.diachi, u.trangthai, u.daxacthuc, u.loai_xacthuc, v.tenvaitro, v.capdo
        FROM nguoidung u
        JOIN vaitro v ON u.mavaitro = v.mavaitro
        WHERE v.capdo IN ('super' ,'quanly', 'nhanvien')  -- chỉ lấy quản lý và nhân viên
        ORDER BY u.ngaytao DESC";
$result = $conn->query($sql);


?>

<h2 class="text-2xl font-bold mb-4">Danh sách các chủ cơ sở</h2>

<a href="dashboard.php?page=chucoso&act=them" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 mb-4 inline-block">
    + Thêm người dùng
</a>

<table class="w-full border-collapse border" cellpadding="6">
    <thead class="bg-gray-200">
        <tr>
            <th class="border">Họ tên</th>
            <th class="border">Email</th>
            <th class="border">SĐT</th>
            <th class="border">Địa chỉ</th>
            <th class="border">Vai trò</th>
            <th class="border">Cấp độ</th>
            
            <th class="border">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="hover:bg-gray-100">
            <td><?= htmlspecialchars($row['hoten']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['sodienthoai']) ?></td>
            <td><?= htmlspecialchars($row['diachi']) ?></td>
            <td><?= htmlspecialchars($row['tenvaitro']) ?></td>
            <td><?= htmlspecialchars($row['capdo']) ?></td>
            
            <td>
                <a href="dashboard.php?page=chucoso&act=sua&manguoidung=<?= $row['manguoidung'] ?>" class="text-blue-600 hover:underline">Sửa</a> | 
                <a href="dashboard.php?page=chucoso&act=xoa&manguoidung=<?= $row['manguoidung'] ?>" class="text-red-600 hover:underline"
                   onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
