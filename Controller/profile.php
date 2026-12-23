<?php
// CONTROLLER: profile.php (Quản lý hồ sơ, lịch sử đấu giá & đơn mua)
if (!isset($_SESSION['user_id'])) {
    if (isset($_GET['act']) && strpos($_GET['act'], 'api_') === 0) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => false, 'message' => 'Phiên đăng nhập đã kết thúc. Vui lòng đăng nhập lại!']);
        exit();
    }
    header('Location: index.php?action=login');
    exit();
}

$id_user = $_SESSION['user_id'];
$khachhangModel = new khachhang();
$daugiaModel = new daugia();
$hoadonModel = new hoadon();

$tab = $_GET['tab'] ?? 'info';
$act = $_GET['act'] ?? '';

// Cập nhật thông tin
if ($act === 'update_info') {
    $ten = trim($_POST['ten_khachhang'] ?? '');
    $sdt = trim($_POST['dien_thoai'] ?? '');
    $dia_chi = trim($_POST['dia_chi'] ?? '');

    $khachhangModel->capNhatThongTin($id_user, $ten, $sdt, $dia_chi);
    $success_msg = 'Cập nhật thông tin thành công!';
}

// Khách hàng thông báo đã chuyển khoản đợt mới (trả nốt hoặc trả lẻ tẻ)
if ($act === 'xac_nhan_chuyen_khoan_not') {
    $id_hd = (int)($_POST['id_hoadon'] ?? 0);
    $so_tien_chuyen = (float)($_POST['so_tien_chuyen'] ?? 0);
    $ghi_chu_khach = trim($_POST['ghi_chu_khach'] ?? '');
    $order = $hoadonModel->getHoaDonById($id_hd);
    if ($order && $order['id_khachhang'] == $id_user) {
        if ($so_tien_chuyen <= 0) {
            $so_tien_chuyen = (float)$order['con_lai'];
        }
        $so_tien_chuyen = min((float)$order['con_lai'], $so_tien_chuyen);
        $hoadonModel->thongBaoThanhToanNot($id_hd, $so_tien_chuyen, $ghi_chu_khach);
        $success_msg = 'Đã gửi thông báo thanh toán đợt ' . number_format($so_tien_chuyen, 0, ',', '.') . ' đ cho đơn #HD-' . str_pad($id_hd, 5, '0', STR_PAD_LEFT) . '! Showroom sẽ kiểm tra sao kê ngân hàng và xác nhận sớm cho quý khách.';
        $tab = 'orders';
    }
}

// API: Khách hàng thanh toán trả lẻ tẻ / tất toán qua AJAX (Không tải lại trang)
if ($act === 'api_pay_installment') {
    header('Content-Type: application/json; charset=utf-8');
    $id_hd = (int)($_POST['id_hoadon'] ?? 0);
    $so_tien_chuyen = (float)($_POST['so_tien_chuyen'] ?? 0);
    $phuong_thuc = trim($_POST['phuong_thuc'] ?? 'Chuyển khoản');
    $ghi_chu_khach = trim($_POST['ghi_chu_khach'] ?? '');

    $order = $hoadonModel->getHoaDonById($id_hd);
    if (!$order || $order['id_khachhang'] != $id_user) {
        echo json_encode(['status' => false, 'message' => 'Đơn hàng không tồn tại hoặc bạn không có quyền!']);
        exit();
    }

    if ($so_tien_chuyen <= 0) {
        $so_tien_chuyen = (float)$order['con_lai'];
    }
    $so_tien_chuyen = min((float)$order['con_lai'], $so_tien_chuyen);

    // NẾU LÀ CHUYỂN KHOẢN: Hệ thống tự động ghi nhận trừ nợ ngay lập tức!
    if (stripos($phuong_thuc, 'Chuyển khoản') !== false || stripos($phuong_thuc, 'chuyen_khoan') !== false) {
        $hoadonModel->ghiNhanThuTienDot($id_hd, $so_tien_chuyen, 'Chuyển khoản ngân hàng (Khách thanh toán)', $ghi_chu_khach);
        $updated = $hoadonModel->getHoaDonById($id_hd);
        echo json_encode([
            'status' => true,
            'type' => 'chuyen_khoan',
            'message' => 'Thanh toán chuyển khoản thành công! Đã tự động trừ ' . number_format($so_tien_chuyen, 0, ',', '.') . ' đ vào số nợ của đơn hàng.',
            'order' => $updated
        ]);
    } else {
        // NẾU LÀ TIỀN MẶT: Giữ nguyên nợ, chỉ lưu thông báo hẹn để tài xế xe tải/Admin thu
        $hoadonModel->thongBaoThanhToanNot($id_hd, $so_tien_chuyen, 'Hẹn thanh toán tiền mặt khi xe tải giao hàng: ' . $ghi_chu_khach);
        $updated = $hoadonModel->getHoaDonById($id_hd);
        echo json_encode([
            'status' => true,
            'type' => 'tien_mat',
            'message' => 'Đã ghi nhận yêu cầu trả tiền mặt ' . number_format($so_tien_chuyen, 0, ',', '.') . ' đ cho tài xế xe tải khi giao hàng!',
            'order' => $updated
        ]);
    }
    exit();
}

// API: Khách hàng đồng bộ đơn hàng Real-time (Polling không cần tải lại trang)
if ($act === 'api_sync_orders') {
    header('Content-Type: application/json; charset=utf-8');
    $orders = $hoadonModel->getHoaDonByKhachHang($id_user);
    echo json_encode([
        'status' => true,
        'orders' => $orders
    ]);
    exit();
}

// Lấy dữ liệu hồ sơ, lịch sử đấu giá và đơn hàng cho khách hàng
$user_info = $khachhangModel->getKhachHangById($id_user);
if (!$user_info) {
    $user_info = [
        'ten_khachhang' => $_SESSION['user_name'] ?? 'Khách hàng',
        'email' => $_SESSION['user_email'] ?? '',
        'dien_thoai' => $_SESSION['user_phone'] ?? '',
        'dia_chi' => $_SESSION['user_address'] ?? ''
    ];
}
$my_bids = $daugiaModel->getLichSuDauGiaUser($id_user);
if (!is_array($my_bids)) {
    $my_bids = [];
}
$my_auction_sessions = $daugiaModel->getPhienDaThamGiaUser($id_user);
if (!is_array($my_auction_sessions)) {
    $my_auction_sessions = [];
}
$my_orders = $hoadonModel->getHoaDonByKhachHang($id_user);
if (!is_array($my_orders)) {
    $my_orders = [];
}

include 'View/profile.php';
?>
