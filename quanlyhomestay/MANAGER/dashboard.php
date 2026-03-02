<?php include "layout/header.php"; ?>

<div class="flex min-h-screen">

    <?php include "layout/sidebar.php"; ?>

    <!-- MAIN CONTENT -->
    <div class="flex-1 overflow-y-auto p-6 bg-gray-100">

        <?php
        $page = $_GET['page'] ?? 'home';
        $act  = $_GET['act'] ?? '';

        switch ($page) {
            case 'home':
                include "home.php";
                break;

            case 'coso':
                switch ($act) {
                    case 'chitiet_homestay':
                        include "homestay/chitiet_homestay.php";
                        break;
                    default:
                        include "homestay/danhsach.php";
                }
                break;

            case 'phong':
                include "homestay/phong/danhsachphong.php";
                break;

            case 'tiennghi':
                // Xử lý submit tiện nghi phòng
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    include "homestay/tiennghi/xuly.php";
                }

                include "homestay/tiennghi/danhsachtiennghi.php";
                break;

            // case 'danhgia':
            //     include "homestay/danhgia/danhsachdanhgia.php";
            //     break;


            case 'datphong':
                if ($act === 'update') {
                    include "homestay/datphong/xuly.php";
                } elseif ($act === 'chitiet') {
                    include "homestay/datphong/chitiet_datphong.php"; // <- đây là file chi tiết
                } else {
                    include "homestay/datphong/danhsachdatphong.php";
                }
                break;
                

            case 'doanhthu':
                include "homestay/doanhthu/thongke.php";
                break;

            default:
                include "home.php";
        }
        ?>

    </div>
</div>

<?php include "layout/footer.php"; ?>
