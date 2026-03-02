<section class="locations">
    <h2 class="section-title">Các cơ sở của chúng tôi</h2>
    <p class="section-subtitle">Cùng một chủ – cùng tiêu chuẩn dịch vụ cao cấp</p>

    <div class="grid">
        <?php foreach ($homestays as $hs): ?>
        <div class="card">
            <img src="/quanlyhomestay/uploads/homestay/<?= htmlspecialchars($hs['hinhanh']) ?>">

            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($hs['tenhomestay']) ?></h3>
                <p class="card-text"><?= htmlspecialchars($hs['mota']) ?></p>

                <div class="price">
                    <?= isset($hs['giamoidem']) ? 'Từ '.number_format($hs['giamoidem']).'đ / đêm' : '' ?>
                </div>

                <a href="home.php?page=chitiethomestay&mahomestay=<?= $hs['mahomestay'] ?>" class="btn">
                    Xem chi tiết
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
