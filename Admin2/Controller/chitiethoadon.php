<?php
// CONTROLLER ADMIN: chitiethoadon.php (Chi tiết đơn hàng)
$hoadonModel = new hoadon();
$act = $_GET['act'] ?? '';

// API: Lấy thông tin đơn hàng mới nhất (Polling không reload)
if ($act === 'api_get_order') {
    header('Content-Type: application/json; charset=utf-8');
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $hd = $hoadonModel->getHoaDonById($id);
    if ($hd) {
        echo json_encode(['status' => true, 'order' => $hd]);
    } else {
        echo json_encode(['status' => false, 'message' => 'Không tìm thấy đơn hàng!']);
    }
    exit();
}

if ($id <= 0) {
    header('Location: index.php?action=hoadon');
    exit();
}

$hd = $hoadonModel->getHoaDonById($id);
if (!$hd) {
    echo '<div class="alert alert-danger">Đơn hàng không tồn tại! <a href="index.php?action=hoadon">Quay lại</a></div>';
    return;
}

$chitiet = $hoadonModel->getChiTietHoaDon($id);

include __DIR__ . '/../View/chitiethoadon.php';
?>
