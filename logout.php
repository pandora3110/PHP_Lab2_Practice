<?php
session_start(); // Phải gọi session_start() trước khi muốn hủy nó

// 1. Xóa tất cả các biến session
session_unset();

// 2. Hủy hoàn toàn session trên máy chủ
session_destroy();

// 3. Chuyển hướng người dùng về trang login
header("Location: login.php");
exit();
?>