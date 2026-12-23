<?php
// CONTROLLER ADMIN: khachhang.php (Quản lý khách hàng & Xem lịch sử người đã đấu giá)
$khachhangModel = new khachhang();
$daugiaModel = new daugia();
$act = $_GET['act'] ?? 'list';

// API lấy lịch sử đấu giá của 1 khách hàng qua AJAX (hoặc mở Modal)
if ($act === 'api_bid_history') {
    header('Content-Type: application/json; charset=utf-8');
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $kh = $khachhangModel->getKhachHangById($id);
    if (!$kh) {
        echo json_encode(['status' => false, 'message' => 'Không tìm thấy khách hàng!']);
        exit();
    }
    $bids = $khachhangModel->getLichSuDauGiaByKhachHang($id);
    echo json_encode([
        'status' => true,
        'customer' => $kh,
        'bids' => $bids
    ]);
    exit();
}

// Khóa / Mở tài khoản
if ($act === 'toggle_status') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $st = isset($_GET['st']) ? (int)$_GET['st'] : 1;
    if ($id > 0) {
        $khachhangModel->doiTrangThai($id, $st);
    }
    header('Location: index.php?action=khachhang&msg=' . urlencode('Đã cập nhật trạng thái tài khoản!'));
    exit();
}

// Đổi vai trò tài khoản (0: Khách hàng <-> 1: Quản trị viên)
if ($act === 'toggle_role') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $vt = isset($_GET['vt']) ? (int)$_GET['vt'] : 0;
    if ($id > 0) {
        $khachhangModel->doiVaiTro($id, $vt);
    }
    header('Location: index.php?action=khachhang&msg=' . urlencode('Đã cập nhật vai trò phân quyền tài khoản!'));
    exit();
}

// Xóa tài khoản
if ($act === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $khachhangModel->xoaKhachHang($id);
    }
    header('Location: index.php?action=khachhang&msg=' . urlencode('Đã xóa tài khoản người dùng!'));
    exit();
}

$danhsach_kh = $khachhangModel->getKhachHangAll();

// Nếu Admin bấm chọn xem lịch sử đấu giá của 1 khách hàng trực tiếp qua tham số view_history_id
$selected_kh_history = null;
$selected_kh_bids = [];
if (isset($_GET['view_history_id']) && (int)$_GET['view_history_id'] > 0) {
    $view_id = (int)$_GET['view_history_id'];
    $selected_kh_history = $khachhangModel->getKhachHangById($view_id);
    if ($selected_kh_history) {
        $selected_kh_bids = $khachhangModel->getLichSuDauGiaByKhachHang($view_id);
    }
}

include __DIR__ . '/../View/khachhang.php';
?>
