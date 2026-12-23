<?php
// CONTROLLER ADMIN: edithanghoa.php (Thêm / Sửa sản phẩm kèm nhiều ảnh & video)
$hanghoaModel = new hanghoa();
$loaiModel = new loaisanpham();
$categories = $loaiModel->getLoaiAll();

$act = $_GET['act'] ?? 'add';
$is_edit = ($act === 'edit' || $act === 'update');
$error_msg = null;
$sp = [];

// Quét danh sách ảnh có sẵn trong thư mục Content/imagetourdien
$img_dir = __DIR__ . '/../../Content/imagetourdien/';
$available_images = [];
if (is_dir($img_dir)) {
    $files = scandir($img_dir);
    foreach ($files as $f) {
        if ($f !== '.' && $f !== '..' && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $f)) {
            $available_images[] = $f;
        }
    }
}

// Thêm mới
if ($act === 'create') {
    try {
        $ten_sanpham = trim($_POST['ten_sanpham'] ?? '');
        $id_loai = (int)($_POST['id_loai'] ?? 0);
        $gia_ban = (float)($_POST['gia_ban'] ?? 0);
        $gia_khoi_diem = (float)($_POST['gia_khoi_diem'] ?? 0);
        $so_luong_ton = (int)($_POST['so_luong_ton'] ?? 1);
        $chat_lieu = trim($_POST['chat_lieu'] ?? '');
        $tinh_trang = trim($_POST['tinh_trang'] ?? '');
        $kich_thuoc = trim($_POST['kich_thuoc'] ?? '');
        $xuat_xu = trim($_POST['xuat_xu'] ?? '');
        $loai_hinh = (int)($_POST['loai_hinh'] ?? 0);
        $noi_bat = isset($_POST['noi_bat']) ? 1 : 0;
        $mo_ta = trim($_POST['mo_ta'] ?? '');

        // Album nhiều ảnh phụ (Gallery) & Video
        $gallery_arr = [];
        if (!empty($_POST['gallery_json'])) {
            $decoded = json_decode($_POST['gallery_json'], true);
            if (is_array($decoded)) {
                $gallery_arr = array_values(array_filter($decoded));
            }
        } elseif (!empty($_POST['gallery']) && is_array($_POST['gallery'])) {
            $gallery_arr = array_values(array_filter($_POST['gallery']));
        }
        $hinh_anh_phu = !empty($gallery_arr) ? json_encode($gallery_arr, JSON_UNESCAPED_UNICODE) : null;
        $video_url = trim($_POST['video_url'] ?? '');
        $video_cover = trim($_POST['video_cover'] ?? '');

        if (empty($ten_sanpham)) {
            throw new Exception("Vui lòng nhập tên sản phẩm / món đồ gỗ.");
        }
        if ($id_loai <= 0) {
            throw new Exception("Vui lòng chọn danh mục phân loại.");
        }

        $hinh_anh = 'default_avatar.jpg';
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
            $fileExt = strtolower(pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($fileExt, $allowedExts)) {
                throw new Exception("Định dạng ảnh không hợp lệ (chỉ chấp nhận: jpg, jpeg, png, webp).");
            }
            $fileName = 'sp_' . time() . '_' . rand(100, 999) . '.' . $fileExt;
            $target1 = __DIR__ . '/../../Content/imagetourdien/' . $fileName;
            $target2 = __DIR__ . '/../Content/imagetourdien/' . $fileName;
            
            if (!is_dir(dirname($target1))) {
                mkdir(dirname($target1), 0777, true);
            }
            if (!is_dir(dirname($target2))) {
                mkdir(dirname($target2), 0777, true);
            }

            move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target1);
            if (file_exists($target1)) {
                copy($target1, $target2);
            }
            $hinh_anh = $fileName;
        }

        $hanghoaModel->themHangHoa($ten_sanpham, $id_loai, $gia_ban, $gia_khoi_diem, $hinh_anh, $chat_lieu, $tinh_trang, $kich_thuoc, $xuat_xu, $mo_ta, $so_luong_ton, $loai_hinh, $noi_bat, $hinh_anh_phu, $video_url, $video_cover);
        header('Location: index.php?action=hanghoa&msg=' . urlencode('Đã thêm sản phẩm mới thành công!'));
        exit();
    } catch (Throwable $e) {
        $error_msg = "Lỗi khi lưu sản phẩm: " . $e->getMessage();
        $sp = $_POST;
        $is_edit = false;
    }
}

// Cập nhật
if ($act === 'update') {
    try {
        $id = (int)($_POST['id_sanpham'] ?? 0);
        $ten_sanpham = trim($_POST['ten_sanpham'] ?? '');
        $id_loai = (int)($_POST['id_loai'] ?? 0);
        $gia_ban = (float)($_POST['gia_ban'] ?? 0);
        $gia_khoi_diem = (float)($_POST['gia_khoi_diem'] ?? 0);
        $so_luong_ton = (int)($_POST['so_luong_ton'] ?? 1);
        $chat_lieu = trim($_POST['chat_lieu'] ?? '');
        $tinh_trang = trim($_POST['tinh_trang'] ?? '');
        $kich_thuoc = trim($_POST['kich_thuoc'] ?? '');
        $xuat_xu = trim($_POST['xuat_xu'] ?? '');
        $loai_hinh = (int)($_POST['loai_hinh'] ?? 0);
        $noi_bat = isset($_POST['noi_bat']) ? 1 : 0;
        $mo_ta = trim($_POST['mo_ta'] ?? '');

        // Album nhiều ảnh phụ (Gallery) & Video
        $gallery_arr = [];
        if (!empty($_POST['gallery_json'])) {
            $decoded = json_decode($_POST['gallery_json'], true);
            if (is_array($decoded)) {
                $gallery_arr = array_values(array_filter($decoded));
            }
        } elseif (!empty($_POST['gallery']) && is_array($_POST['gallery'])) {
            $gallery_arr = array_values(array_filter($_POST['gallery']));
        }
        $hinh_anh_phu = !empty($gallery_arr) ? json_encode($gallery_arr, JSON_UNESCAPED_UNICODE) : null;
        $video_url = trim($_POST['video_url'] ?? '');
        $video_cover = trim($_POST['video_cover'] ?? '');

        if ($id <= 0) {
            throw new Exception("Không tìm thấy mã sản phẩm cần cập nhật.");
        }
        if (empty($ten_sanpham)) {
            throw new Exception("Vui lòng nhập tên sản phẩm.");
        }
        if ($id_loai <= 0) {
            throw new Exception("Vui lòng chọn danh mục phân loại.");
        }

        $hinh_anh = '';
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
            $fileExt = strtolower(pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($fileExt, $allowedExts)) {
                throw new Exception("Định dạng ảnh không hợp lệ (chỉ chấp nhận: jpg, jpeg, png, webp).");
            }
            $fileName = 'sp_' . time() . '_' . rand(100, 999) . '.' . $fileExt;
            $target1 = __DIR__ . '/../../Content/imagetourdien/' . $fileName;
            $target2 = __DIR__ . '/../Content/imagetourdien/' . $fileName;
            
            if (!is_dir(dirname($target1))) {
                mkdir(dirname($target1), 0777, true);
            }
            if (!is_dir(dirname($target2))) {
                mkdir(dirname($target2), 0777, true);
            }

            move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target1);
            if (file_exists($target1)) {
                copy($target1, $target2);
            }
            $hinh_anh = $fileName;
        }

        $hanghoaModel->suaHangHoa($id, $ten_sanpham, $id_loai, $gia_ban, $gia_khoi_diem, $hinh_anh, $chat_lieu, $tinh_trang, $kich_thuoc, $xuat_xu, $mo_ta, $so_luong_ton, $loai_hinh, $noi_bat, $hinh_anh_phu, $video_url, $video_cover);
        header('Location: index.php?action=hanghoa&msg=' . urlencode('Đã cập nhật sản phẩm thành công!'));
        exit();
    } catch (Throwable $e) {
        $error_msg = "Lỗi khi cập nhật sản phẩm: " . $e->getMessage();
        $sp = $_POST;
        if (!empty($_POST['hinh_anh_old'])) {
            $sp['hinh_anh'] = $_POST['hinh_anh_old'];
        }
        $is_edit = true;
    }
}

// Lấy sản phẩm để sửa (nếu act === 'edit')
if ($act === 'edit' && empty($sp)) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $sp = $hanghoaModel->getHangHoaById($id);
}

// Giải mã mảng gallery hiện có
$current_gallery = [];
if (!empty($sp['hinh_anh_phu'])) {
    $dec = json_decode($sp['hinh_anh_phu'], true);
    if (is_array($dec)) {
        $current_gallery = $dec;
    }
}

include __DIR__ . '/../View/edithanghoa.php';
?>