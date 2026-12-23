<?php
class thongke {
    public function __construct() {}

    // Lấy tổng quan các chỉ số KPI
    public function getThongKeTongQuan() {
        $db = new connect();
        
        // Tổng doanh thu từ đơn hàng đã xác nhận/giao/hoàn thành (trang_thai in 1,2,3)
        $qRevenue = "SELECT SUM(tong_tien) as tong_doanh_thu FROM hoadon WHERE trang_thai IN (1, 2, 3)";
        $rowRevenue = $db->getInstance($qRevenue);
        
        // Tổng số đơn hàng
        $qOrders = "SELECT COUNT(*) as tong_don_hang, 
                           SUM(CASE WHEN trang_thai = 0 THEN 1 ELSE 0 END) as don_cho_duyet,
                           SUM(CASE WHEN trang_thai = 3 THEN 1 ELSE 0 END) as don_hoan_thanh
                    FROM hoadon";
        $rowOrders = $db->getInstance($qOrders);

        // Tổng số sản phẩm
        $qProducts = "SELECT COUNT(*) as tong_san_pham FROM sanpham";
        $rowProducts = $db->getInstance($qProducts);

        // Thống kê đấu giá
        $qAuctions = "SELECT COUNT(*) as tong_phien,
                             SUM(CASE WHEN trang_thai = 1 THEN 1 ELSE 0 END) as phien_dang_chay,
                             SUM(CASE WHEN trang_thai = 2 THEN 1 ELSE 0 END) as phien_thanh_cong
                      FROM phien_daugia";
        $rowAuctions = $db->getInstance($qAuctions);

        // Tổng số khách hàng
        $qUsers = "SELECT COUNT(*) as tong_khach_hang FROM khachhang WHERE vai_tro = 0";
        $rowUsers = $db->getInstance($qUsers);

        return [
            'tong_doanh_thu' => $rowRevenue['tong_doanh_thu'] ?? 0,
            'tong_don_hang' => $rowOrders['tong_don_hang'] ?? 0,
            'don_cho_duyet' => $rowOrders['don_cho_duyet'] ?? 0,
            'don_hoan_thanh' => $rowOrders['don_hoan_thanh'] ?? 0,
            'tong_san_pham' => $rowProducts['tong_san_pham'] ?? 0,
            'tong_phien' => $rowAuctions['tong_phien'] ?? 0,
            'phien_dang_chay' => $rowAuctions['phien_dang_chay'] ?? 0,
            'phien_thanh_cong' => $rowAuctions['phien_thanh_cong'] ?? 0,
            'tong_khach_hang' => $rowUsers['tong_khach_hang'] ?? 0
        ];
    }

    // Doanh thu theo 6 tháng gần nhất (dùng vẽ biểu đồ Chart.js)
    public function getDoanhThu6Thang() {
        $db = new connect();
        $query = "SELECT DATE_FORMAT(ngay_dat, '%m/%Y') as thang, 
                         SUM(tong_tien) as doanh_thu 
                  FROM hoadon 
                  WHERE trang_thai IN (1, 2, 3) 
                  GROUP BY DATE_FORMAT(ngay_dat, '%m/%Y') 
                  ORDER BY MIN(ngay_dat) ASC 
                  LIMIT 6";
        return $db->getList($query);
    }

    // Doanh thu theo từng danh mục loại sản phẩm
    public function getDoanhThuTheoLoai() {
        $db = new connect();
        $query = "SELECT l.ten_loai, SUM(c.thanh_tien) as tong_tien 
                  FROM chitiet_hoadon c 
                  JOIN sanpham s ON c.id_sanpham = s.id_sanpham 
                  JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                  JOIN hoadon h ON c.id_hoadon = h.id_hoadon 
                  WHERE h.trang_thai IN (1, 2, 3) 
                  GROUP BY l.id_loai, l.ten_loai 
                  ORDER BY tong_tien DESC";
        return $db->getList($query);
    }

    // Top 5 sản phẩm bán chạy nhất
    public function getTopSanPham() {
        $db = new connect();
        $query = "SELECT s.id_sanpham, s.ten_sanpham, s.hinh_anh, s.gia_ban, 
                         SUM(c.so_luong) as da_ban, SUM(c.thanh_tien) as tong_doanh_thu 
                  FROM chitiet_hoadon c 
                  JOIN sanpham s ON c.id_sanpham = s.id_sanpham 
                  JOIN hoadon h ON c.id_hoadon = h.id_hoadon 
                  WHERE h.trang_thai IN (1, 2, 3) 
                  GROUP BY s.id_sanpham 
                  ORDER BY da_ban DESC 
                  LIMIT 5";
        return $db->getList($query);
    }
}
?>
