<?php
if (session_status() === PHP_SESSION_NONE) session_start();

?>

<nav class="navbar" id="navbar">
    <div class="logo">Nhà Của Gió</div>

    <div class="nav-links">
        <a href="home.php">Trang chủ</a>
        <a href="home.php?page=lienhe">Liên hệ</a>
        
        



        <?php if (isset($_SESSION['user'])): ?>
            <div class="user-menu">
                <img src="https://i.pravatar.cc/150?u=<?= $_SESSION['user']['manguoidung'] ?>" alt="Avatar">
                <span><?= htmlspecialchars($_SESSION['user']['hoten']) ?></span>
                <div class="dropdown">
                    <a href="home.php?page=profile">Hồ sơ</a>
                    <a href="home.php?page=lichsudatphong">Lịch sử đặt phòng</a>
                    <a href="logout.php">Đăng xuất</a>
                </div>
            </div>

        <?php else: ?>
            <div class="auth-buttons">
    <a href="javascript:void(0)" class="login-trigger">Đăng nhập</a>
    <a href="javascript:void(0)" class="register-trigger signup-btn">Đăng ký</a>
</div>

        <?php endif; ?>
    </div>
</nav>
