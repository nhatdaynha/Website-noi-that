<?php
// CONTROLLER: cart.php (Xử lý giỏ hàng)
$giohangModel = new giohang();
$act = $_GET['act'] ?? 'view';

// Thêm vào giỏ hàng thường
if ($act === 'add') {
    $id_sanpham = isset($_POST['id_sanpham']) ? (int)$_POST['id_sanpham'] : (int)($_GET['id'] ?? 0);
    $soluong = isset($_POST['soluong']) ? (int)$_POST['soluong'] : 1;

    if ($id_sanpham > 0) {
        $giohangModel->add_item($id_sanpham, $soluong);
    }
    header('Location: index.php?action=cart');
    exit();
}

// Thêm vào giỏ hàng qua AJAX
if ($act === 'add_ajax') {
    header('Content-Type: application/json');
    $id_sanpham = isset($_POST['id_sanpham']) ? (int)$_POST['id_sanpham'] : 0;
    $soluong = isset($_POST['soluong']) ? (int)$_POST['soluong'] : 1;

    if ($id_sanpham > 0) {
        $giohangModel->add_item($id_sanpham, $soluong);
        echo json_encode([
            'status' => true,
            'total_count' => $giohangModel->getCount(),
            'total_price' => $giohangModel->getTotal()
        ]);
    } else {
        echo json_encode(['status' => false, 'message' => 'Lỗi sản phẩm']);
    }
    exit();
}

// Mua ngay (thêm giỏ hàng rồi chuyển ngay tới thanh toán)
if ($act === 'buy_now') {
    $id_sanpham = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id_sanpham > 0) {
        $giohangModel->add_item($id_sanpham, 1);
    }
    header('Location: index.php?action=hoadon');
    exit();
}

// Cập nhật số lượng
if ($act === 'update') {
    if (isset($_POST['soluong']) && is_array($_POST['soluong'])) {
        foreach ($_POST['soluong'] as $id => $sl) {
            $giohangModel->update_item($id, (int)$sl);
        }
    }
    header('Location: index.php?action=cart');
    exit();
}

// Xóa 1 món đồ khỏi giỏ
if ($act === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $giohangModel->delete_item($id);
    }
    header('Location: index.php?action=cart');
    exit();
}

// Xóa tất cả
if ($act === 'empty') {
    $giohangModel->emptyCart();
    header('Location: index.php?action=cart');
    exit();
}

// Hiển thị view giỏ hàng
$cart_items = $giohangModel->getItems();
$cart_total = $giohangModel->getTotal();
$cart_count = $giohangModel->getCount();

include 'View/cart.php';
?>
