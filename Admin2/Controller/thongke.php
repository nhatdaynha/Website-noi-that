<?php
// CONTROLLER ADMIN: thongke.php (Báo cáo doanh thu chuyên sâu)
$thongkeModel = new thongke();

$kpi = $thongkeModel->getThongKeTongQuan();
$top_sanpham = $thongkeModel->getTopSanPham();
$doanhthu_loai = $thongkeModel->getDoanhThuTheoLoai();

include __DIR__ . '/../View/thongke.php';
?>
