<?php
/**
 * ADMIN2 CONTROLLER: binhluan.php (Quản trị & Kiểm duyệt Bình luận / Đánh giá sản phẩm)
 */
$binhluanModel = new binhluan();
$act = $_GET['act'] ?? 'list';

// Giữ lại các tham số bộ lọc sau khi thực hiện thao tác
$filter_id_sp = isset($_GET['id_sanpham']) ? (int)$_GET['id_sanpham'] : 0;
$filter_sao = isset($_GET['so_sao']) ? (int)$_GET['so_sao'] : 0;
$filter_status = isset($_GET['status_filter']) ? trim($_GET['status_filter']) : 'all';
$filter_kw = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$active_tab = isset($_GET['tab']) ? trim($_GET['tab']) : 'all_comments';

$redirectUrl = "index.php?action=binhluan"
    . ($active_tab !== 'all_comments' ? "&tab=" . urlencode($active_tab) : "")
    . ($filter_id_sp > 0 ? "&id_sanpham=$filter_id_sp" : "")
    . ($filter_sao > 0 ? "&so_sao=$filter_sao" : "")
    . ($filter_status !== 'all' ? "&status_filter=" . urlencode($filter_status) : "")
    . ($filter_kw !== '' ? "&keyword=" . urlencode($filter_kw) : "");

// 1. Phản hồi bình luận khách hàng
if ($act === 'phan_hoi' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bl = isset($_POST['id_binhluan']) ? (int)$_POST['id_binhluan'] : 0;
    $noi_dung_ph = isset($_POST['phan_hoi_admin']) ? trim($_POST['phan_hoi_admin']) : '';
    if ($id_bl > 0) {
        $binhluanModel->phanHoiBinhLuan($id_bl, $noi_dung_ph);
        $_SESSION['admin_bl_msg'] = ($noi_dung_ph !== '')
            ? "Đã lưu phản hồi chính thức của Quản trị viên cho bình luận #$id_bl!"
            : "Đã gỡ phản hồi của Quản trị viên khỏi bình luận #$id_bl!";
    }
    header("Location: $redirectUrl");
    exit();
}

// 2. Xóa nhanh phản hồi của QTV
if ($act === 'xoa_phan_hoi') {
    $id_bl = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id_bl > 0) {
        $binhluanModel->phanHoiBinhLuan($id_bl, '');
        $_SESSION['admin_bl_msg'] = "Đã xóa phản hồi của Quản trị viên tại bình luận #$id_bl!";
    }
    header("Location: $redirectUrl");
    exit();
}

// 3. Đổi trạng thái kiểm duyệt (1: Hiển thị, 0: Đang ẩn, 2: Vi phạm/Spam)
if ($act === 'doi_trang_thai') {
    $id_bl = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $status = isset($_GET['status']) ? (int)$_GET['status'] : 1;
    if ($id_bl > 0) {
        $binhluanModel->capNhatTrangThai($id_bl, $status);
        $label = ($status === 1) ? 'Hiển thị công khai' : (($status === 0) ? 'Tạm ẩn' : 'Đánh dấu Vi phạm / Spam');
        $_SESSION['admin_bl_msg'] = "Đã chuyển trạng thái bình luận #$id_bl sang: $label!";
    }
    header("Location: $redirectUrl");
    exit();
}

// 4. Bật / Tắt xác thực "Đã mua hàng"
if ($act === 'toggle_verified') {
    $id_bl = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id_bl > 0) {
        $binhluanModel->doiTrangThaiDaMua($id_bl);
        $_SESSION['admin_bl_msg'] = "Đã cập nhật nhãn xác thực mua hàng cho bình luận #$id_bl!";
    }
    header("Location: $redirectUrl");
    exit();
}

// 5. Sửa nội dung / số sao bình luận
if ($act === 'sua_binhluan' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bl = isset($_POST['id_binhluan']) ? (int)$_POST['id_binhluan'] : 0;
    $so_sao = isset($_POST['so_sao']) ? (int)$_POST['so_sao'] : 5;
    $noi_dung = isset($_POST['noi_dung']) ? trim($_POST['noi_dung']) : '';
    $trang_thai = isset($_POST['trang_thai']) ? (int)$_POST['trang_thai'] : 1;
    if ($id_bl > 0 && $noi_dung !== '') {
        $binhluanModel->suaNoiDungBinhLuanAdmin($id_bl, $so_sao, $noi_dung, $trang_thai);
        $_SESSION['admin_bl_msg'] = "Đã cập nhật nội dung bình luận #$id_bl thành công!";
    }
    header("Location: $redirectUrl");
    exit();
}

// 6. Xóa vĩnh viễn 1 bình luận
if ($act === 'xoa') {
    $id_bl = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id_bl > 0) {
        $binhluanModel->xoaBinhLuan($id_bl);
        $_SESSION['admin_bl_msg'] = "Đã xóa vĩnh viễn bình luận #$id_bl khỏi hệ thống!";
    }
    header("Location: $redirectUrl");
    exit();
}

// 7. Xóa toàn bộ bình luận vi phạm/spam
if ($act === 'xoa_vi_pham') {
    $binhluanModel->xoaTatCaBinhLuanViPham();
    $_SESSION['admin_bl_msg'] = "Đã dọn sạch toàn bộ các bình luận bị đánh dấu Vi phạm / Spam!";
    header("Location: $redirectUrl");
    exit();
}

// Dữ liệu hiển thị ra View
$kpi_binhluan = $binhluanModel->getThongKeTongQuan();
$danhsach_sp_filter = $binhluanModel->getDanhSachSanPhamFilter();
$danhsach_binhluan = $binhluanModel->getDanhSachBinhLuanAdmin($filter_id_sp, $filter_sao, $filter_status, $filter_kw);
$thongke_theo_sp = $binhluanModel->getThongKeBinhLuanTheoSanPham();

include 'View/binhluan.php';
?>

