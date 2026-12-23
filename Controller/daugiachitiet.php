<?php
// CONTROLLER: daugiachitiet.php (Phòng đấu giá trực tiếp, đặt giá realtime & đồng bộ phiên)
$daugiaModel = new daugia();
$act = $_GET['act'] ?? 'detail';

// 0. API Đồng bộ trạng thái phòng đấu giá Real-time (AJAX Polling mỗi 2.5 giây)
if ($act === 'api_live_state') {
    header('Content-Type: application/json; charset=utf-8');
    $id_daugia = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id_daugia <= 0) {
        echo json_encode(['status' => false, 'message' => 'Mã phiên không hợp lệ']);
        exit();
    }

    $phien = $daugiaModel->getPhienDauGiaDetail($id_daugia);
    if (!$phien) {
        echo json_encode(['status' => false, 'message' => 'Phiên không tồn tại']);
        exit();
    }

    $lichsu = $daugiaModel->getLichSuDauGia($id_daugia);
    $current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

    $formatted_bids = [];
    foreach ($lichsu as $idx => $b) {
        $name = $b['ten_khachhang'] ?? 'Khách';
        $masked = mb_substr($name, 0, 3, 'UTF-8') . '***' . mb_substr($name, -2, 2, 'UTF-8');
        $is_me = ($current_user_id > 0 && (int)$b['id_khachhang'] === $current_user_id);
        $formatted_bids[] = [
            'id_lichsu' => (int)$b['id_lichsu'],
            'id_khachhang' => (int)$b['id_khachhang'],
            'masked_name' => $masked . ($is_me ? ' (Bạn)' : ''),
            'is_me' => $is_me,
            'rank' => $idx + 1,
            'gia_dat' => (float)$b['gia_dat'],
            'gia_dat_fmt' => number_format($b['gia_dat'], 0, ',', '.') . ' đ',
            'thoi_gian_fmt' => date('H:i:s d/m/Y', strtotime($b['thoi_gian_dat']))
        ];
    }

    $gia_goi_y_1 = ($phien['so_luot_dau'] > 0) ? ((float)$phien['gia_hien_tai'] + (float)$phien['buoc_gia']) : (float)$phien['gia_khoi_diem'];

    echo json_encode([
        'status' => true,
        'phien' => [
            'id_daugia' => (int)$phien['id_daugia'],
            'trang_thai' => (int)$phien['trang_thai'],
            'gia_khoi_diem' => (float)$phien['gia_khoi_diem'],
            'buoc_gia' => (float)$phien['buoc_gia'],
            'gia_hien_tai' => (float)$phien['gia_hien_tai'],
            'gia_hien_tai_fmt' => number_format($phien['gia_hien_tai'], 0, ',', '.'),
            'so_luot_dau' => (int)$phien['so_luot_dau'],
            'giay_con_lai' => max(0, (int)$phien['giay_con_lai']),
            'giay_con_lai_tt' => max(0, (int)($phien['giay_con_lai_tt'] ?? 0)),
            'gia_goi_y_1' => $gia_goi_y_1,
            'gia_goi_y_2' => $gia_goi_y_1 + (float)$phien['buoc_gia'],
            'gia_goi_y_3' => $gia_goi_y_1 + ((float)$phien['buoc_gia'] * 2),
            'id_nguoi_thang' => (int)($phien['id_nguoi_thang'] ?? 0),
            'ten_nguoi_thang' => $phien['ten_nguoi_thang'] ?? '',
            'id_nguoi_duoc_mua' => (int)($phien['id_nguoi_duoc_mua'] ?? 0),
            'ten_nguoi_duoc_mua' => $phien['ten_nguoi_duoc_mua'] ?? '',
            'gia_duoc_mua' => (float)($phien['gia_duoc_mua'] ?? 0),
            'loai_nguoi_mua' => $phien['loai_nguoi_mua'] ?? 'none',
            'trang_thai_tt' => $phien['trang_thai_tt'] ?? 'unpaid',
            'id_leader' => !empty($formatted_bids) ? $formatted_bids[0]['id_khachhang'] : 0
        ],
        'bids' => $formatted_bids
    ]);
    exit();
}

// 1. Xử lý đặt giá qua AJAX POST
if ($act === 'dat_gia') {
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => false, 'message' => 'Vui lòng đăng nhập tài khoản trước khi đặt giá!']);
        exit();
    }

    $id_daugia = isset($_POST['id_daugia']) ? (int)$_POST['id_daugia'] : 0;
    $gia_dat = isset($_POST['gia_dat']) ? (float)$_POST['gia_dat'] : 0;
    $id_khachhang = $_SESSION['user_id'];

    if ($id_daugia <= 0 || $gia_dat <= 0) {
        echo json_encode(['status' => false, 'message' => 'Thông tin đặt giá không hợp lệ!']);
        exit();
    }

    $result = $daugiaModel->datGia($id_daugia, $id_khachhang, $gia_dat);
    echo json_encode($result);
    exit();
}

// 2. Xử lý Mua Ngay phiên đấu giá (Chuyển thẳng sang trang thanh toán định vị bản đồ cho phiên đấu giá)
if ($act === 'mua_ngay') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=login');
        exit();
    }

    $id_daugia = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $id_khachhang = $_SESSION['user_id'];

    $result = $daugiaModel->muaNgayDauGia($id_daugia, $id_khachhang);
    if ($result['status']) {
        header('Location: index.php?action=hoadon&auction_id=' . $id_daugia);
        exit();
    }
    header('Location: index.php?action=daugiachitiet&id=' . $id_daugia);
    exit();
}

// 3. Hiển thị trang chi tiết phòng đấu giá
$id_daugia = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_daugia <= 0) {
    header('Location: index.php?action=daugia');
    exit();
}

$phien = $daugiaModel->getPhienDauGiaDetail($id_daugia);
if (!$phien) {
    echo '<div class="container my-5 alert alert-danger">Phiên đấu giá không tồn tại! <a href="index.php?action=daugia">Quay lại sàn</a></div>';
    return;
}

$lichsu = $daugiaModel->getLichSuDauGia($id_daugia);

include 'View/daugiachitiet.php';
?>
