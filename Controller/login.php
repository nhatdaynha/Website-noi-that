<?php
// CONTROLLER: login.php (Xử lý đăng nhập / đăng xuất)
$khachhangModel = new khachhang();
$act = $_GET['act'] ?? 'login';

// Xử lý đăng xuất tài khoản khách hàng
if ($act === 'logout') {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_role']);
    unset($_SESSION['user_phone']);
    unset($_SESSION['user_address']);
    // Xóa sạch giỏ hàng hiển thị ngoài trang khách (Giỏ hàng về 0 sau khi đăng xuất)
    unset($_SESSION['cart']);
    $_SESSION['cart_guest'] = [];
    // GIỮ NGUYÊN PHIÊN ADMIN: Không unset admin_id để Admin2 không bị đăng xuất theo khi đổi tài khoản khách hàng
    header('Location: index.php?action=home');
    exit();
}

// Xử lý submit đăng nhập
if ($act === 'login_action') {
    $email = trim($_POST['email'] ?? '');
    $mat_khau = trim($_POST['mat_khau'] ?? $_POST['password'] ?? '');

    if (empty($email) || empty($mat_khau)) {
        $error = 'Vui lòng nhập đầy đủ email và mật khẩu!';
        include 'View/login.php';
        return;
    }

    $login_result = $khachhangModel->dangNhap($email, $mat_khau);

    if ($login_result['status']) {
        // Đồng bộ giỏ hàng của tài khoản vừa đăng nhập
        $userId = (int)$_SESSION['user_id'];
        $userCartKey = 'cart_user_' . $userId;
        if (!isset($_SESSION[$userCartKey]) || !is_array($_SESSION[$userCartKey])) {
            $_SESSION[$userCartKey] = [];
        }
        // Nếu trước đó khách vãng lai có chọn món thì chuyển vào giỏ của tài khoản này
        if (!empty($_SESSION['cart_guest']) && is_array($_SESSION['cart_guest'])) {
            foreach ($_SESSION['cart_guest'] as $pid => $pitem) {
                if (isset($_SESSION[$userCartKey][$pid])) {
                    $_SESSION[$userCartKey][$pid]['soluong'] += $pitem['soluong'];
                    $_SESSION[$userCartKey][$pid]['thanhtien'] = $_SESSION[$userCartKey][$pid]['soluong'] * $_SESSION[$userCartKey][$pid]['gia_ban'];
                } else {
                    $_SESSION[$userCartKey][$pid] = $pitem;
                }
            }
            $_SESSION['cart_guest'] = [];
        }
        $_SESSION['cart'] = &$_SESSION[$userCartKey];

        if (isset($_SESSION['redirect_after_login'])) {
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $redirect);
        } else {
            // Nếu là Admin thì có thể chuyển thẳng đến trang cá nhân hoặc dashboard
            header('Location: index.php?action=home');
        }
        exit();
    } else {
        $error = $login_result['message'];
        include 'View/login.php';
        return;
    }
}

// Mặc định: Hiển thị form đăng nhập
if (isset($_SESSION['user_id'])) {
    header('Location: index.php?action=profile');
    exit();
}

include 'View/login.php';
?>
