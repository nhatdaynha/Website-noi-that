<?php
// Cập nhật tài khoản Admin theo yêu cầu của user
require_once __DIR__ . '/Model/connect.php';

$db = new connect();
$adminEmail = 'dangnhattrinhtran@gmail.com';
$adminPass = 'Nhat2007@#';
$adminHash = password_hash($adminPass, PASSWORD_DEFAULT);
$adminName = 'Đặng Nhật Trình';

// Cập nhật tài khoản Admin ID = 1 hoặc chèn mới nếu chưa có
$check = $db->getInstanceP("SELECT * FROM khachhang WHERE id_khachhang = 1 OR email = :email", [':email' => $adminEmail]);

if ($check) {
    $db->execP("UPDATE khachhang SET ten_khachhang = :ten, email = :email, mat_khau = :pass, vai_tro = 1, trang_thai = 1 WHERE id_khachhang = :id", [
        ':ten' => $adminName,
        ':email' => $adminEmail,
        ':pass' => $adminHash,
        ':id' => $check['id_khachhang']
    ]);
    echo "Đã cập nhật tài khoản Admin (ID: " . $check['id_khachhang'] . ") thành: $adminEmail\n";
} else {
    $db->execP("INSERT INTO khachhang (ten_khachhang, email, mat_khau, dien_thoai, dia_chi, vai_tro, trang_thai, ngay_dang_ky) 
                VALUES (:ten, :email, :pass, '0901234567', 'Hà Nội', 1, 1, NOW())", [
        ':ten' => $adminName,
        ':email' => $adminEmail,
        ':pass' => $adminHash
    ]);
    echo "Đã tạo mới tài khoản Admin: $adminEmail\n";
}

// Cập nhật luôn trong file noithatcu.sql để đồng bộ vĩnh viễn
$sqlPath = __DIR__ . '/noithatcu.sql';
$sql = file_get_contents($sqlPath);
$sql = preg_replace(
    "/INSERT INTO `khachhang` VALUES \(1,'[^']*','[^']*','[^']*'/",
    "INSERT INTO `khachhang` VALUES (1,'Đăng Nhật Trịnh Trần','$adminEmail','$adminHash'",
    $sql
);
$sql = preg_replace(
    "/admin@noithatcu\.com/",
    $adminEmail,
    $sql
);
file_put_contents($sqlPath, $sql);

echo "Đã đồng bộ noithatcu.sql thành công!\n";
?>
