<?php
include "../config.php";

$manguoidung = $_GET['manguoidung'] ?? '';
if($manguoidung){
    $stmt = $conn->prepare("DELETE FROM nguoidung WHERE manguoidung=?");
    $stmt->bind_param("s", $manguoidung);
    $stmt->execute();
}

header("Location: dashboard.php?page=chucoso");
exit;
