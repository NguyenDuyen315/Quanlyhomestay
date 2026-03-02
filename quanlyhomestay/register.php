<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>

        <h2>Đăng ký tài khoản</h2>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form action="auth.php" method="POST">
            <input type="text" name="hoten" placeholder="Họ tên" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="tel" name="sodienthoai" placeholder="Số điện thoại">
            <input type="password" name="matkhau" placeholder="Mật khẩu" required minlength="6">
            <input type="password" name="nhaplai_matkhau" placeholder="Nhập lại mật khẩu" required>
            <button type="submit" name="register">Đăng ký</button>
        </form>

        <div class="switch-form">
            Đã có tài khoản?
            <a href="#" class="switch-to-login">Đăng nhập</a>
        </div>
    </div>
</div>
