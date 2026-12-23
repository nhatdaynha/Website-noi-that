<?php
// CONTROLLER ADMIN: thongtin.php (Quản lý thông tin tiệm, hotline, email, địa chỉ showroom)
$thongtinModel = new thongtin();
$act = $_GET['act'] ?? 'list';

// 1. Thêm mới chi nhánh / thông tin tiệm
if ($act === 'add_action') {
    $ten_tiem = trim($_POST['ten_tiem'] ?? '');
    $hotline = trim($_POST['hotline'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dia_chi = trim($_POST['dia_chi'] ?? '');
    $gio_mo_cua = trim($_POST['gio_mo_cua'] ?? '');
    $gioi_thieu = trim($_POST['gioi_thieu'] ?? '');
    $la_chinh = isset($_POST['la_chinh']) ? 1 : 0;

    if (empty($ten_tiem) || empty($hotline) || empty($dia_chi)) {
        $_SESSION['flash_error'] = 'Vui lòng nhập đầy đủ tên cửa hàng, hotline và địa chỉ!';
    } else {
        $thongtinModel->themThongTin($ten_tiem, $hotline, $email, $dia_chi, $gio_mo_cua, $gioi_thieu, $la_chinh);
        $_SESSION['flash_success'] = 'Thêm thông tin cơ sở mới thành công!';
    }
    header('Location: index.php?action=thongtin');
    exit();
}

// 2. Cập nhật thông tin chi nhánh
if ($act === 'edit_action') {
    $id = (int)($_POST['id_thongtin'] ?? 0);
    $ten_tiem = trim($_POST['ten_tiem'] ?? '');
    $hotline = trim($_POST['hotline'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dia_chi = trim($_POST['dia_chi'] ?? '');
    $gio_mo_cua = trim($_POST['gio_mo_cua'] ?? '');
    $gioi_thieu = trim($_POST['gioi_thieu'] ?? '');
    $la_chinh = isset($_POST['la_chinh']) ? 1 : 0;

    if ($id <= 0 || empty($ten_tiem) || empty($hotline) || empty($dia_chi)) {
        $_SESSION['flash_error'] = 'Vui lòng nhập đầy đủ thông tin hợp lệ!';
    } else {
        $thongtinModel->capNhatThongTin($id, $ten_tiem, $hotline, $email, $dia_chi, $gio_mo_cua, $gioi_thieu, $la_chinh);
        $_SESSION['flash_success'] = 'Cập nhật thông tin cửa hàng thành công!';
    }
    header('Location: index.php?action=thongtin');
    exit();
}

// 3. Xóa chi nhánh
if ($act === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $res = $thongtinModel->xoaThongTin($id);
        if ($res['status']) {
            $_SESSION['flash_success'] = $res['message'];
        } else {
            $_SESSION['flash_error'] = $res['message'];
        }
    }
    header('Location: index.php?action=thongtin');
    exit();
}

// 4. Đặt làm cơ sở chính
if ($act === 'set_primary') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $thongtinModel->datLamChinh($id);
        $_SESSION['flash_success'] = 'Đã đặt cơ sở này làm thông tin chính trên Header & Footer!';
    }
    header('Location: index.php?action=thongtin');
    exit();
}

// 5. Hiển thị danh sách và form chỉnh sửa
$list_thongtin = $thongtinModel->getAllThongTin();
$edit_item = null;
if (isset($_GET['edit_id'])) {
    $edit_item = $thongtinModel->getThongTinById((int)$_GET['edit_id']);
}

include 'View/thongtin.php';
?>
