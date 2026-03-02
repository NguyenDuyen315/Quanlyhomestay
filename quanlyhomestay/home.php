<?php
session_start();
include "config.php";

/* ===== DATA ===== */
$homestays = [];
$res = $conn->query("SELECT * FROM homestay WHERE trangthai='hoatdong'");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $homestays[] = $row;
    }
}

$page = $_GET['page'] ?? 'home';


?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhà Của Gió</title>

    <link rel="stylesheet" href="css/ho.css">
    <link rel="stylesheet" href="css/xulyy.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="home-page">

<!-- NAVBAR -->
<?php include "layout/navbar.php"; ?>


<!-- HEADER -->
<!-- HEADER chỉ hiển thị ở trang home -->
<?php if ($page === 'home') include "layout/header.php"; ?>


<!-- CONTENT -->
<main class="main-content">



<?php
switch ($page) {
    case 'home':
        include "pages/home_content.php";
        break;

    case 'chitiethomestay':
        include "pages/chitiethomestay.php";
        break;
    case 'chonngay':
        include "pages/chonngay.php";
        break;
    case 'lichsudatphong':
        include "pages/lichsudatphong.php";
        break;
    case 'lienhe':

        // nếu submit form thì xử lý trước
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            include "pages/lienhe_xuly.php";
        }

        // luôn luôn hiển thị form
        include "pages/lienhe.php";
        break;

    case 'huydatphong':
        include "pages/huydatphong.php";
        break;
    case 'ct_datphong':
        include "pages/ct_datphong.php";
        break;
    case 'xuly_datphong':
        include "pages/xuly_datphong.php";
        break;

    case 'xulydatphong':
        include "pages/xulydatphong.php";
        break;
    case 'chitietphong':
        include "pages/chitietphong.php";
        break;
    
    case 'timkiem':
        include "pages/timkiem.php";
        break;
        case 'profile':
            include "pages/profile.php";
            break;
        
        
    default:
        echo "<h2 style='text-align:center'>Trang không tồn tại</h2>";
}
?>
</main>

<!-- FOOTER -->
<?php include "layout/footer.php"; ?>



<!-- SCRIPT -->

<?php include "login.php"; ?>
<?php include "register.php"; ?>
<script src="css/xuly.js"></script>

</body>

</html>
