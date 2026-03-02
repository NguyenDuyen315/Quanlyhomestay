<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "../config.php";

if (!isset($_SESSION['user'])) die("Chưa đăng nhập!");

$madatphong = $_GET['madatphong'] ?? '';
if ($madatphong == '') die("Thiếu mã");

/* ĐƠN + KHÁCH */
$sql = "
SELECT dp.*, 
       COALESCE(u.hoten, dp.tenkhach) AS hoten,
       u.email, u.sodienthoai
FROM datphong dp
LEFT JOIN nguoidung u ON dp.manguoidung = u.manguoidung
WHERE dp.madatphong = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $madatphong);
$stmt->execute();
$dp = $stmt->get_result()->fetch_assoc();
if (!$dp) die("Không tìm thấy đơn");

/* PHÒNG + HOMESTAY */
$sql2 = "
SELECT 
    h.tenhomestay,
    CONCAT_WS(', ', NULLIF(h.diachi,''), h.thanhpho) AS diachi,
    p.tenphong,
    ct.giatien,
    ct.songay,
    ct.thanhtien
FROM ctdatphong ct
JOIN phong p ON ct.maphong = p.maphong
JOIN homestay h ON p.mahomestay = h.mahomestay
WHERE ct.madatphong = ?
";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $madatphong);
$stmt2->execute();
$rooms = $stmt2->get_result();

$first = $rooms->fetch_assoc();
$tenhomestay = $first['tenhomestay'];
$diachi = $first['diachi'];
$rooms->data_seek(0);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hóa đơn <?= $madatphong ?></title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', "Segoe UI", Arial, sans-serif;
        background: #f8fafc;
        margin: 40px auto;
        max-width: 900px;
        color: #1e293b;
        line-height: 1.6;
    }
    button {
        padding: 12px 24px;
        background: #1e40af;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        margin-bottom: 30px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    button:hover {
        background: #1e3a8a;
    }
    .invoice {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #e2e8f0;
    }
    .logo {
        font-size: 32px;
        font-weight: 700;
        color: #1e40af;
        letter-spacing: 1px;
    }
    .homestay-info {
        text-align: right;
        font-size: 15px;
    }
    .homestay-info b {
        font-size: 18px;
        color: #1e293b;
    }
    .title {
        text-align: center;
        margin: 40px 0 30px;
    }
    .title h2 {
        font-size: 28px;
        margin: 0 0 10px;
        color: #1e293b;
    }
    .title p {
        font-size: 16px;
        margin: 0;
        color: #64748b;
    }
    .meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 40px;
        font-size: 15px;
    }
    .meta div {
        background: #f1f5f9;
        padding: 20px;
        border-radius: 10px;
    }
    .meta b {
        color: #1e293b;
    }
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
        margin-bottom: 30px;
    }
    thead th {
        background: #1e40af;
        color: #fff;
        padding: 15px 12px;
        text-align: left;
        font-weight: 500;
    }
    tbody td {
        background: #f8fafc;
        padding: 15px 12px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    tbody tr td:first-child {
        border-left: 1px solid #e2e8f0;
        border-radius: 8px 0 0 8px;
    }
    tbody tr td:last-child {
        border-right: 1px solid #e2e8f0;
        border-radius: 0 8px 8px 0;
    }
    .total {
        text-align: right;
        font-size: 26px;
        font-weight: 700;
        color: #1e40af;
        margin: 30px 0;
    }
    .footer {
        display: flex;
        justify-content: space-between;
        margin-top: 80px;
        font-size: 15px;
        color: #64748b;
    }
    .sign {
        width: 45%;
        text-align: center;
    }
    .sign .line {
        margin-top: 70px;
        border-top: 1px solid #64748b;
        width: 80%;
        margin-left: auto;
        margin-right: auto;
    }
    .note {
        margin-top: 40px;
        font-size: 14px;
        font-style: italic;
        color: #64748b;
        text-align: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 20px;
    }
    @media print {
        body { background: #fff; margin: 0; }
        button { display: none; }
        .invoice { box-shadow: none; padding: 20px; }
    }
</style>
</head>
<body>

<button onclick="window.print()">🖨 In hóa đơn</button>

<div class="invoice">

    <div class="header">
        <div class="logo">NHÀ CỦA GIÓ</div>
        <div class="homestay-info">
            <b><?= htmlspecialchars($tenhomestay) ?></b><br>
            <?= htmlspecialchars($diachi) ?><br>
            Ngày xuất: <?= date('d/m/Y H:i') ?>
        </div>
    </div>

    <div class="title">
        <h2>HÓA ĐƠN THANH TOÁN</h2>
        <p>Mã đặt phòng: <b><?= $madatphong ?></b></p>
    </div>

    <div class="meta">
        <div>
            <b>Thông tin khách hàng</b><br>
            Họ tên: <?= htmlspecialchars($dp['hoten']) ?><br>
            Email: <?= $dp['email'] ?? '—' ?><br>
            SĐT: <?= $dp['sodienthoai'] ?? '—' ?>
        </div>
        <div>
            <b>Thông tin lưu trú</b><br>
            Nhận phòng: <?= date('d/m/Y', strtotime($dp['ngaynhan'])) ?><br>
            Trả phòng: <?= date('d/m/Y', strtotime($dp['ngaytra'])) ?><br>
            Trạng thái: Đã thanh toán
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Phòng</th>
                <th>Giá / đêm</th>
                <th>Số ngày</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = $rooms->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($r['tenphong']) ?></td>
                <td><?= number_format($r['giatien']) ?> đ</td>
                <td><?= $r['songay'] ?></td>
                <td><?= number_format($r['thanhtien']) ?> đ</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        Tổng cộng: <?= number_format($dp['tongtien']) ?> đ
    </div>

    <div class="footer">
        <div class="sign">
            Khách hàng<br>
            <div class="line"></div>
            (Ký và ghi rõ họ tên)
        </div>
        <div class="sign">
            Đại diện homestay<br>
            <div class="line"></div>
            (Ký và ghi rõ họ tên)
        </div>
    </div>

    <div class="note">
        * Hóa đơn được xuất tự động từ hệ thống quản lý homestay Nhà Của Gió.<br>
        Cảm ơn Quý khách đã tin tưởng và sử dụng dịch vụ!
    </div>

</div>

</body>
</html>