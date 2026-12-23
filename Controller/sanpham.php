<?php
// CONTROLLER: sanpham.php (Danh sách sản phẩm mua ngay)
$loaiModel = new loaisanpham();
$categories = $loaiModel->getLoai();

$hanghoaModel = new hanghoa();
$phantrangModel = new phantrang();

$id_loai = isset($_GET['id_loai']) ? (int)$_GET['id_loai'] : 0;
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$price_range = isset($_GET['price_range']) ? trim($_GET['price_range']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : '';

$limit = 9;

if (!empty($keyword)) {
    $total_records = $hanghoaModel->countSearchHangHoa($keyword, $id_loai);
    $total_pages = $phantrangModel->findPage($total_records, $limit);
    $start = $phantrangModel->findStart($limit);
    $current_page = (int)($_GET['page'] ?? 1);
    $danhsach_sp = $hanghoaModel->searchHangHoa($keyword, $id_loai, $start, $limit);
} else {
    $total_records = $hanghoaModel->countHangHoaDirect($id_loai, $price_range);
    $total_pages = $phantrangModel->findPage($total_records, $limit);
    $start = $phantrangModel->findStart($limit);
    $current_page = (int)($_GET['page'] ?? 1);
    $danhsach_sp = $hanghoaModel->getHangHoaDirect($start, $limit, $id_loai, $sort, $price_range);
}

include 'View/sanpham.php';
?>
