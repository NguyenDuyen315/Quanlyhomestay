<?php
$res = $conn->query("
    SELECT * FROM lienhe
    ORDER BY malienhe DESC
");
?>

<h2>📨 Liên hệ từ khách hàng</h2>

<table class="admin-table">
    <tr>
        <th>Mã</th>
        <th>Tên</th>
        <th>Email</th>
        <th>Tiêu đề</th>
        <th>Hành động</th>
    </tr>

    <?php while ($row = $res->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['malienhe']) ?></td>
        <td><?= htmlspecialchars($row['tenkhach']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['tieude']) ?></td>
        <td>
            <a class="btn-sm"
               href="dashboard.php?page=lienhe&act=chitiet&id=<?= urlencode($row['malienhe']) ?>">
               Xem
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<style>
    /* ======================
   ADMIN TABLE – LIÊN HỆ
====================== */
/* ======================
   ADMIN TABLE – GRAY STYLE
====================== */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    font-size: 14px;
    color: #333;
}

/* Header */
.admin-table th {
    background: #eee;      /* xám nhạt */
    color: #374151;           /* xám đậm chữ */
    padding: 12px 14px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 1px solid #e5e7eb;
}

/* Cell */
.admin-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
}

/* Zebra rows */
.admin-table tr:nth-child(even) td {
    background: #fafafa;
}

/* Hover */
.admin-table tr:hover td {
    background: #f1f5f9;
}

/* Button nhỏ */
.btn-sm {
    display: inline-block;
    padding: 6px 14px;
    background: #9ca3af;     /* xám trung */
    color: #fff;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: 0.25s;
}

.btn-sm:hover {
    background: #6b7280;     /* xám đậm */
}

/* Cột hành động */
.admin-table td:last-child {
    text-align: center;
    white-space: nowrap;
}

</style>