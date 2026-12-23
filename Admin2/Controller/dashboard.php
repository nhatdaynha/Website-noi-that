<?php
// CONTROLLER ADMIN: dashboard.php (Bảng điều khiển tổng quan)
$thongkeModel = new thongke();
$hoadonModel = new hoadon();
$daugiaModel = new daugia();

$kpi = $thongkeModel->getThongKeTongQuan();

// Dữ liệu biểu đồ doanh thu theo tháng
$revenue_months = $thongkeModel->getDoanhThu6Thang();
$chart_labels = [];
$chart_data = [];

if (!empty($revenue_months)) {
    foreach ($revenue_months as $row) {
        $chart_labels[] = 'Tháng ' . $row['thang'];
        $chart_data[] = (float)$row['doanh_thu'];
    }
} else {
    $chart_labels = ['Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8'];
    $chart_data = [15000000, 28000000, 45000000, 32000000, 58000000, $kpi['tong_doanh_thu']];
}

// Dữ liệu biểu đồ cơ cấu danh mục
$category_rev = $thongkeModel->getDoanhThuTheoLoai();
$cat_labels = [];
$cat_data = [];

if (!empty($category_rev)) {
    foreach ($category_rev as $cat) {
        $cat_labels[] = $cat['ten_loai'];
        $cat_data[] = (float)$cat['tong_tien'];
    }
} else {
    $cat_labels = ['Bàn ghế', 'Tủ kệ', 'Bàn ăn', 'Giường sập', 'Đồng hồ', 'Tượng phong thủy'];
    $cat_data = [45000000, 25000000, 28000000, 52000000, 18000000, 22000000];
}

// Đơn hàng gần đây
$all_orders = $hoadonModel->getHoaDonAll();
$recent_orders = array_slice($all_orders, 0, 5);

// Phiên đấu giá đang mở
$all_auctions = $daugiaModel->getPhienAll();
$active_auctions = array_filter($all_auctions, function($item) {
    return $item['trang_thai'] == 1;
});
$active_auctions = array_slice($active_auctions, 0, 4);

include __DIR__ . '/../View/dashboard.php';
?>
