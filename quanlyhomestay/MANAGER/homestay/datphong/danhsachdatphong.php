<?php
require_once "check_login.php";
include "../config.php";

$user = $_SESSION['user'];
$mahomestay = $user['mahomestay'];

/* ===== LẤY DANH SÁCH ĐẶT PHÒNG THEO HOMESTAY ===== */
$sql = "
    SELECT DISTINCT 
        dp.madatphong,
        COALESCE(nd.hoten, dp.tenkhach) AS tenkhach,
        dp.ngaynhan,
        dp.ngaytra,
        dp.tongtien,
        dp.trangthai,
        dp.ngaytao
    FROM datphong dp
    INNER JOIN ctdatphong ct ON dp.madatphong = ct.madatphong
    INNER JOIN phong p ON ct.maphong = p.maphong
    LEFT JOIN nguoidung nd ON dp.manguoidung = nd.manguoidung
    WHERE p.mahomestay = ?
    ORDER BY dp.ngaytao DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mahomestay);
$stmt->execute();
$result = $stmt->get_result();

function payment_label($tt) {
    return match($tt) {
        'cho_thanhtoan' => '<span class="tag cho">Chờ thanh toán</span>',
        'dadat', 'dang_o', 'hoanthanh' => '<span class="tag dathanhtoan">Đã thanh toán</span>',
        'huy' => '<span class="tag gray">Không rõ</span>',
        default => '<span class="tag gray">Không rõ</span>',
    };
}

function status_label($tt) {
    return match($tt) {
        'dadat', 'cho_thanhtoan' => '<span class="tag cho">Chờ nhận phòng</span>',
        'dang_o' => '<span class="tag dang_o">Đang ở</span>',
        'hoanthanh' => '<span class="tag hoanthanh">Hoàn thành</span>',
        'huy' => '<span class="tag huy">Đã hủy</span>',
        default => '<span class="tag gray">Không rõ</span>',
    };
}
?>

<h2 class="text-2xl font-bold mb-3">
    <i class="fas fa-calendar-check"></i> Danh sách đặt phòng
</h2>

<div class="box-table overflow-x-auto">
<table>
    <thead>
        <tr>
            <th>Mã</th>
            <th>Khách</th>
            <th>Nhận</th>
            <th>Trả</th>
            <th class="text-right">Tổng tiền</th>
            <th class="text-center">Thanh toán</th>
            <th class="text-center">Trạng thái đơn</th>
            <th class="text-center">Hành động</th>
            <th>Ngày tạo</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['madatphong']) ?></td>
                    <td><?= htmlspecialchars($row['tenkhach']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['ngaynhan'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['ngaytra'])) ?></td>
                    <td class="text-right"><?= number_format($row['tongtien'],0,',','.') ?> đ</td>
                    <td class="text-center"><?= payment_label($row['trangthai']) ?></td>
                    <td class="text-center"><?= status_label($row['trangthai']) ?></td>
                    <td class="text-center">
                        <a href="dashboard.php?page=datphong&act=chitiet&madatphong=<?= $row['madatphong'] ?>">🔍 Xem</a>

                        <?php if ($row['trangthai'] === 'dadat' || $row['trangthai'] === 'cho_thanhtoan'): ?>
                            <a class="btn btn-green"
                               onclick="return confirm('Xác nhận khách nhận phòng?')"
                               href="dashboard.php?page=datphong&act=update&id=<?= $row['madatphong'] ?>&tt=nhanphong">
                               Nhận phòng
                            </a>

                        <?php elseif ($row['trangthai'] === 'dang_o'): ?>
                            <a class="btn btn-green"
                               onclick="return confirm('Xác nhận hoàn thành đơn?')"
                               href="dashboard.php?page=datphong&act=update&id=<?= $row['madatphong'] ?>&tt=traphong">
                               Hoàn thành
                            </a>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($row['ngaytao'])) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center text-gray-600">Chưa có đơn đặt phòng nào</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
