<?php
session_start();

// Xóa toàn bộ session đăng nhập
session_unset();   // xóa biến session
session_destroy(); // hủy session

// Chuyển về trang chủ
header("Location: home.php");
exit;
