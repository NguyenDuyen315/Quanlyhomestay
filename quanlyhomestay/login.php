<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!-- LOGIN MODAL -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('loginModal')">&times;</span>
        <h2>Đăng nhập</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="matkhau" placeholder="Mật khẩu" required>
            <button type="submit" name="login">Đăng nhập</button>
        </form>

        <div class="switch-form">
            Chưa có tài khoản?
            <a href="javascript:void(0)" class="switch-to-register">Đăng ký ngay</a>
        </div>
    </div>
</div>

<!-- CSS -->
<style>
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
}

.modal.show {
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: #fff;
    width: 360px;
    padding: 25px;
    border-radius: 8px;
    position: relative;
}

.modal-content h2 {
    margin-bottom: 15px;
}

.modal-content input {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
}

.modal-content button {
    width: 100%;
    padding: 10px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 22px;
    cursor: pointer;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 8px;
    margin-bottom: 10px;
    border-radius: 4px;
}
</style>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    // mở login modal
    document.querySelectorAll(".login-trigger").forEach(btn => {
        btn.addEventListener("click", function () {
            document.getElementById("loginModal").classList.add("show");
        });
    });

});

// đóng modal
function closeModal(id) {
    document.getElementById(id).classList.remove("show");
}

// click ra ngoài là đóng
window.addEventListener("click", function (e) {
    const modal = document.getElementById("loginModal");
    if (e.target === modal) {
        modal.classList.remove("show");
    }
});
</script>

<?php if (isset($_GET['login'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("loginModal").classList.add("show");
});
</script>
<?php endif; ?>
