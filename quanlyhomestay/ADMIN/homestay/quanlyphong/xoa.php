<?php
session_start();
include "../config.php";

$maphong = $_GET['maphong'] ?? '';
$mahomestay = $_GET['mahomestay'] ?? '';

$rs = $conn->query("SELECT hinhanh FROM phong WHERE maphong='$maphong'");
$row = $rs->fetch_assoc();

if ($row && $row['hinhanh']) {
    $path = $_SERVER['DOCUMENT_ROOT']."/quanlyhomestay/uploads/phong/".$row['hinhanh'];
    if (file_exists($path)) unlink($path);
}

$stmt = $conn->prepare("DELETE FROM phong WHERE maphong=?");
$stmt->bind_param("s", $maphong);
$stmt->execute();

header("Location: /quanlyhomestay/admin/dashboard.php?page=quanlyphong&act=danhsachphong&mahomestay=$mahomestay");
