<?php
// CONTROLLER: forget.php (Xử lý quên mật khẩu & khôi phục)
$khachhangModel = new khachhang();
$act = $_GET['act'] ?? 'forget';

if ($act === 'forget_action') {
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        $error_msg = 'Vui lòng nhập địa chỉ email!';
        include 'View/forgetpassword.php';
        return;
    }

    if ($khachhangModel->kiemTraEmail($email)) {
        // Tạo token hoặc chuyển ngay tới trang đặt mật khẩu mới
        header('Location: index.php?action=forget&act=reset&email=' . urlencode($email));
        exit();
    } else {
        $error_msg = 'Email này không tồn tại trong hệ thống Mộc Cổ Xưa!';
        include 'View/forgetpassword.php';
        return;
    }
}

if ($act === 'reset') {
    include 'View/resetpw.php';
    return;
}

if ($act === 'reset_action') {
    $email = trim($_POST['email'] ?? '');
    $mat_khau_moi = trim($_POST['mat_khau_moi'] ?? '');
    $xac_nhan = trim($_POST['xac_nhan_mat_khau'] ?? '');

    if (empty($mat_khau_moi) || strlen($mat_khau_moi) < 6) {
        $error_msg = 'Mật khẩu mới phải có tối thiểu 6 ký tự!';
        include 'View/resetpw.php';
        return;
    }

    if ($mat_khau_moi !== $xac_nhan) {
        $error_msg = 'Xác nhận mật khẩu mới không trùng khớp!';
        include 'View/resetpw.php';
        return;
    }

    $khachhangModel->capNhatMatKhau($email, $mat_khau_moi);
    header('Location: index.php?action=login');
    exit();
}

include 'View/forgetpassword.php';
?>
