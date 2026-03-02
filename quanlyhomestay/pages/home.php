<nav class="navbar" id="navbar">
    <div class="logo">Nhà Của Gió</div>

    <div class="nav-links">
        <a href="home.php">Trang chủ</a>
        <a href="#">Các cơ sở</a>
        <a href="#">Ưu đãi</a>
        <a href="#">Blog</a>
        <a href="#">Liên hệ</a>

        <!-- GIỎ ĐẶT PHÒNG -->
        <?php
        $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
        ?>
        <a href="pages/cart.php" class="cart-link">
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="cart-count"><?= $cartCount ?></span>
        </a>
        
        <?php if (isset($_SESSION['user'])): ?>
            <div class="user-menu">
                <img src="https://i.pravatar.cc/150?u=<?= $_SESSION['user']['manguoidung'] ?>"
                     class="user-avatar">
                <span>Xin chào, <?= htmlspecialchars($_SESSION['user']['hoten']) ?></span>
                <div class="dropdown">
                    <a href="profile.php">Hồ sơ cá nhân</a>
                    <a href="mybookings.php">Đơn đặt phòng</a>
                    <a href="logout.php">Đăng xuất</a>
                </div>
            </div>
        <?php else: ?>
            <div class="auth-buttons">
            <a href="login.php" class="login-trigger">Đăng nhập</a>
            <a href="register.php" class="register-trigger signup-btn">Đăng ký</a>

            </div>
        <?php endif; ?>
    </div>
</nav>
