<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "config.php";

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);

$user = $_SESSION['user'] ?? null;
?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="contact-container">
    <!-- Thông tin homestay -->
    <div class="contact-info">
        <h3>📍 Nhà Của Gió Homestay</h3>
        <div class="info-item"><i class="icon">🏠</i> 143 Nguyễn Lương Bằng, Liên Chiểu, TP.Đà Nẵng</div>
        <div class="info-item"><i class="icon">✉️</i> <a href="mailto:nhacuagio@gmail.com">nhacuagio@gmail.com</a></div>
        <div class="info-item"><i class="icon">☎️</i> <a href="tel:0909123456">0909 123 456</a></div>
        <div class="info-item"><i class="icon">⏰</i> Hỗ trợ 24/7 – Phản hồi trong vòng 2 giờ</div>
    </div>

    <!-- Form liên hệ -->
    <div class="contact-card">
        <h2>📞 Liên hệ với chúng tôi</h2>
        <p class="subtitle">Chúng tôi luôn sẵn sàng hỗ trợ bạn!</p>

        <?php if ($success): ?>
            <div class="alert success">
                <span>✓</span> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <span>✕</span> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/quanlyhomestay/home.php?page=lienhe" class="contact-form">
            <div class="form-grid">
                <div class="input-group">
                    <label>Họ và tên</label>
                    <input type="text" name="tenkhach" value="<?= htmlspecialchars($user['hoten'] ?? '') ?>" required placeholder="Nguyễn Văn A">
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required placeholder="you@example.com">
                </div>

                <div class="input-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="sodienthoai" value="<?= htmlspecialchars($user['sodienthoai'] ?? '') ?>" required placeholder="0909123456">
                </div>

                <div class="input-group full">
                    <label>Tiêu đề</label>
                    <input type="text" name="tieude" required placeholder="Ví dụ: Hỏi về phòng trống ngày 30/12">
                </div>

                <div class="input-group full">
                    <label>Nội dung liên hệ</label>
                    <textarea name="noidung" rows="5" required placeholder="Hãy cho chúng tôi biết bạn cần hỗ trợ gì nhé..."></textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <span>Gửi tin nhắn ngay</span>
                <svg viewBox="0 0 24 24"><path d="M2 21l21-9L2 3v7l15 2-15 2v7z"/></svg>
            </button>
        </form>
    </div>
</div>

<style>
/* ============== TRANG LIÊN HỆ - DESIGN 2025 ============== */
* { box-sizing: border-box; }



.contact-container {
    min-height: calc(100vh - 140px);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 60px 20px;
    gap: 40px;
}

/* Thông tin homestay */
.contact-info {
    width: 100%;
    max-width: 900px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 32px 40px;
    border-radius: 20px;
    box-shadow: 0 15px 45px rgba(0,0,0,0.08);
    text-align: center;
    border: 1px solid rgba(255,255,255,0.3);
}

.contact-info h3 {
    font-size: 28px;
    margin: 0 0 24px;
    color: #1e293b;
    font-weight: 700;
}

.info-item {
    font-size: 17px;
    margin: 16px 0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.info-item a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}

.info-item a:hover { text-decoration: underline; }

.icon { font-size: 22px; }

/* Card form chính */
.contact-card {
    width: 100%;
    max-width: 620px;
    background: #ffffff;
    padding: 48px 50px;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.12);
    position: relative;
    overflow: hidden;
}

.contact-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 6px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
}

.contact-card h2 {
    text-align: center;
    font-size: 30px;
    margin: 0 0 8px;
    color: #1e293b;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 32px;
    font-size: 16px;
}

/* Alert */
.alert {
    padding: 14px 20px;
    border-radius: 12px;
    margin-bottom: 24px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.4s ease;
}

.alert.success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.alert.error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.alert span { font-size: 20px; }

/* Form grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.full { grid-column: 1 / -1; }

.input-group {
    position: relative;
}

.input-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #374151;
    font-size: 15px;
}

.input-group input,
.input-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #fafafa;
}

.input-group input:focus,
.input-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
}

.input-group textarea { resize: vertical; min-height: 120px; }

/* Nút gửi */
.submit-btn {
    margin-top: 10px;
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    border-radius: 16px;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(59,130,246,0.3);
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(59,130,246,0.4);
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
}

.submit-btn svg {
    width: 20px;
    height: 20px;
    fill: white;
}

/* Animation */
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 768px) {
    .form-grid { grid-template-columns: 1fr; }
    .contact-card { padding: 40px 30px; }
    .contact-info { padding: 28px 24px; }
    .contact-container { padding: 40px 15px; }
}

@media (max-width: 480px) {
    .contact-card { padding: 32px 20px; }
    .contact-info h3 { font-size: 24px; }
}
</style>