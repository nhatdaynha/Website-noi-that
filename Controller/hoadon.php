<?php
// CONTROLLER: hoadon.php (Xử lý đặt hàng, tính cước vận chuyển khoảng cách & thanh toán VietQR Giả lập Sandbox)
$giohangModel = new giohang();
$hoadonModel = new hoadon();
$act = $_GET['act'] ?? 'checkout';

$is_ajax = (
    $act === 'ajax_submit_order' || 
    isset($_POST['is_ajax']) || 
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
);

// 1. Màn hình xác nhận thành công (Trang fallback truyền thống)
if ($act === 'order_success') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        header('Location: index.php');
        exit();
    }
    $order = $hoadonModel->getHoaDonById($id);
    $order_details = $hoadonModel->getChiTietHoaDon($id);
    include 'View/order_success.php';
    return;
}

// Kiểm tra xem khách hàng đang thanh toán phiên đấu giá thắng cuộc / được chuyển quyền hay giỏ hàng thường
$auction_id = isset($_GET['auction_id']) ? (int)$_GET['auction_id'] : (isset($_POST['auction_id']) ? (int)$_POST['auction_id'] : 0);
$auction_checkout = null;

if ($auction_id > 0) {
    $daugiaModel = new daugia();
    $phien_tt = $daugiaModel->getPhienDauGiaDetail($auction_id);
    if ($phien_tt && (int)$phien_tt['trang_thai'] === 2 && ($phien_tt['trang_thai_tt'] ?? 'unpaid') !== 'paid') {
        $gia_thanh_toan = (float)($phien_tt['gia_duoc_mua'] ?: $phien_tt['gia_hien_tai']);
        $loai_quyen = $phien_tt['loai_nguoi_mua'] ?? 'winner';
        $ten_quyen = ($loai_quyen === 'runner_up') ? ' [Á Quân Hạng 2 - Giá Gốc]' : (($loai_quyen === 'third_place') ? ' [Hạng 3 - Giá Gốc]' : ' [Thắng Đấu Giá Hạng 1]');

        $auction_checkout = $phien_tt;
        $cart_items = [
            $phien_tt['id_sanpham'] => [
                'id_sanpham' => $phien_tt['id_sanpham'],
                'ten_sanpham' => $phien_tt['ten_sanpham'] . ' (#DG-' . $phien_tt['id_daugia'] . $ten_quyen . ')',
                'hinh_anh' => $phien_tt['hinh_anh'],
                'gia_ban' => $gia_thanh_toan,
                'soluong' => 1,
                'thanhtien' => $gia_thanh_toan
            ]
        ];
        $cart_total = $gia_thanh_toan;
        $cart_count = 1;
    }
}

if (!$auction_checkout) {
    // Kiểm tra giỏ hàng có đồ không
    $cart_items = $giohangModel->getItems();
    $cart_total = $giohangModel->getTotal();
    $cart_count = $giohangModel->getCount();
}

// Yêu cầu đăng nhập trước khi thanh toán (Hỗ trợ fallback phiên cho đồ án thử nghiệm)
if (!isset($_SESSION['user_id'])) {
    if ($is_ajax) {
        // Tự động gán thông tin khách demo nếu phiên session bị ngắt
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = $_POST['ten_nguoi_nhan'] ?? 'Khách Mộc Cổ Xưa (Demo)';
        $_SESSION['user_phone'] = $_POST['dien_thoai_nhan'] ?? '0708362513';
        $_SESSION['user_address'] = $_POST['dia_chi_nhan'] ?? 'Quận 1, TP. Hồ Chí Minh';
    } else {
        $_SESSION['redirect_after_login'] = 'index.php?action=hoadon';
        header('Location: index.php?action=login');
        exit();
    }
}

if (empty($cart_items) && $act !== 'order_success') {
    if ($is_ajax) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Giỏ hàng của bạn đang trống! Vui lòng chọn sản phẩm vào giỏ trước khi thanh toán.']);
        exit();
    }
    header('Location: index.php?action=cart');
    exit();
}

// 2. Xử lý gửi đơn hàng (Submit Order - Hỗ trợ cả AJAX in-place modal và submit form thông thường)
if ($act === 'submit_order' || $act === 'ajax_submit_order') {
    $ten_nguoi_nhan = trim($_POST['ten_nguoi_nhan'] ?? '');
    $dien_thoai_nhan = trim($_POST['dien_thoai_nhan'] ?? '');
    $dia_chi_nhan = trim($_POST['dia_chi_nhan'] ?? '');
    $ghi_chu = trim($_POST['ghi_chu'] ?? '');
    $phuong_thuc_tt = trim($_POST['phuong_thuc_tt'] ?? 'COD');
    $id_khachhang = $_SESSION['user_id'] ?? 1;

    if (empty($ten_nguoi_nhan) || empty($dien_thoai_nhan) || empty($dia_chi_nhan)) {
        if ($is_ajax) {
            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ họ tên, số điện thoại và địa chỉ nhận hàng!']);
            exit();
        }
        $error_msg = 'Vui lòng điền đầy đủ họ tên, số điện thoại và địa chỉ nhận hàng!';
        include 'View/order.php';
        return;
    }

    // Lấy cước vận chuyển và khoảng cách từ bản đồ
    $shipping_fee = (float)($_POST['shipping_fee'] ?? 0);
    $shipping_distance = (float)($_POST['shipping_distance'] ?? 0);
    $final_order_total = $cart_total + $shipping_fee;

    // Xử lý mức đặt cọc trước (20%, 30%, 50% hoặc 100%) tính trên tổng đơn hàng có cước
    $tile_coc = isset($_POST['tile_coc']) ? (int)$_POST['tile_coc'] : 20;
    if ($tile_coc <= 0 || $tile_coc > 100) {
        $tile_coc = 20;
    }

    if ($tile_coc == 100) {
        $tien_coc = $final_order_total;
        $con_lai = 0;
        $ghi_chu_coc = "[THANH TOÁN: Toàn bộ 100% (" . number_format($final_order_total, 0, ',', '.') . " đ)]";
    } else {
        $tien_coc = round(($final_order_total * $tile_coc) / 100);
        $con_lai = max(0, $final_order_total - $tien_coc);
        $ghi_chu_coc = "[ĐẶT CỌC: {$tile_coc}% - Số tiền cọc: " . number_format($tien_coc, 0, ',', '.') . " đ | Còn lại khi nhận hàng: " . number_format($con_lai, 0, ',', '.') . " đ]";
    }

    $shipping_info_str = "[VẬN CHUYỂN: Khoảng cách {$shipping_distance} km - Cước xe: " . number_format($shipping_fee, 0, ',', '.') . " đ]";
    $auction_prefix = $auction_checkout ? "[ĐƠN THẮNG ĐẤU GIÁ #DG-{$auction_id}] - " : "";
    $ghi_chu_full = $auction_prefix . $ghi_chu_coc . " - " . $shipping_info_str;
    if (!empty($ghi_chu)) {
        $ghi_chu_full .= " - Ghi chú khách: " . $ghi_chu;
    }

    $loai_don_val = $auction_checkout ? 1 : 0;
    $id_hoadon = $hoadonModel->taoHoaDon($id_khachhang, $ten_nguoi_nhan, $dien_thoai_nhan, $dia_chi_nhan, $ghi_chu_full, $final_order_total, $phuong_thuc_tt, $loai_don_val, $tien_coc, $con_lai);

    if ($id_hoadon) {
        foreach ($cart_items as $item) {
            $hoadonModel->taoChiTietHoaDon($id_hoadon, $item['id_sanpham'], $item['soluong'], $item['gia_ban'], $item['thanhtien']);
        }

        if ($auction_checkout) {
            $daugiaModel->danhDauDaThanhToanDauGia($auction_id, $id_hoadon);
        } else {
            // Xóa giỏ hàng sau khi đặt thành công
            $giohangModel->emptyCart();
        }

        if ($is_ajax) {
            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => true,
                'id_hoadon' => $id_hoadon,
                'order_code' => 'DH-' . str_pad($id_hoadon, 5, '0', STR_PAD_LEFT),
                'items' => array_values($cart_items),
                'cart_total' => $cart_total,
                'shipping_fee' => $shipping_fee,
                'shipping_distance' => $shipping_distance,
                'tong_tien' => $final_order_total,
                'tien_coc' => $tien_coc,
                'con_lai' => $con_lai,
                'tile_coc' => $tile_coc,
                'ten_nguoi_nhan' => $ten_nguoi_nhan,
                'dien_thoai_nhan' => $dien_thoai_nhan,
                'dia_chi_nhan' => $dia_chi_nhan,
                'phuong_thuc_tt' => $phuong_thuc_tt,
                'bank_code' => '970422', // Mã ngân hàng MB Bank
                'bank_name' => 'MB Bank (Ngân hàng TMCP Quân Đội)',
                'bank_account' => '9999-SANDBOX-TEST',
                'bank_holder' => 'SHOWROOM MOC CO XUA (SANDBOX)',
                'ngay_dat' => date('d/m/Y H:i')
            ]);
            exit();
        }

        header('Location: index.php?action=hoadon&act=order_success&id=' . $id_hoadon);
        exit();
    } else {
        if ($is_ajax) {
            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra trong quá trình tạo đơn hàng vào CSDL, vui lòng thử lại!']);
            exit();
        }
        $error_msg = 'Có lỗi xảy ra trong quá trình tạo đơn hàng, vui lòng thử lại!';
        include 'View/order.php';
        return;
    }
}

// Mặc định: Hiển thị trang điền thông tin đặt hàng
include 'View/order.php';
?>