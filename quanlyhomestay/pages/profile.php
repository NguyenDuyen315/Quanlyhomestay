<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Vui lòng đăng nhập'); location.href='home.php';</script>";
    exit;
}

$user = $_SESSION['user'];
$manguoidung = $user['manguoidung'];

// Lấy thông tin user
$stmt = $conn->prepare("
    SELECT hoten, email, sodienthoai, diachi
    FROM nguoidung
    WHERE manguoidung=?
");
$stmt->bind_param("s", $manguoidung);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();

// Cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoten = $_POST['hoten'];
    $sodienthoai = $_POST['sodienthoai'];
    $diachi = $_POST['diachi'];

    $stmt = $conn->prepare("
        UPDATE nguoidung
        SET hoten=?, sodienthoai=?, diachi=?
        WHERE manguoidung=?
    ");
    $stmt->bind_param("ssss", $hoten, $sodienthoai, $diachi, $manguoidung);
    $stmt->execute();

    $_SESSION['user']['hoten'] = $hoten;

    echo "<script>alert('Cập nhật thành công'); location.href='home.php?page=profile';</script>";
    exit;
}
?>

<div class="profile-box">
    <h2>👤 Hồ sơ cá nhân</h2>

    <form method="post">
        <label>Họ tên</label>
        <input type="text" name="hoten" value="<?= htmlspecialchars($info['hoten']) ?>" required>

        <label>Email</label>
        <input type="email" value="<?= htmlspecialchars($info['email']) ?>" disabled>

        <label>Số điện thoại</label>
        <input type="text" name="sodienthoai" value="<?= htmlspecialchars($info['sodienthoai']) ?>">

        <label>Địa chỉ</label>
        <textarea name="diachi"><?= htmlspecialchars($info['diachi']) ?></textarea>

        <button type="submit">💾 Lưu</button>
    </form>
</div>

<style>
:root {
    --primary: #64C9B8;
    --primary-dark: #48b8a5;
    --accent: #FFD7E0;
    --dark: #2d4a4e;
    --light: #f8fffe;
    --gray: #e5e7eb;
}

body {
    background: var(--light);
    font-family: 'Segoe UI', sans-serif;
}

.profile-box {
    max-width: 600px;
    margin: 60px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border: 1px solid var(--gray);
}

.profile-box h2 {
    text-align: center;
    margin-bottom: 25px;
    color: var(--dark);
}

.profile-box label {
    font-weight: 600;
    display: block;
    margin-top: 15px;
    color: var(--dark);
}

.profile-box input, 
.profile-box textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border: 1px solid var(--gray);
    border-radius: 8px;
    font-size: 1rem;
    background: #f0fffc;
    color: var(--dark);
}

.profile-box textarea {
    min-height: 80px;
    resize: vertical;
}

.profile-box button {
    margin-top: 25px;
    width: 100%;
    padding: 14px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: bold;
    transition: 0.3s;
}

.profile-box button:hover {
    background: var(--primary-dark);
}

@media (max-width: 768px) {
    .profile-box { padding: 20px; margin: 40px 10px; }
}
</style>
