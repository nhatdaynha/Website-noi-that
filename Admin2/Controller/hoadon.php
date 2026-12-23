<?php
// CONTROLLER ADMIN: hoadon.php (Quản lý đơn hàng & Nhập đơn hàng)
$hoadonModel = new hoadon();
$khachhangModel = new khachhang();
$hanghoaModel = new hanghoa();

$act = $_GET['act'] ?? 'list';

// 1. Tạo / Nhập đơn hàng mới từ Admin
if ($act === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_khachhang = !empty($_POST['id_khachhang']) ? (int)$_POST['id_khachhang'] : 1;
    $ten_nguoi_nhan = trim($_POST['ten_nguoi_nhan'] ?? '');
    $dien_thoai_nhan = trim($_POST['dien_thoai_nhan'] ?? '');
    $dia_chi_nhan = trim($_POST['dia_chi_nhan'] ?? '');
    $ghi_chu = trim($_POST['ghi_chu'] ?? '');
    $phuong_thuc_tt = $_POST['phuong_thuc_tt'] ?? 'COD';
    $trang_thai = (int)($_POST['trang_thai'] ?? 0);
    $loai_don = (int)($_POST['loai_don'] ?? 0);

    // Lấy danh sách sản phẩm được chọn
    $product_ids = $_POST['product_ids'] ?? [];
    $quantities = $_POST['quantities'] ?? [];

    $items = [];
    if (!empty($product_ids)) {
        foreach ($product_ids as $idx => $pid) {
            $pid = (int)$pid;
            $qty = isset($quantities[$idx]) ? max(1, (int)$quantities[$idx]) : 1;
            $sp = $hanghoaModel->getHangHoaById($pid);
            if ($sp) {
                $don_gia = ($sp['gia_ban'] > 0) ? (float)$sp['gia_ban'] : (float)$sp['gia_khoi_diem'];
                $items[] = [
                    'id_sanpham' => $pid,
                    'so_luong' => $qty,
                    'don_gia' => $don_gia
                ];
            }
        }
    }

    if (!empty($ten_nguoi_nhan) && !empty($dien_thoai_nhan) && !empty($dia_chi_nhan) && !empty($items)) {
        $id_new = $hoadonModel->taoHoaDonAdmin($id_khachhang, $ten_nguoi_nhan, $dien_thoai_nhan, $dia_chi_nhan, $ghi_chu, $phuong_thuc_tt, $trang_thai, $loai_don, $items);
        header('Location: index.php?action=hoadon&msg=' . urlencode("Đã tạo thành công đơn hàng mới #HD-" . str_pad($id_new, 5, '0', STR_PAD_LEFT) . "!"));
        exit();
    } else {
        $error = "Vui lòng điền đầy đủ thông tin người nhận và chọn ít nhất 1 sản phẩm!";
    }
}

// 2. Cập nhật trạng thái đơn hàng
if ($act === 'change_status') {
    $id = (int)($_POST['id_hoadon'] ?? 0);
    $trang_thai = (int)($_POST['trang_thai'] ?? 0);
    if ($id > 0) {
        $hoadonModel->capNhatTrangThai($id, $trang_thai);
    }
    header('Location: index.php?action=hoadon&msg=' . urlencode('Đã cập nhật trạng thái đơn hàng!'));
    exit();
}

// 3. Xóa đơn hàng
if ($act === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $hoadonModel->xoaHoaDon($id);
    }
    header('Location: index.php?action=hoadon&msg=' . urlencode('Đã xóa đơn hàng thành công!'));
    exit();
}

// 4. Thu tiền theo đợt (hỗ trợ trả lẻ tẻ hoặc tất toán nốt)
if ($act === 'thu_tien_dot' || $act === 'xac_nhan_tat_toan') {
    $id = isset($_POST['id_hoadon']) ? (int)$_POST['id_hoadon'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
    $so_tien_thu = isset($_POST['so_tien_thu']) ? (float)$_POST['so_tien_thu'] : 0;
    $phuong_thuc = trim($_POST['phuong_thuc'] ?? 'Chuyển khoản');
    $ghi_chu_dot = trim($_POST['ghi_chu_dot'] ?? '');

    if ($id > 0) {
        $hd = $hoadonModel->getHoaDonById($id);
        if ($hd) {
            if ($so_tien_thu <= 0 || $act === 'xac_nhan_tat_toan') {
                $so_tien_thu = (float)$hd['con_lai'];
            }
            $hoadonModel->ghiNhanThuTienDot($id, $so_tien_thu, $phuong_thuc, $ghi_chu_dot);
        }
    }

    $from = $_GET['from'] ?? ($_POST['from'] ?? '');
    $redirect = ($from === 'detail') ? 'index.php?action=chitiethoadon&id=' . $id : 'index.php?action=hoadon';
    header('Location: ' . $redirect . '&msg=' . urlencode("Đã ghi nhận thu " . number_format($so_tien_thu, 0, ',', '.') . " đ cho đơn hàng #HD-" . str_pad($id, 5, '0', STR_PAD_LEFT) . "!"));
    exit();
}

// API ADMIN: Thu tiền qua AJAX (không reload trang)
if ($act === 'api_collect_installment') {
    header('Content-Type: application/json; charset=utf-8');
    $id = (int)($_POST['id_hoadon'] ?? 0);
    $so_tien_thu = (float)($_POST['so_tien_thu'] ?? 0);
    $phuong_thuc = trim($_POST['phuong_thuc'] ?? 'Chuyển khoản');
    $ghi_chu_dot = trim($_POST['ghi_chu_dot'] ?? '');

    $hd = $hoadonModel->getHoaDonById($id);
    if (!$hd) {
        echo json_encode(['status' => false, 'message' => 'Không tìm thấy đơn hàng!']);
        exit();
    }
    if ($so_tien_thu <= 0) {
        $so_tien_thu = (float)$hd['con_lai'];
    }

    $hoadonModel->ghiNhanThuTienDot($id, $so_tien_thu, $phuong_thuc, $ghi_chu_dot);
    $updated = $hoadonModel->getHoaDonById($id);
    echo json_encode([
        'status' => true,
        'message' => 'Đã ghi nhận thu ' . number_format($so_tien_thu, 0, ',', '.') . ' đ thành công!',
        'order' => $updated
    ]);
    exit();
}

// API ADMIN: Cập nhật trạng thái đơn hàng qua AJAX (không reload trang)
if ($act === 'api_update_status') {
    header('Content-Type: application/json; charset=utf-8');
    $id = (int)($_POST['id_hoadon'] ?? 0);
    $trang_thai = (int)($_POST['trang_thai'] ?? 0);
    if ($id > 0) {
        $hoadonModel->capNhatTrangThai($id, $trang_thai);
        $updated = $hoadonModel->getHoaDonById($id);
        echo json_encode(['status' => true, 'message' => 'Đã cập nhật trạng thái đơn hàng #HD-' . str_pad($id, 5, '0', STR_PAD_LEFT) . '!', 'order' => $updated]);
    } else {
        echo json_encode(['status' => false, 'message' => 'ID đơn hàng không hợp lệ!']);
    }
    exit();
}

// API ADMIN: Đồng bộ danh sách đơn hàng Real-time (không reload trang)
if ($act === 'api_sync_orders') {
    header('Content-Type: application/json; charset=utf-8');
    $orders = $hoadonModel->getHoaDonAll();
    echo json_encode([
        'status' => true,
        'orders' => $orders
    ]);
    exit();
}

$danhsach_hd = $hoadonModel->getHoaDonAll();
$danhsach_kh = $khachhangModel->getKhachHangAll();
$danhsach_sp = $hanghoaModel->getHangHoaAll();

include __DIR__ . '/../View/hoadon.php';
?>
