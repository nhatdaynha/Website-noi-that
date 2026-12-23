<?php
// CONTROLLER ADMIN: dangnhap.php (Đăng nhập / Đăng xuất Admin)
$khachhangModel = new khachhang();
$act = $_GET['act'] ?? 'login';

if ($act === 'logout') {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_name']);
    unset($_SESSION['admin_email']);
    header('Location: index.php?action=dangnhap');
    exit();
}

if ($act === 'login_action') {
    $email = trim($_POST['email'] ?? '');
    $mat_khau = trim($_POST['mat_khau'] ?? '');

    $result = $khachhangModel->dangNhapAdmin($email, $mat_khau);

    if ($result['status']) {
        header('Location: index.php?action=dashboard');
        exit();
    } else {
        $error_msg = $result['message'];
        include 'View/dangnhap.php';
        return;
    }
}

// Mặc định: Hiển thị trang đăng nhập
include 'View/dangnhap.php';
?>
