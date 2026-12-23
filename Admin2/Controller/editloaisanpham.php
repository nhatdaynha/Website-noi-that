<?php
// CONTROLLER ADMIN: editloaisanpham.php (Sửa danh mục)
$loaiModel = new loaisanpham();
$act = $_GET['act'] ?? 'edit';

if ($act === 'update') {
    $id = (int)($_POST['id_loai'] ?? 0);
    $ten_loai = trim($_POST['ten_loai'] ?? '');
    $mo_ta = trim($_POST['mo_ta'] ?? '');

    $hinh_anh = '';
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
        $fileExt = pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION);
        $fileName = 'cat_' . time() . '_' . rand(100, 999) . '.' . $fileExt;
        $target1 = __DIR__ . '/../../Content/imagetourdien/' . $fileName;
        $target2 = __DIR__ . '/../Content/imagetourdien/' . $fileName;
        
        move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target1);
        copy($target1, $target2);
        $hinh_anh = $fileName;
    }

    $loaiModel->suaLoai($id, $ten_loai, $mo_ta, $hinh_anh);
    header('Location: index.php?action=loaisanpham&msg=' . urlencode('Đã cập nhật danh mục thành công!'));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$loai = $loaiModel->getLoaiById($id);

include __DIR__ . '/../View/editloaisanpham.php';
?>
