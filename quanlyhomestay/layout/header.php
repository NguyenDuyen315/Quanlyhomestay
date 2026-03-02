<?php
// Ngày hôm nay, định dạng Y-m-d
$today = date('Y-m-d');
?>
<header>
    <video autoplay muted loop playsinline id="hero-video">
        <source src="https://cdn.coverr.co/videos/coverr-aerial-view-of-a-beach-8258/1080p.mp4" type="video/mp4">
    </video>

    <div class="overlay"></div>

    <div class="hero-content">
        <h1>Chill cùng homestay của Gió</h1>
        <p>Hơn 20 homestay & villa khắp Việt Nam – cùng một chủ, chuẩn 5 sao</p>

        <form class="search-box" method="GET" action="home.php">
            <input type="hidden" name="page" value="timkiem">

            <input type="text" name="diadiem" placeholder="📍 Đà Lạt, Hội An..." required>

            <!-- Khóa ngày đã qua -->
            <input type="date" name="ngaynhan" min="<?= $today ?>" required>
            <input type="date" name="ngaytra" min="<?= $today ?>" required>

            <select name="khach">
                <option value="2">2 khách</option>
                <option value="4">4 khách</option>
                <option value="6">6 khách</option>
                <option value="8">8+ khách</option>
            </select>

            <button><i class="fas fa-search"></i> Tìm ngay</button>
        </form>
    </div>
</header>
