<?php
session_start();

// Xóa toàn bộ dữ liệu session
$_SESSION = [];

// Hủy session
session_destroy();

// Quay về trang chủ
header("Location: ../index.php");
exit;
?>