<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../home.php");
    exit;
}
$user = $_SESSION['user'];

// 🔒 CHỈ SYS (SUPER) ĐƯỢC VÀO
if ($user['capdo'] !== 'super') {
    die("Bạn không có quyền truy cập trang quản trị hệ thống");
}

include "../config.php";
?>

<?php include "layout/header.php"; ?>
<?php include "layout/sidebar.php"; ?>

<div class="flex-1 overflow-y-auto p-6">

<?php
$page = $_GET['page'] ?? 'home';
$act  = $_GET['act'] ?? '';

if ($page === 'home') {
    // Nếu không có ?page, load luôn tổng quan
    include "home_content.php";
} else {
    // Các page khác vẫn giữ nguyên switch-case
    switch($page){
        case 'coso':
            switch($act){
                case 'them': include "homestay/them.php"; break;
                case 'sua': include "homestay/sua.php"; break;
                case 'xoa': include "homestay/xoa.php"; break;
                case 'xuly': include "homestay/xuly.php"; break;
                case 'chitiet_homestay': include "homestay/chitiet_homestay.php"; break;
                default: include "homestay/danhsach.php";
            }
            break;

        case 'quanlyphong':
            switch($act){
                case 'them': include "homestay/quanlyphong/them.php"; break;
                case 'sua': include "homestay/quanlyphong/sua.php"; break;
                case 'xoa': include "homestay/quanlyphong/xoa.php"; break;
                case 'xuly': include "homestay/quanlyphong/xuly.php"; break;
                case 'danhsachphong': include "homestay/quanlyphong/danhsachphong.php"; break;
                case 'chitiet_phong': include "homestay/quanlyphong/chitiet_phong.php"; break;
                default: include "homestay/quanlyphong/danhsachphong.php";
            }
            break;

        case 'quanlytiennghi': include "homestay/quanlytiennghi/danhsach_tiennghi.php"; break;
        // case 'quanlydanhgia': include "homestay/quanlydanhgia/danhsachdanhgia.php"; break;

        case 'quanlydatphong':
            switch($act){
                case 'danhsachdatphong': include "homestay/quanlydatphong/danhsachdatphong.php"; break;
                case 'chitiet_datphong': include "homestay/quanlydatphong/chitiet_datphong.php"; break;
                default: include "homestay/quanlydatphong/danhsachdatphong.php";
            }
            break;

        case 'quanlydoanhthu':
            include "homestay/quanlydoanhthu/thongke.php"; break;

        case 'chucoso':
            switch($act){
                case 'them': include "chucoso/them.php"; break;
                case 'sua': include "chucoso/sua.php"; break;
                case 'xoa': include "chucoso/xoa.php"; break;
                case 'xuly': include "chucoso/xuly.php"; break;
                default: include "chucoso/danhsachchucoso.php";
            }
            break;

        case 'nguoidung':
            switch($act){
                case 'xuly_khoa': include "nguoidung/xuly_khoa.php"; break;
                default: include "nguoidung/danhsachnguoidung.php";
            }
            break;

        case 'tiennghi':
            switch($act){
                case 'xuly_tiennghi': include "tiennghi/xuly_tiennghi.php"; break;
                default: include "tiennghi/danhsachtiennghi.php";
            }
            break;

        case 'doanhthu':
            switch($act){
                case 'doanhthu_doanhthutong': include "doanhthu/doanhthu_tong.php"; break;
                default: include "doanhthu/doanhthu_tong.php";
            }
            break;

        case 'lienhe':
            switch($act){
                case 'lienhekh': include "lienhe/lienhekh.php"; break;
                case 'chitiet': include "lienhe/chitiet.php"; break;
                default: include "lienhe/lienhekh.php";
            }
            break;

        default:
            include "home_content.php"; // fallback: load tổng quan nếu page không hợp lệ
    }
}
?>

</div>

<?php include "layout/footer.php"; ?>
