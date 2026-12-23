<?php
// ==============================================================================
// KHỞI ĐỘNG HỆ THỐNG QUẢN TRỊ ADMIN2 (MVC)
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
    $file1 = __DIR__ . '/Model/' . $class_name . '.php';
    $file2 = __DIR__ . '/../Model/' . $class_name . '.php';
    if (file_exists($file1)) {
        include_once $file1;
    } elseif (file_exists($file2)) {
        include_once $file2;
    }
});

// Nạp kết nối CSDL Admin
include_once __DIR__ . '/Model/connect.php';

// Xác định action điều hướng (mặc định: dashboard)
$action = isset($_GET['action']) ? trim($_GET['action']) : 'dashboard';

// Kiểm tra quyền đăng nhập Admin (nếu chưa đăng nhập và không ở trang đăng nhập thì chuyển hướng)
if (!isset($_SESSION['admin_id']) && $action !== 'dangnhap') {
    header('Location: index.php?action=dangnhap');
    ob_end_flush();
    exit();
}

// Nếu đã đăng nhập mà truy cập trang đăng nhập -> chuyển về dashboard
if (isset($_SESSION['admin_id']) && $action === 'dangnhap' && (!isset($_GET['act']) || $_GET['act'] !== 'logout')) {
    header('Location: index.php?action=dashboard');
    ob_end_flush();
    exit();
}

// Danh sách các controller Admin hợp lệ
$allowed_controllers = [
    'dashboard' => 'Controller/dashboard.php',
    'hanghoa' => 'Controller/hanghoa.php',
    'edithanghoa' => 'Controller/edithanghoa.php',
    'loaisanpham' => 'Controller/loaisanpham.php',
    'addloaisanpham' => 'Controller/addloaisanpham.php',
    'editloaisanpham' => 'Controller/editloaisanpham.php',
    'daugia' => 'Controller/daugia.php',
    'daugia_detail' => 'Controller/daugia_detail.php',
    'hoadon' => 'Controller/hoadon.php',
    'chitiethoadon' => 'Controller/chitiethoadon.php',
    'khachhang' => 'Controller/khachhang.php',
    'binhluan' => 'Controller/binhluan.php',
    'thongke' => 'Controller/thongke.php',
    'thongtin' => 'Controller/thongtin.php',
    'dangnhap' => 'Controller/dangnhap.php'
];

// Trang đăng nhập có layout riêng biệt
if ($action === 'dangnhap') {
    include 'Controller/dangnhap.php';
    ob_end_flush();
    exit();
}

// Request AJAX trả JSON (không render header/footer)
if (isset($_GET['act']) && strpos($_GET['act'], 'api_') === 0) {
    if (array_key_exists($action, $allowed_controllers) && file_exists(__DIR__ . '/' . $allowed_controllers[$action])) {
        include __DIR__ . '/' . $allowed_controllers[$action];
    }
    ob_end_flush();
    exit();
}

// 1. Render Header Admin
include __DIR__ . '/View/headder.php';

// 2. Render Nội dung Controller
if (array_key_exists($action, $allowed_controllers) && file_exists(__DIR__ . '/' . $allowed_controllers[$action])) {
    include __DIR__ . '/' . $allowed_controllers[$action];
} else {
    include __DIR__ . '/Controller/dashboard.php';
}

// 3. Render Footer Admin
include __DIR__ . '/View/footer.php';

ob_end_flush();
?>
