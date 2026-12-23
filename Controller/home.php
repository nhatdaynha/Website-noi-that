<?php
// CONTROLLER: home.php (Trang chủ)
$loaiModel = new loaisanpham();
$hanghoaModel = new hanghoa();

// 1. Lấy danh sách danh mục
$categories = $loaiModel->getLoai();

// 2. Lấy danh sách đồ nội thất bán trực tiếp (hàng mua ngay)
$sanpham_muangay = $hanghoaModel->getHangHoaDirect(0, 8);

include 'View/home.php';
?>
