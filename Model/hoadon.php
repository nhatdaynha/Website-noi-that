<?php
class hoadon {
    public function __construct() {}

    // Lấy tất cả hóa đơn (Admin hoặc Báo cáo)
    public function getHoaDonAll($status = -1) {
        $db = new connect();
        $where = "";
        $params = [];
        if ($status >= 0) {
            $where = " WHERE h.trang_thai = :st ";
            $params[':st'] = $status;
        }

        $select = "SELECT h.*, k.ten_khachhang, k.email, k.dien_thoai 
                   FROM hoadon h 
                   LEFT JOIN khachhang k ON h.id_khachhang = k.id_khachhang 
                   $where 
                   ORDER BY h.id_hoadon DESC";
        return $db->getListP($select, $params);
    }

    // Tạo đơn hàng mới (Hỗ trợ chính sách đặt cọc trước cho nội thất giá trị cao)
    public function taoHoaDon($id_khachhang, $ten, $sdt, $dia_chi, $ghi_chu, $tong_tien, $phuong_thuc = 'COD', $loai_don = 0, $tien_coc = 0, $con_lai = 0) {
        $db = new connect();
        $da_thanh_toan = (float)$tien_coc;
        if ($tien_coc > 0 && $con_lai <= 0) {
            $con_lai = max(0, (float)$tong_tien - (float)$tien_coc);
        }
        $query = "INSERT INTO hoadon (id_khachhang, ten_nguoi_nhan, dien_thoai_nhan, dia_chi_nhan, ghi_chu, tong_tien, tien_coc, da_thanh_toan, con_lai, phuong_thuc_tt, trang_thai, loai_don, ngay_dat) 
                  VALUES (:id_kh, :ten, :sdt, :dia_chi, :note, :tong, :tien_coc, :da_tt, :con_lai, :pt, 0, :loai, NOW())";
        
        $params = [
            ':id_kh' => $id_khachhang,
            ':ten' => $ten,
            ':sdt' => $sdt,
            ':dia_chi' => $dia_chi,
            ':note' => $ghi_chu,
            ':tong' => $tong_tien,
            ':tien_coc' => $tien_coc,
            ':da_tt' => $da_thanh_toan,
            ':con_lai' => $con_lai,
            ':pt' => $phuong_thuc,
            ':loai' => $loai_don
        ];

        if ($db->execP($query, $params)) {
            return $db->getLastInsertId();
        }
        return false;
    }

    // Thêm chi tiết hóa đơn
    public function taoChiTietHoaDon($id_hoadon, $id_sanpham, $soluong, $dongia, $thanhtien) {
        $db = new connect();
        $query = "INSERT INTO chitiet_hoadon (id_hoadon, id_sanpham, so_luong, don_gia, thanh_tien) 
                  VALUES (:id_hd, :id_sp, :sl, :dg, :tt)";
        return $db->execP($query, [
            ':id_hd' => $id_hoadon,
            ':id_sp' => $id_sanpham,
            ':sl' => $soluong,
            ':dg' => $dongia,
            ':tt' => $thanhtien
        ]);
    }

    // Lấy thông tin 1 hóa đơn
    public function getHoaDonById($id_hoadon) {
        $db = new connect();
        $query = "SELECT h.*, k.ten_khachhang, k.email 
                  FROM hoadon h 
                  JOIN khachhang k ON h.id_khachhang = k.id_khachhang 
                  WHERE h.id_hoadon = :id";
        return $db->getInstanceP($query, [':id' => $id_hoadon]);
    }

    // Lấy chi tiết các sản phẩm trong hóa đơn
    public function getChiTietHoaDon($id_hoadon) {
        $db = new connect();
        $query = "SELECT c.*, s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang 
                  FROM chitiet_hoadon c 
                  JOIN sanpham s ON c.id_sanpham = s.id_sanpham 
                  WHERE c.id_hoadon = :id";
        return $db->getListP($query, [':id' => $id_hoadon]);
    }

    // Lấy danh sách hóa đơn của 1 khách hàng
    public function getHoaDonByKhachHang($id_khachhang) {
        $db = new connect();
        $query = "SELECT * FROM hoadon 
                  WHERE id_khachhang = :id 
                  ORDER BY id_hoadon DESC";
        return $db->getListP($query, [':id' => $id_khachhang]);
    }

    // Hủy hóa đơn (nếu trạng thái là 0 - chờ xác nhận)
    public function huyHoaDon($id_hoadon, $id_khachhang) {
        $db = new connect();
        $query = "UPDATE hoadon SET trang_thai = 4 
                  WHERE id_hoadon = :id_hd AND id_khachhang = :id_kh AND trang_thai = 0";
        return $db->execP($query, [':id_hd' => $id_hoadon, ':id_kh' => $id_khachhang]);
    }

    // Ghi nhận thu tiền từng đợt (hỗ trợ thanh toán lẻ tẻ / trả dần theo tiến độ mộc)
    public function ghiNhanThuTienDot($id_hoadon, $so_tien_thu, $phuong_thuc = 'Chuyển khoản', $ghi_chu_dot = '') {
        $db = new connect();
        $current = $this->getHoaDonById($id_hoadon);
        if (!$current) return false;

        $so_tien_thu = (float)$so_tien_thu;
        if ($so_tien_thu <= 0) return false;

        $tong_tien = (float)$current['tong_tien'];
        $da_tt_cu = (float)($current['da_thanh_toan'] ?? $current['tien_coc'] ?? 0);
        $da_tt_moi = min($tong_tien, $da_tt_cu + $so_tien_thu);
        $con_lai_moi = max(0, $tong_tien - $da_tt_moi);

        $log_entry = " [ĐỢT THU " . date('d/m/Y H:i') . ": +" . number_format($so_tien_thu, 0, ',', '.') . " đ (" . $phuong_thuc . ")";
        if (!empty($ghi_chu_dot)) {
            $log_entry .= " - " . $ghi_chu_dot;
        }
        if ($con_lai_moi <= 0) {
            $log_entry .= " => ĐÃ TẤT TOÁN ĐỦ 100%]";
        } else {
            $log_entry .= " => Còn nợ lại: " . number_format($con_lai_moi, 0, ',', '.') . " đ]";
        }

        $new_note = trim(($current['ghi_chu'] ?? '') . $log_entry);
        $update = "UPDATE hoadon SET da_thanh_toan = :da_tt, con_lai = :con_lai, ghi_chu = :gc WHERE id_hoadon = :id";
        return $db->execP($update, [
            ':da_tt' => $da_tt_moi,
            ':con_lai' => $con_lai_moi,
            ':gc' => $new_note,
            ':id' => $id_hoadon
        ]);
    }

    // Xác nhận tất toán toàn bộ số tiền còn lại
    public function tatToanHoaDon($id_hoadon, $phuong_thuc = 'Chuyển khoản') {
        $current = $this->getHoaDonById($id_hoadon);
        if (!$current) return false;
        $con_lai = (float)$current['con_lai'];
        if ($con_lai <= 0) return true;
        return $this->ghiNhanThuTienDot($id_hoadon, $con_lai, $phuong_thuc, 'Tất toán toàn bộ nợ');
    }

    // Khách hàng thông báo đã chuyển khoản nốt hoặc chuyển một phần tiền đợt này
    public function thongBaoThanhToanNot($id_hoadon, $so_tien_bao = 0, $ghi_chu_khach = '') {
        $db = new connect();
        $current = $this->getHoaDonById($id_hoadon);
        if (!$current) return false;

        $so_tien_bao = (float)$so_tien_bao;
        if ($so_tien_bao <= 0) {
            $so_tien_bao = (float)$current['con_lai'];
        }

        $append = " [KHÁCH BÁO ĐÃ CHUYỂN ĐỢT NÀY: " . number_format($so_tien_bao, 0, ',', '.') . " đ - " . date('d/m/Y H:i') . "]";
        if (!empty($ghi_chu_khach)) {
            $append .= " (Khách nhắn: " . $ghi_chu_khach . ")";
        }
        $new_note = trim(($current['ghi_chu'] ?? '') . $append);
        $update = "UPDATE hoadon SET ghi_chu = :gc WHERE id_hoadon = :id";
        return $db->execP($update, [':gc' => $new_note, ':id' => $id_hoadon]);
    }
}
?>
