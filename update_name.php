<?php
require_once __DIR__ . '/Model/connect.php';

$db = new connect();
$newName = 'Trịnh Trần Đăng Nhật';
$email = 'dangnhattrinhtran@gmail.com';

// 1. Cập nhật trong database
$db->execP("UPDATE khachhang SET ten_khachhang = :ten WHERE email = :email OR id_khachhang = 1", [
    ':ten' => $newName,
    ':email' => $email
]);

// Cập nhật session nếu đang mở
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1) {
    $_SESSION['user_name'] = $newName;
}
if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == 1) {
    $_SESSION['admin_name'] = $newName;
}

// 2. Cập nhật trong noithatcu.sql
$sqlPath = __DIR__ . '/noithatcu.sql';
$sql = file_get_contents($sqlPath);
$sql = str_replace('Trịnh Trần Đăng Nhật', $newName, $sql);
file_put_contents($sqlPath, $sql);

echo "Đã đổi tên thành công: $newName\n";
?>
