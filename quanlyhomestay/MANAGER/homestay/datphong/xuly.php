<?php
require_once "check_login.php";
include "../config.php";

if (!isset($_GET['id'], $_GET['tt'])) {
    header("Location: /quanlyhomestay/dashboard.php?page=datphong&msg=error");
    exit;
}

$id = $_GET['id']; // mã đặt phòng
$tt = $_GET['tt'];

if ($tt === 'nhanphong') {
    // 1. Cập nhật trạng thái đặt phòng
    $stmt = $conn->prepare("UPDATE datphong SET trangthai='dang_o' WHERE madatphong=?");
    $stmt->bind_param("s", $id);
    $stmt->execute();

    // 2. Kiểm tra xem đã có thanh toán chưa
    $check = $conn->prepare("SELECT * FROM thanhtoan WHERE madatphong=?");
    $check->bind_param("s", $id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows === 0) {
        // Lấy tổng tiền của đặt phòng
        $stmt2 = $conn->prepare("SELECT tongtien FROM datphong WHERE madatphong=?");
        $stmt2->bind_param("s", $id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $row = $result2->fetch_assoc();
        $tongtien = $row['tongtien'];

        // Tạo mã thanh toán tự động
        $mathanhtoan = 'TT'.time(); // có thể dùng UUID
        $ngaythanhtoan = date('Y-m-d H:i:s');

        // 3. Thêm bản ghi thanh toán tiền mặt với trạng thái dathanhtoan
        $stmt3 = $conn->prepare("
            INSERT INTO thanhtoan 
            (mathanhtoan, madatphong, maphuongthuc, sotien, ngaythanhtoan, trangthai, magiaodich, ghichu, ngaytao) 
            VALUES (?, ?, 'cash', ?, ?, 'dathanhtoan', NULL, 'Thanh toán nhận phòng', NOW())
        ");
        $stmt3->bind_param("ssds", $mathanhtoan, $id, $tongtien, $ngaythanhtoan);
        $stmt3->execute();
    } else {
        // Nếu đã có bản ghi thanh toán rồi, cập nhật trạng thái thanh toán sang dathanhtoan
        $stmt4 = $conn->prepare("UPDATE thanhtoan SET trangthai='dathanhtoan', ngaythanhtoan=NOW() WHERE madatphong=?");
        $stmt4->bind_param("s", $id);
        $stmt4->execute();
    }
}

elseif ($tt === 'traphong') {
    // Chỉ cập nhật trạng thái hoàn thành
    $stmt = $conn->prepare("UPDATE datphong SET trangthai='hoanthanh' WHERE madatphong=?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
} else {
    header("Location: /quanlyhomestay/dashboard.php?page=datphong&msg=error");
    exit;
}

// Redirect về danh sách sau khi cập nhật
header("Location: dashboard.php?page=datphong&msg=updated");
exit;
