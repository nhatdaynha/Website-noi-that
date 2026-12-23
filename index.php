<?php
// ==============================================================================
// KHỞI ĐỘNG HỆ THỐNG WEBSITE BÁN VÀ ĐẤU GIÁ NỘI THẤT CŨ (MVC)
// ==============================================================================

ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bật hiển thị lỗi trong quá trình phát triển
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

// Tự động nạp các lớp Model
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/Model/' . $class_name . '.php';
    if (file_exists($file)) {
        include_once $file;
    }
});

// Nạp kết nối CSDL mặc định
include_once __DIR__ . '/Model/connect.php';

// Xác định action điều hướng (mặc định: home)
$action = isset($_GET['action']) ? trim($_GET['action']) : 'home';

// Danh sách các controller hợp lệ
$allowed_controllers = [
    'home' => 'Controller/home.php',
    'sanpham' => 'Controller/sanpham.php',
    'sanphamchitiet' => 'Controller/sanphamchitiet.php',
    'daugia' => 'Controller/daugia.php',
    'daugiachitiet' => 'Controller/daugiachitiet.php',
    'cart' => 'Controller/cart.php',
    'hoadon' => 'Controller/hoadon.php',
    'login' => 'Controller/login.php',
    'registration' => 'Controller/registration.php',
    'forget' => 'Controller/forget.php',
    'profile' => 'Controller/profile.php',
    'contact' => 'Controller/contact.php'
];

// Nếu là request AJAX trả JSON (không cần render header/footer)
$is_ajax_request = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
    (isset($_POST['is_ajax']) && $_POST['is_ajax'] == '1') ||
    ($action === 'hoadon' && isset($_GET['act']) && strpos($_GET['act'], 'ajax_') === 0) ||
    ($action === 'daugiachitiet' && isset($_GET['act']) && $_GET['act'] === 'dat_gia') || 
    ($action === 'cart' && isset($_GET['act']) && $_GET['act'] === 'add_ajax') ||
    ($action === 'profile' && isset($_GET['act']) && strpos($_GET['act'], 'api_') === 0)
);

if ($is_ajax_request) {
    if (array_key_exists($action, $allowed_controllers) && file_exists($allowed_controllers[$action])) {
        include $allowed_controllers[$action];
    }
    ob_end_flush();
    exit();
}

// 1. Render Header
include 'View/headder.php';

// 2. Render Nội dung Controller
if (array_key_exists($action, $allowed_controllers) && file_exists($allowed_controllers[$action])) {
    include $allowed_controllers[$action];
} else {
    include 'Controller/home.php';
}

// 3. Render Footer
include 'View/footer.php';

ob_end_flush();
?>
