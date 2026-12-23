<?php
// CONTROLLER: registration.php (Xử lý đăng ký tài khoản)
$khachhangModel = new khachhang();
$act = $_GET['act'] ?? 'register';

if ($act === 'register_action') {
    $ten_khachhang = trim($_POST['ten_khachhang'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mat_khau = trim($_POST['mat_khau'] ?? '');
    $xac_nhan = trim($_POST['xac_nhan_mat_khau'] ?? '');
    $dien_thoai = trim($_POST['dien_thoai'] ?? '');
    $dia_chi = trim($_POST['dia_chi'] ?? '');

    if (empty($ten_khachhang) || empty($email) || empty($mat_khau)) {
        $error_msg = 'Vui lòng điền đầy đủ các thông tin bắt buộc!';
        include 'View/registration.php';
        return;
    }

    if (strlen($mat_khau) < 6) {
        $error_msg = 'Mật khẩu phải có độ dài tối thiểu từ 6 ký tự!';
        include 'View/registration.php';
        return;
    }

    if ($mat_khau !== $xac_nhan) {
        $error_msg = 'Xác nhận mật khẩu không trùng khớp!';
        include 'View/registration.php';
        return;
    }

    $res = $khachhangModel->dangKy($ten_khachhang, $email, $mat_khau, $dien_thoai, $dia_chi);

    if ($res['status']) {
        header('Location: index.php?action=login&registered=1');
        exit();
    } else {
        $error_msg = $res['message'];
        include 'View/registration.php';
        return;
    }
}

if (isset($_SESSION['user_id'])) {
    header('Location: index.php?action=profile');
    exit();
}

include 'View/registration.php';
?>
