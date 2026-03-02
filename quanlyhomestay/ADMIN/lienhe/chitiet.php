<?php
if (!isset($_GET['id'])) {
    echo "<p>❌ Không tìm thấy liên hệ</p>";
    return;
}

$id = $_GET['id']; // malienhe là STRING (LHxxxx)

$stmt = $conn->prepare("SELECT * FROM lienhe WHERE malienhe = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    echo "<p>❌ Liên hệ không tồn tại</p>";
    return;
}

$row = $res->fetch_assoc();
?>

<h2>📨 Chi tiết liên hệ</h2>

<div class="contact-box">
    <p><strong>Mã liên hệ:</strong> <?= htmlspecialchars($row['malienhe']) ?></p>
    <p><strong>Tên khách:</strong> <?= htmlspecialchars($row['tenkhach']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
    <p><strong>Số điện thoại:</strong>
        <?= htmlspecialchars($row['sodienthoai'] ?? 'Chưa cung cấp') ?>
    </p>
    <p><strong>Tiêu đề:</strong> <?= htmlspecialchars($row['tieude']) ?></p>

    <p><strong>Nội dung:</strong></p>
    <div class="contact-content">
        <?= nl2br(htmlspecialchars($row['noidung'])) ?>
    </div>

    <a href="dashboard.php?page=lienhe" class="btn-back">⬅ Quay lại</a>
</div>

<style>
/* nút xem */
.btn-sm {
    padding: 6px 12px;
    background: #eee;
    color: #333;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
}
.btn-sm:hover {
    background: #ddd;
}

/* trang chi tiết liên hệ */
.contact-box {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 10px;
    max-width: 700px;
}

.contact-content {
    background: #eee;
    padding: 12px;
    border-radius: 6px;
    margin-top: 8px;
    white-space: pre-line;
}

.btn-back {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 14px;
    background: #333;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
}
</style>
