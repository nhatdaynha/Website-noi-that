<?php
// CONTROLLER ADMIN: daugia.php (Quản trị sàn đấu giá, Điều phối Top 3 & Xem lịch sử người đã đấu giá)
$daugiaModel = new daugia();
$hanghoaModel = new hanghoa();

$act = $_GET['act'] ?? 'list';
$tab = $_GET['tab'] ?? 'sessions';
$return_to = $_GET['return_to'] ?? $_POST['return_to'] ?? 'daugia';

function redirectAuctionAdmin($return_to, $id, $msg, $isError = false) {
    $param = $isError ? 'err=' : 'msg=';
    if ($return_to === 'detail' && $id > 0) {
        header('Location: index.php?action=daugia_detail&id=' . $id . '&' . $param . urlencode($msg));
    } else {
        header('Location: index.php?action=daugia&' . $param . urlencode($msg));
    }
    exit();
}

// 1. Tạo phiên đấu giá mới
if ($act === 'create') {
    $id_sanpham = (int)($_POST['id_sanpham'] ?? 0);
    $gia_khoi_diem = (float)($_POST['gia_khoi_diem'] ?? 0);
    $buoc_gia = (float)($_POST['buoc_gia'] ?? 0);
    $gia_mua_ngay = !empty($_POST['gia_mua_ngay']) ? (float)$_POST['gia_mua_ngay'] : null;
    $thoi_gian_bat_dau = $_POST['thoi_gian_bat_dau'] ?? date('Y-m-d H:i:s');
    $thoi_gian_ket_thuc = $_POST['thoi_gian_ket_thuc'] ?? date('Y-m-d H:i:s', strtotime('+3 days'));
    $trang_thai = (int)($_POST['trang_thai'] ?? 1);

    if ($id_sanpham > 0 && $gia_khoi_diem > 0 && $buoc_gia > 0) {
        $daugiaModel->themPhien($id_sanpham, $gia_khoi_diem, $buoc_gia, $gia_mua_ngay, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $trang_thai);
    }
    header('Location: index.php?action=daugia&msg=' . urlencode('Đã khởi tạo phiên đấu giá mới thành công!'));
    exit();
}

// 2. Cập nhật phiên đấu giá
if ($act === 'edit') {
    $id = (int)($_POST['id_daugia'] ?? 0);
    $gia_khoi_diem = (float)($_POST['gia_khoi_diem'] ?? 0);
    $buoc_gia = (float)($_POST['buoc_gia'] ?? 0);
    $gia_mua_ngay = !empty($_POST['gia_mua_ngay']) ? (float)$_POST['gia_mua_ngay'] : null;
    $thoi_gian_bat_dau = $_POST['thoi_gian_bat_dau'] ?? date('Y-m-d H:i:s');
    $thoi_gian_ket_thuc = $_POST['thoi_gian_ket_thuc'] ?? date('Y-m-d H:i:s', strtotime('+3 days'));
    $trang_thai = (int)($_POST['trang_thai'] ?? 1);

    if ($id > 0 && $gia_khoi_diem > 0 && $buoc_gia > 0) {
        $daugiaModel->suaPhien($id, $gia_khoi_diem, $buoc_gia, $gia_mua_ngay, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $trang_thai);
    }
    redirectAuctionAdmin($return_to, $id, 'Đã cập nhật thông tin phiên đấu giá #DG-' . $id . '!');
}

// 3. Thay đổi trạng thái phiên
if ($act === 'change_status') {
    $id = (int)($_POST['id_daugia'] ?? 0);
    $trang_thai = (int)($_POST['trang_thai'] ?? 1);
    if ($id > 0) {
        $daugiaModel->doiTrangThai($id, $trang_thai);
    }
    header('Location: index.php?action=daugia_detail&id=' . $id . '&msg=' . urlencode('Đã cập nhật trạng thái phiên!'));
    exit();
}

// 4. Kết thúc sớm phiên đấu giá (Xác định Top 3, trao quyền 24h cho Hạng 1)
if ($act === 'end_early') {
    $id = (int)($_GET['id'] ?? $_POST['id_daugia'] ?? 0);
    if ($id > 0) {
        $res = $daugiaModel->ketThucSomPhien($id);
        redirectAuctionAdmin($return_to, $id, $res['message'], !$res['status']);
    }
}

// 5. Chuyển quyền mua cho Hạng 2 - Á Quân (Mua với GIÁ KHỞI ĐIỂM trong 12 giờ)
if ($act === 'pass_runner_up') {
    $id = (int)($_GET['id'] ?? $_POST['id_daugia'] ?? 0);
    $hours = (int)($_GET['hours'] ?? $_POST['hours'] ?? 12);
    if ($id > 0) {
        $res = $daugiaModel->chuyenQuyenHang2($id, $hours);
        redirectAuctionAdmin($return_to, $id, $res['message'], !$res['status']);
    }
}

// 6. Chuyển quyền mua cho Hạng 3 (Mua với GIÁ KHỞI ĐIỂM trong 6 giờ)
if ($act === 'pass_third_place') {
    $id = (int)($_GET['id'] ?? $_POST['id_daugia'] ?? 0);
    $hours = (int)($_GET['hours'] ?? $_POST['hours'] ?? 6);
    if ($id > 0) {
        $res = $daugiaModel->chuyenQuyenHang3($id, $hours);
        redirectAuctionAdmin($return_to, $id, $res['message'], !$res['status']);
    }
}

// 7. Khôi phục quyền mua cho Người thắng Hạng 1 (24 giờ với giá thắng cuộc)
if ($act === 'restore_winner') {
    $id = (int)($_GET['id'] ?? $_POST['id_daugia'] ?? 0);
    $hours = (int)($_GET['hours'] ?? $_POST['hours'] ?? 24);
    if ($id > 0) {
        $res = $daugiaModel->khoiPhucNguoiThang($id, $hours);
        redirectAuctionAdmin($return_to, $id, $res['message'], !$res['status']);
    }
}

// 8. Gia hạn / Cập nhật thời hạn thanh toán
if ($act === 'extend_deadline') {
    $id = (int)($_POST['id_daugia'] ?? $_GET['id'] ?? 0);
    $hours = (int)($_POST['hours'] ?? $_GET['hours'] ?? 24);
    if ($id > 0) {
        $res = $daugiaModel->giaHanThanhToan($id, $hours);
        redirectAuctionAdmin($return_to, $id, $res['message'], !$res['status']);
    }
}

// 9. Xóa phiên đấu giá
if ($act === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $daugiaModel->xoaPhien($id);
    }
    header('Location: index.php?action=daugia&msg=' . urlencode('Đã xóa phiên đấu giá thành công!'));
    exit();
}

// Lấy danh sách phiên và danh sách sản phẩm để chọn tạo phiên
$danhsach_phien = $daugiaModel->getPhienAll();
$danhsach_sp_daugia = $hanghoaModel->getHangHoaAll();

// Lấy dữ liệu Lịch sử người đã đấu giá (Thống kê theo người đấu & Toàn bộ nhật ký đặt giá)
$filter_kh = isset($_GET['id_khachhang']) ? (int)$_GET['id_khachhang'] : 0;
$filter_dg = isset($_GET['id_daugia']) ? (int)$_GET['id_daugia'] : 0;
$thongke_nguoi_dau = $daugiaModel->getThongKeNguoiDaDauGia();
$lichsu_toan_san = $daugiaModel->getTatCaLichSuNguoiDauGia($filter_kh, $filter_dg);

include __DIR__ . '/../View/daugia.php';
?>
