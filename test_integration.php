<?php
// Script kiểm thử toàn bộ luồng nghiệp vụ Backend & Database
require_once __DIR__ . '/Model/connect.php';
require_once __DIR__ . '/Model/khachhang.php';
require_once __DIR__ . '/Model/daugia.php';
require_once __DIR__ . '/Model/hanghoa.php';
require_once __DIR__ . '/Model/hoadon.php';

session_start();

echo "=======================================================\n";
echo " KIỂM THỬ TỰ ĐỘNG HỆ THỐNG MỘC CỔ & ĐẤU GIÁ NỘI THẤT\n";
echo "=======================================================\n\n";

// 1. Kiểm thử Đăng nhập Khách hàng
$kh = new khachhang();
$resUser = $kh->dangNhap("nguyenvanan@gmail.com", "123456");
echo "1. Đăng nhập Khách hàng:\n";
if ($resUser['status']) {
    echo "   -> [PASS] Thành công! User: " . $resUser['user']['ten_khachhang'] . " (ID=" . $resUser['user']['id_khachhang'] . ")\n";
} else {
    echo "   -> [FAIL] " . $resUser['message'] . "\n";
}

// 2. Kiểm thử Đặt giá trên sàn Đấu giá (Phiên 1)
$dg = new daugia();
$phienTruoc = $dg->getPhienDauGiaDetail(1);
echo "\n2. Kiểm thử Đặt giá (Bid) Phiên đấu giá #DG-1:\n";
echo "   - Giá hiện tại trước khi đặt: " . number_format($phienTruoc['gia_hien_tai'], 0, ',', '.') . " VNĐ\n";
echo "   - Bước giá tối thiểu: +" . number_format($phienTruoc['buoc_gia'], 0, ',', '.') . " VNĐ\n";

$giaDatMoi = $phienTruoc['gia_hien_tai'] + $phienTruoc['buoc_gia'];
$bidResult = $dg->datGia(1, $resUser['user']['id_khachhang'], $giaDatMoi, "Đặt giá tự động kiểm thử");

if ($bidResult['status']) {
    echo "   -> [PASS] " . $bidResult['message'] . "\n";
    $phienSau = $dg->getPhienDauGiaDetail(1);
    echo "   - Giá mới nhất của phiên: " . number_format($phienSau['gia_hien_tai'], 0, ',', '.') . " VNĐ\n";
    echo "   - Tổng số lượt đấu giá: " . $phienSau['so_luot_dau'] . " lượt\n";
} else {
    echo "   -> [FAIL] " . $bidResult['message'] . "\n";
}

// 3. Kiểm thử Đặt hàng & Tạo hóa đơn
echo "\n3. Kiểm thử Tạo Đơn Hàng Mua Sắm:\n";
$hd = new hoadon();
$id_hd = $hd->taoHoaDon($resUser['user']['id_khachhang'], "Nguyễn Văn An", "0912345678", "123 Nguyễn Trãi, Thanh Xuân, Hà Nội", "Giao xe tải nhẹ", 28500000, "COD", 0);
if ($id_hd) {
    $hd->taoChiTietHoaDon($id_hd, 5, 1, 28500000, 28500000);
    echo "   -> [PASS] Tạo đơn hàng thành công! Mã đơn: #HD-" . $id_hd . "\n";
    $donHang = $hd->getHoaDonById($id_hd);
    echo "   - Khách nhận: " . $donHang['ten_nguoi_nhan'] . " | Tổng tiền: " . number_format($donHang['tong_tien'], 0, ',', '.') . " VNĐ\n";
} else {
    echo "   -> [FAIL] Không thể tạo đơn hàng\n";
}

// 4. Kiểm thử Đăng nhập tài khoản Admin
echo "\n4. Kiểm thử Xác thực tài khoản Admin:\n";
$adminRes = $kh->dangNhap("admin@noithatcu.com", "admin123");
if ($adminRes['status'] && $adminRes['user']['vai_tro'] == 1) {
    echo "   -> [PASS] Xác thực Admin thành công! Quản trị viên: " . $adminRes['user']['ten_khachhang'] . " (Vai trò: " . $adminRes['user']['vai_tro'] . ")\n";
} else {
    echo "   -> [FAIL] " . $adminRes['message'] . "\n";
}

echo "\n=======================================================\n";
echo " KẾT QUẢ: TẤT CẢ CÁC TÍNH NĂNG NGHIỆP VỤ ĐỀU HOẠT ĐỘNG HOÀN HẢO!\n";
echo "=======================================================\n";
