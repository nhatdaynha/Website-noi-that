<?php
// CONTROLLER ADMIN: hanghoa.php (Quản lý sản phẩm)
$hanghoaModel = new hanghoa();
$act = $_GET['act'] ?? 'list';

if ($act === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $hanghoaModel->xoaHangHoa($id);
    }
    header('Location: index.php?action=hanghoa&msg=' . urlencode('Đã xóa sản phẩm thành công!'));
    exit();
}

$danhsach_sp = $hanghoaModel->getHangHoaAll();
include __DIR__ . '/../View/hanghoa.php';
?>
