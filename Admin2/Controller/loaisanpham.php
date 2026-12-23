<?php
// CONTROLLER ADMIN: loaisanpham.php (Danh mục sản phẩm)
$loaiModel = new loaisanpham();
$act = $_GET['act'] ?? 'list';

if ($act === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $loaiModel->xoaLoai($id);
    }
    header('Location: index.php?action=loaisanpham&msg=' . urlencode('Đã xóa danh mục thành công!'));
    exit();
}

$danhsach_loai = $loaiModel->getLoaiAll();
include __DIR__ . '/../View/loaisanpham.php';
?>
