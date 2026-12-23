<?php
class hoadon {
    public function __construct() {}

    // Lấy tất cả hóa đơn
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

    // Lấy thông tin 1 hóa đơn
    public function getHoaDonById($id) {
        $db = new connect();
        $query = "SELECT h.*, k.ten_khachhang, k.email, k.dien_thoai 
                  FROM hoadon h 
                  LEFT JOIN khachhang k ON h.id_khachhang = k.id_khachhang 
                  WHERE h.id_hoadon = :id";
        return $db->getInstanceP($query, [':id' => $id]);
    }

    // Lấy chi tiết các sản phẩm trong hóa đơn
    public function getChiTietHoaDon($id) {
        $db = new connect();
        $query = "SELECT c.*, s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang 
                  FROM chitiet_hoadon c 
                  JOIN sanpham s ON c.id_sanpham = s.id_sanpham 
                  WHERE c.id_hoadon = :id";
        return $db->getListP($query, [':id' => $id]);
    }

    // Tạo đơn hàng mới từ trang Admin (nhập đơn hàng thủ công)
    public function taoHoaDonAdmin($id_khachhang, $ten_nguoi_nhan, $dien_thoai_nhan, $dia_chi_nhan, $ghi_chu, $phuong_thuc_tt, $trang_thai, $loai_don, $items = [], $tien_coc = 0, $con_lai = 0) {
        $db = new connect();
        
        $tong_tien = 0;
        foreach ($items as $item) {
            $tong_tien += ((float)$item['don_gia'] * (int)$item['so_luong']);
        }
        if ($tien_coc > 0 && $con_lai <= 0) {
            $con_lai = max(0, $tong_tien - $tien_coc);
        }

        $insertHD = "INSERT INTO hoadon (id_khachhang, ten_nguoi_nhan, dien_thoai_nhan, dia_chi_nhan, ghi_chu, ngay_dat, tong_tien, tien_coc, con_lai, phuong_thuc_tt, trang_thai, loai_don) 
                     VALUES (:id_kh, :ten, :sdt, :dc, :gc, NOW(), :tong, :tien_coc, :con_lai, :pt, :tt, :ld)";
        
        $db->execP($insertHD, [
            ':id_kh' => $id_khachhang,
            ':ten' => $ten_nguoi_nhan,
            ':sdt' => $dien_thoai_nhan,
            ':dc' => $dia_chi_nhan,
            ':gc' => $ghi_chu,
            ':tong' => $tong_tien,
            ':tien_coc' => $tien_coc,
            ':con_lai' => $con_lai,
            ':pt' => $phuong_thuc_tt,
            ':tt' => $trang_thai,
            ':ld' => $loai_don
        ]);

        $id_hoadon = $db->getLastInsertId();

        foreach ($items as $item) {
            $id_sp = (int)$item['id_sanpham'];
            $sl = (int)$item['so_luong'];
            $dg = (float)$item['don_gia'];
            $tt = $sl * $dg;

            $insertCT = "INSERT INTO chitiet_hoadon (id_hoadon, id_sanpham, so_luong, don_gia, thanh_tien) 
                         VALUES (:id_hd, :id_sp, :sl, :dg, :tt)";
            $db->execP($insertCT, [
                ':id_hd' => $id_hoadon,
                ':id_sp' => $id_sp,
                ':sl' => $sl,
                ':dg' => $dg,
                ':tt' => $tt
            ]);

            // Trừ tồn kho nếu có
            $db->execP("UPDATE sanpham SET so_luong_ton = GREATEST(0, so_luong_ton - :sl) WHERE id_sanpham = :id_sp", [
                ':sl' => $sl,
                ':id_sp' => $id_sp
            ]);
        }

        return $id_hoadon;
    }

    // Cập nhật trạng thái hóa đơn
    public function capNhatTrangThai($id, $trang_thai) {
        $db = new connect();
        $update = "UPDATE hoadon SET trang_thai = :tt WHERE id_hoadon = :id";
        return $db->execP($update, [':tt' => $trang_thai, ':id' => $id]);
    }

    // Xóa hóa đơn
    public function xoaHoaDon($id) {
        $db = new connect();
        $delete = "DELETE FROM hoadon WHERE id_hoadon = :id";
        return $db->execP($delete, [':id' => $id]);
    }

    // Ghi nhận thu tiền từng đợt lẻ tẻ (tiến độ thanh toán)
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

        $log_entry = " [ADMIN THU " . date('d/m/Y H:i') . ": +" . number_format($so_tien_thu, 0, ',', '.') . " đ (" . $phuong_thuc . ")";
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
