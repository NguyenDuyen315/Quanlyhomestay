<?php
// admin/nguoidung/danhsachnguoidung.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

// include config (từ admin/nguoidung => lên 2 cấp)
include __DIR__ . "/../../config.php";

// --- Xử lý khóa / mở tài khoản ---
// (dùng manguoidung trong querystring)
if (isset($_GET['act']) && isset($_GET['manguoidung'])) {
    $id  = $_GET['manguoidung'];
    $act = ($_GET['act'] == 'khoa') ? 'khoa' : 'hoatdong';

    $stmt = $conn->prepare("UPDATE nguoidung SET trangthai=? WHERE manguoidung=?");
    $stmt->bind_param("ss", $act, $id);
    $stmt->execute();

    // chuyển về chính file này (đường dẫn tuyệt đối đảm bảo không bị include sai)
    header("Location: /quanlyhomestay/admin/dashboard.php?page=nguoidung");

    exit;
}

// --- Lấy danh sách khách hàng (vai trò capdo NULL) ---
$sql = "SELECT u.manguoidung, u.hoten, u.email, u.sodienthoai, u.diachi, u.trangthai,
               u.daxacthuc, u.loai_xacthuc,
               v.tenvaitro
        FROM nguoidung u
        JOIN vaitro v ON u.mavaitro = v.mavaitro
        WHERE v.capdo IS NULL
        ORDER BY u.ngaytao DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Danh sách khách hàng</title>
<style>
/* Ít style để nhìn rõ - bạn có thể dùng class CSS của project */
.table { width:100%; border-collapse:collapse; }
.table th, .table td { border:1px solid #ddd; padding:8px; }
.table th { background:#f3f3f3; }
.btn { padding:6px 10px; color:#fff; border-radius:4px; text-decoration:none; }
.btn-red { background:#e3342f; }
.btn-green { background:#38c172; }
</style>
</head>
<body>

<h2 class="text-xl font-bold mb-4">Danh sách người dùng</h2>

<table class="table" cellpadding="6">
    <thead>
        <tr>
            <th>Họ tên</th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Vai trò</th>
            <th>Xác thực</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['hoten']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['sodienthoai']) ?></td>
                <td><?= htmlspecialchars($row['diachi']) ?></td>
                <td><?= htmlspecialchars($row['tenvaitro']) ?></td>
                <td>
                    <?= $row['daxacthuc'] == 1
                        ? "<span style='color:green;font-weight:600;'>Đã xác thực</span>"
                        : "<span style='color:red;'>Chưa</span>" ?>
                </td>
                <td>
                    <?= $row['trangthai'] == 'hoatdong'
                        ? "<span style='color:green;font-weight:600;'>Hoạt động</span>"
                        : "<span style='color:red;font-weight:600;'>Khoá</span>" ?>
                </td>
                <td>
                    <?php if ($row['trangthai'] == 'hoatdong'): ?>
                        <a class="btn btn-red" 
                           href="/quanlyhomestay/admin/nguoidung/danhsachnguoidung.php?act=khoa&manguoidung=<?= urlencode($row['manguoidung']) ?>">
                           Khoá
                        </a>
                    <?php else: ?>
                        <a class="btn btn-green"
                           href="/quanlyhomestay/admin/nguoidung/danhsachnguoidung.php?act=hoatdong&manguoidung=<?= urlencode($row['manguoidung']) ?>">
                           Mở
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="8" style="text-align:center; color:#777; padding:16px;">
                Chưa có khách hàng nào
            </td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>

<?php
// optional: free result / close connection
if ($result) $result->free();
$conn->close();
?>
