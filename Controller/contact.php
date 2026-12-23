<?php
// CONTROLLER: contact.php (Trang liên hệ)
$thongtinModel = new thongtin();
$shop_info = $thongtinModel->getThongTinChinh();
$all_branches = $thongtinModel->getAllThongTin();

include 'View/contact.php';
?>
