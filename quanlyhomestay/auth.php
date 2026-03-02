<?php
session_start();
include "config.php";

/* ==============================
   HÀM TẠO MÃ NGƯỜI DÙNG
============================== */
function taoMaNguoiDung($conn) {
    $sql = "SELECT manguoidung FROM nguoidung ORDER BY manguoidung DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $number = intval(substr($row['manguoidung'], 2)) + 1;
        return "ND" . str_pad($number, 2, "0", STR_PAD_LEFT);
    }
    return "ND01";
}

/* ==============================
   ĐĂNG KÝ
============================== */
if (isset($_POST['register'])) {

    $hoten = trim($_POST['hoten']);
    $email = trim($_POST['email']);
    $sodienthoai = $_POST['sodienthoai'];
    $matkhau = $_POST['matkhau'];
    $nhaplai = $_POST['nhaplai_matkhau'];

    if ($matkhau !== $nhaplai) {
        $_SESSION['error'] = "Mật khẩu nhập lại không khớp!";
        header("Location: home.php");
        exit;
    }

    // Kiểm tra email
    $check = $conn->prepare("SELECT email FROM nguoidung WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Email đã tồn tại!";
        header("Location: home.php");
        exit;
    }

    $maND = taoMaNguoiDung($conn);
    $hash = password_hash($matkhau, PASSWORD_DEFAULT);
    $default_role = "KH";

    $stmt = $conn->prepare("
        INSERT INTO nguoidung (manguoidung, hoten, email, sodienthoai, matkhau, mavaitro)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssss", $maND, $hoten, $email, $sodienthoai, $hash, $default_role);
    $stmt->execute();

    $_SESSION['success'] = "Đăng ký thành công!";
    header("Location: home.php");
    exit;
}

/* ==============================
   ĐĂNG NHẬP
============================== */
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $matkhau = $_POST['matkhau'];

    // 👉 LẤY THÊM maHomestay nếu là quản lý
    $stmt = $conn->prepare("
        SELECT 
            u.*, 
            v.capdo,
            h.mahomestay
        FROM nguoidung u
        LEFT JOIN vaitro v ON u.mavaitro = v.mavaitro
        LEFT JOIN homestay h ON h.machu = u.manguoidung
        WHERE u.email = ?
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['error'] = "Email không tồn tại!";
        header("Location: home.php");
        exit;
    }

    $user = $result->fetch_assoc();

    // Kiểm tra mật khẩu
    if (!password_verify($matkhau, $user['matkhau'])) {
        $_SESSION['error'] = "Sai mật khẩu!";
        header("Location: home.php");
        exit;
    }

    // Kiểm tra trạng thái
    if ($user['trangthai'] === 'khoa') {
        $_SESSION['error'] = "Tài khoản đã bị khóa!";
        header("Location: home.php");
        exit;
    }

    /* ==============================
       LƯU SESSION
    ============================== */
    $_SESSION['user'] = [
        "manguoidung" => $user['manguoidung'],
        "hoten"       => $user['hoten'],
        "email"       => $user['email'],
        "mavaitro"    => $user['mavaitro'],   // ← BẮT BUỘC
        "capdo"       => $user['capdo'],       // super | quanly | nhanvien
        "mahomestay"  => $user['mahomestay'] ?? null
    ];
    

    /* ==============================
       CHẶN QUẢN LÝ CHƯA CÓ CƠ SỞ
    ============================== */
    if ($user['capdo'] === 'quanly' && empty($user['mahomestay'])) {
        session_destroy();
        die("Tài khoản quản lý chưa được gán cơ sở homestay!");
    }

    /* ==============================
       CHUYỂN TRANG THEO VAI TRÒ
    ============================== */
    if ($user['capdo'] === "super") {
        header("Location: admin/dashboard.php");
        exit;
    }

    if ($user['capdo'] === "quanly") {
        header("Location: manager/dashboard.php");
        exit;
    }

    if ($user['capdo'] === "nhanvien") {
        header("Location: staff/staff_dashboard.php");
        exit;
    }

    // Khách hàng
    header("Location: home.php");
    exit;
}

/* ==============================
   KHÔNG CÓ REQUEST
============================== */
header("Location: home.php");
exit;
