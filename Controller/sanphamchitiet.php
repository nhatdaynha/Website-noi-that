<?php
// CONTROLLER: sanphamchitiet.php (Chi tiết sản phẩm chuẩn đồ cổ)
$hanghoaModel = new hanghoa();
$thongtinModel = new thongtin();
$store_info = $thongtinModel->getThongTinChinh();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?action=sanpham');
    exit();
}

// Tăng lượt xem
$hanghoaModel->tangLuotXem($id);

// Lấy thông tin chi tiết
$sp = $hanghoaModel->getHangHoaDetail($id);

if (!$sp) {
    echo '<div class="container my-5 alert alert-danger">Sản phẩm không tồn tại! <a href="index.php?action=sanpham">Quay lại danh sách</a></div>';
    return;
}

// Lấy sản phẩm cùng loại
$sp_cungloai = $hanghoaModel->getHangHoaCungLoai($sp['id_loai'], $id, 4);

// Giá gốc niêm yết (gạch ngang ưu đãi)
$gia_goc = 0;
if ($sp['gia_ban'] > 0) {
    $gia_goc = ceil(($sp['gia_ban'] * 1.06) / 100000) * 100000;
}

// Xây dựng bộ sưu tập ảnh (Gallery)
$gallery_items = [];

// 1. Ảnh chính
if (!empty($sp['hinh_anh'])) {
    $gallery_items[] = [
        'full' => 'Content/imagetourdien/' . $sp['hinh_anh'],
        'thumb' => 'Content/imagetourdien/' . $sp['hinh_anh'],
        'title' => $sp['ten_sanpham'] . ' (Tổng thể tác phẩm)'
    ];
}

// 2. Nạp album ảnh chi tiết từ Database (hinh_anh_phu JSON)
$has_custom_gallery = false;
if (!empty($sp['hinh_anh_phu'])) {
    $extra_imgs = json_decode($sp['hinh_anh_phu'], true);
    if (is_array($extra_imgs) && !empty($extra_imgs)) {
        $has_custom_gallery = true;
        foreach ($extra_imgs as $idx => $imgFile) {
            if ($imgFile === $sp['hinh_anh']) continue;
            $fullPath = __DIR__ . '/../Content/imagetourdien/' . $imgFile;
            if (file_exists($fullPath)) {
                $gallery_items[] = [
                    'full' => 'Content/imagetourdien/' . $imgFile,
                    'thumb' => 'Content/imagetourdien/' . $imgFile,
                    'title' => $sp['ten_sanpham'] . ' (Góc chụp chi tiết ' . ($idx + 1) . ')'
                ];
            }
        }
    }
}

// 3. Fallback cho bộ Trường kỷ nếu chưa cấu hình trong DB
if (!$has_custom_gallery) {
    $is_truong_ky = (mb_stripos($sp['ten_sanpham'], 'trường kỷ') !== false);
    if ($is_truong_ky) {
        $extra_list = [
            ['file' => 'truong_ky_co_do_xuong.jpg', 'thumb' => 'thumb_1.jpg', 'title' => 'Toàn cảnh bộ trường kỷ đại tại cơ sở'],
            ['file' => 'truong_ky_co_do_doan.jpg', 'thumb' => 'thumb_2.jpg', 'title' => 'Đoản ghế dài 2m đục tích cổ đồ'],
            ['file' => 'truong_ky_co_do_tua.jpg', 'thumb' => 'thumb_3.jpg', 'title' => 'Cận cảnh lô tựa tam cấp và tích cổ đồ'],
            ['file' => 'truong_ky_co_do_ban.jpg', 'thumb' => 'thumb_4.jpg', 'title' => 'Bàn đại kích thước 1m50 x 70cm có sàn trà'],
            ['file' => 'truong_ky_co_do_chan.jpg', 'thumb' => 'thumb_5.jpg', 'title' => 'Chân ghế vuông 12cm đục dơi ngậm chữ thọ'],
            ['file' => 'truong_ky_co_do_doan.jpg', 'thumb' => 'thumb_6.jpg', 'title' => 'Khung tựa tay bo cong mềm mại'],
            ['file' => 'truong_ky_co_do_tua.jpg', 'thumb' => 'thumb_7.jpg', 'title' => 'Hàng con tiện đều đặn và móc mỏ'],
            ['file' => 'truong_ky_co_do_xuong.jpg', 'thumb' => 'thumb_8.jpg', 'title' => 'Góc nghiêng bệ vệ của bộ bàn ghế'],
        ];

        foreach ($extra_list as $ex) {
            $fullPath = __DIR__ . '/../Content/imagetourdien/' . $ex['file'];
            $thumbPath = __DIR__ . '/../Content/imagetourdien/' . $ex['thumb'];
            if (file_exists($fullPath)) {
                $gallery_items[] = [
                    'full' => 'Content/imagetourdien/' . $ex['file'],
                    'thumb' => file_exists($thumbPath) ? 'Content/imagetourdien/' . $ex['thumb'] : 'Content/imagetourdien/' . $ex['file'],
                    'title' => $ex['title']
                ];
            }
        }
    }
}

// Xử lý Video sản phẩm
$video_url = trim($sp['video_url'] ?? '');
if (empty($video_url)) {
    $video_url = 'https://www.youtube.com/watch?v=kXYiU_JCYtU';
}

// Chuyển link YouTube thành dạng Embed
$video_embed_url = 'https://www.youtube-nocookie.com/embed/kXYiU_JCYtU';
if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $matches)) {
    $video_embed_url = 'https://www.youtube-nocookie.com/embed/' . $matches[1];
}

$video_cover = 'Content/imagetourdien/video_cover_truong_ky.jpg';
if (!empty($sp['video_cover']) && file_exists(__DIR__ . '/../Content/imagetourdien/' . $sp['video_cover'])) {
    $video_cover = 'Content/imagetourdien/' . $sp['video_cover'];
}

$has_video = true;

// ==============================================================================
// XỬ LÝ BÌNH LUẬN & ĐÁNH GIÁ SẢN PHẨM (MVC & OOP)
// ==============================================================================
$binhluanModel = new binhluan();
$current_user_id = isset($_SESSION['id_khachhang']) ? (int)$_SESSION['id_khachhang'] : 0;
$is_admin_viewer = ((isset($_SESSION['vai_tro']) && (int)$_SESSION['vai_tro'] === 1) || isset($_SESSION['admin_id']));
$act_bl = $_GET['act'] ?? '';

if ($act_bl === 'gui_binhluan' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($current_user_id <= 0 && isset($_SESSION['admin_id'])) {
        $current_user_id = (int)$_SESSION['admin_id'];
    }
    if ($current_user_id <= 0) {
        $_SESSION['flash_comment_err'] = 'Vui lòng đăng nhập tài khoản để gửi đánh giá và bình luận sản phẩm!';
    } else {
        $so_sao = isset($_POST['so_sao']) ? (int)$_POST['so_sao'] : 5;
        $noi_dung = isset($_POST['noi_dung']) ? trim($_POST['noi_dung']) : '';
        if ($noi_dung === '') {
            $_SESSION['flash_comment_err'] = 'Nội dung bình luận không được để trống!';
        } else {
            $binhluanModel->themBinhLuan($id, $current_user_id, $so_sao, $noi_dung);
            $_SESSION['flash_comment_msg'] = 'Cảm ơn quý khách đã gửi đánh giá và nhận xét cho tác phẩm!';
        }
    }
    header("Location: index.php?action=sanphamchitiet&id=$id#khuVucBinhLuan");
    exit();
}

if ($act_bl === 'sua_binhluan' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bl = isset($_POST['id_binhluan']) ? (int)$_POST['id_binhluan'] : 0;
    $so_sao = isset($_POST['so_sao']) ? (int)$_POST['so_sao'] : 5;
    $noi_dung = isset($_POST['noi_dung']) ? trim($_POST['noi_dung']) : '';
    if ($id_bl > 0 && $current_user_id > 0 && $noi_dung !== '') {
        $binhluanModel->suaBinhLuanCuaToi($id_bl, $current_user_id, $so_sao, $noi_dung);
        $_SESSION['flash_comment_msg'] = 'Đã cập nhật nội dung đánh giá của bạn!';
    }
    header("Location: index.php?action=sanphamchitiet&id=$id#khuVucBinhLuan");
    exit();
}

if ($act_bl === 'xoa_binhluan') {
    $id_bl = isset($_GET['id_bl']) ? (int)$_GET['id_bl'] : 0;
    if ($id_bl > 0 && ($current_user_id > 0 || $is_admin_viewer)) {
        $binhluanModel->xoaBinhLuan($id_bl, $current_user_id, $is_admin_viewer);
        $_SESSION['flash_comment_msg'] = 'Đã xóa bình luận thành công!';
    }
    header("Location: index.php?action=sanphamchitiet&id=$id#khuVucBinhLuan");
    exit();
}

if ($act_bl === 'admin_phan_hoi' && $_SERVER['REQUEST_METHOD'] === 'POST' && $is_admin_viewer) {
    $id_bl = isset($_POST['id_binhluan']) ? (int)$_POST['id_binhluan'] : 0;
    $phan_hoi = isset($_POST['phan_hoi_admin']) ? trim($_POST['phan_hoi_admin']) : '';
    if ($id_bl > 0) {
        $binhluanModel->capNhatPhanHoiAdmin($id_bl, $phan_hoi);
        $_SESSION['flash_comment_msg'] = 'Đã cập nhật phản hồi chính thức của Quản trị viên!';
    }
    header("Location: index.php?action=sanphamchitiet&id=$id#khuVucBinhLuan");
    exit();
}

if ($act_bl === 'admin_toggle_status' && $is_admin_viewer) {
    $id_bl = isset($_GET['id_bl']) ? (int)$_GET['id_bl'] : 0;
    $new_status = isset($_GET['status']) ? (int)$_GET['status'] : 1;
    if ($id_bl > 0) {
        $binhluanModel->doiTrangThaiBinhLuan($id_bl, $new_status);
        $_SESSION['flash_comment_msg'] = ($new_status === 1) ? 'Đã duyệt hiển thị bình luận!' : 'Đã ẩn bình luận khỏi trang công khai!';
    }
    header("Location: index.php?action=sanphamchitiet&id=$id#khuVucBinhLuan");
    exit();
}

if ($act_bl === 'like_binhluan') {
    $id_bl = isset($_GET['id_bl']) ? (int)$_GET['id_bl'] : 0;
    if ($id_bl > 0) {
        $binhluanModel->tangLuotHuuIch($id_bl);
    }
    header("Location: index.php?action=sanphamchitiet&id=$id#khuVucBinhLuan");
    exit();
}

$star_filter = isset($_GET['star_filter']) ? (int)$_GET['star_filter'] : 0;
$thongke_danhgia = $binhluanModel->getThongKeDanhGiaSanPham($id);
$danhsach_binhluan = $binhluanModel->getBinhLuanBySanPham($id, $star_filter, $is_admin_viewer, $current_user_id);

include 'View/sanphamchitiet.php';
?>