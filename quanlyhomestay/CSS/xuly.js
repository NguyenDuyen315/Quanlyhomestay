document.addEventListener('DOMContentLoaded', function () {
    console.log('xuly.js loaded');

    // Lấy modal
    const loginModal    = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');

    // Bắt sự kiện click toàn trang (event delegation)
    document.addEventListener('click', function (e) {

        /* ======================
           MỞ LOGIN MODAL
        ====================== */
        if (e.target.closest('.login-trigger')) {
            e.preventDefault();
            if (loginModal) loginModal.classList.add('active');
        }

        /* ======================
           MỞ REGISTER MODAL
        ====================== */
        if (e.target.closest('.register-trigger')) {
            e.preventDefault();
            if (registerModal) registerModal.classList.add('active');
        }

        /* ======================
           ĐÓNG MODAL (nút X)
        ====================== */
        if (e.target.classList.contains('close')) {
            document.querySelectorAll('.modal').forEach(modal => {
                modal.classList.remove('active');
            });
        }

        /* ======================
           CLICK NỀN ĐEN → ĐÓNG
        ====================== */
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('active');
        }

        /* ======================
           CHUYỂN LOGIN ↔ REGISTER
        ====================== */
        if (e.target.classList.contains('switch-to-login')) {
            e.preventDefault();
            if (registerModal) registerModal.classList.remove('active');
            if (loginModal) loginModal.classList.add('active');
        }

        if (e.target.classList.contains('switch-to-register')) {
            e.preventDefault();
            if (loginModal) loginModal.classList.remove('active');
            if (registerModal) registerModal.classList.add('active');
        }
    });
});
