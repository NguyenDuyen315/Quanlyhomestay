<?php
require_once "check_login.php";
include "../config.php";

$mahomestay = $_SESSION['user']['mahomestay'];

$stmt = $conn->prepare("
    SELECT * FROM homestay
    WHERE mahomestay = ?
");
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$homestay = $stmt->get_result()->fetch_assoc();
?>

<h3>Thông tin cơ sở</h3>
<p>Tên: <?= $homestay['tenhomestay'] ?></p>
<p>Địa chỉ: <?= $homestay['diachi'] ?></p>
