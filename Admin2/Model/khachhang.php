<?php
class khachhang {
    public function __construct() {}

    // Lấy tất cả khách hàng (Kèm thống kê đơn mua, tổng lượt đấu giá, số phiên tham gia & số phiên thắng)
    public function getKhachHangAll() {
        $db = new connect();
        $select = "SELECT k.*, 
                          COUNT(DISTINCT h.id_hoadon) as tong_don,
                          COUNT(DISTINCT ls.id_lichsu) as tong_luot_dau,
                          COUNT(DISTINCT ls.id_daugia) as so_phien_dau,
                          (SELECT COUNT(*) FROM phien_daugia p WHERE p.id_nguoi_thang = k.id_khachhang AND p.trang_thai = 2) as so_phien_thang
                   FROM khachhang k 
                   LEFT JOIN hoadon h ON k.id_khachhang = h.id_khachhang 
                   LEFT JOIN lichsu_daugia ls ON k.id_khachhang = ls.id_khachhang 
                   GROUP BY k.id_khachhang 
                   ORDER BY k.vai_tro DESC, k.id_khachhang DESC";
        return $db->getList($select);
    }

    // Lấy thông tin chi tiết 1 khách hàng
    public function getKhachHangById($id) {
        $db = new connect();
        $sql = "SELECT * FROM khachhang WHERE id_khachhang = :id";
        return $db->getInstanceP($sql, [':id' => $id]);
    }

    // Lấy toàn bộ lịch sử đặt giá của 1 khách hàng cụ thể cho Admin kiểm tra
    public function getLichSuDauGiaByKhachHang($id_khachhang) {
        $db = new connect();
        $sql = "SELECT ls.*,
                       d.gia_khoi_diem, d.buoc_gia, d.gia_hien_tai, d.trang_thai as trang_thai_phien,
                       d.id_nguoi_thang, d.id_hang_2, d.id_hang_3, d.id_nguoi_duoc_mua, d.loai_nguoi_mua, d.trang_thai_tt,
                       d.thoi_gian_bat_dau, d.thoi_gian_ket_thuc,
                       s.id_sanpham, s.ten_sanpham, s.hinh_anh, s.chat_lieu,
                       (SELECT id_khachhang FROM lichsu_daugia l2 WHERE l2.id_daugia = ls.id_daugia ORDER BY l2.gia_dat DESC, l2.id_lichsu ASC LIMIT 1) as id_nguoi_dan_dau
                FROM lichsu_daugia ls
                JOIN phien_daugia d ON ls.id_daugia = d.id_daugia
                JOIN sanpham s ON d.id_sanpham = s.id_sanpham
                WHERE ls.id_khachhang = :id_kh
                ORDER BY ls.thoi_gian_dat DESC, ls.id_lichsu DESC";
        return $db->getListP($sql, [':id_kh' => $id_khachhang]);
    }

    // Đổi trạng thái khóa / mở tài khoản
    public function doiTrangThai($id, $trang_thai) {
        $db = new connect();
        $update = "UPDATE khachhang SET trang_thai = :tt WHERE id_khachhang = :id";
        return $db->execP($update, [':tt' => $trang_thai, ':id' => $id]);
    }

    // Đổi vai trò (0: Khách, 1: Admin)
    public function doiVaiTro($id, $vai_tro) {
        $db = new connect();
        $update = "UPDATE khachhang SET vai_tro = :vt WHERE id_khachhang = :id";
        return $db->execP($update, [':vt' => $vai_tro, ':id' => $id]);
    }

    // Xóa tài khoản
    public function xoaKhachHang($id) {
        $db = new connect();
        $delete = "DELETE FROM khachhang WHERE id_khachhang = :id AND vai_tro != 1";
        return $db->execP($delete, [':id' => $id]);
    }

    // Đăng nhập Admin
    public function dangNhapAdmin($email, $mat_khau) {
        $db = new connect();
        $email = trim(strtolower($email));
        $query = "SELECT * FROM khachhang WHERE LOWER(email) = :email AND vai_tro = 1";
        $user = $db->getInstanceP($query, [':email' => $email]);

        if (!$user) {
            return ['status' => false, 'message' => 'Tài khoản quản trị không tồn tại hoặc bạn không có quyền truy cập Admin!'];
        }

        if ($user['trang_thai'] != 1) {
            return ['status' => false, 'message' => 'Tài khoản admin đang bị tạm khóa!'];
        }

        $isMatch = password_verify($mat_khau, $user['mat_khau']) || 
                   $user['mat_khau'] === md5($mat_khau) || 
                   $user['mat_khau'] === $mat_khau;

        if ($isMatch) {
            // Đăng nhập Admin độc lập 100% (Không can thiệp đến phiên khách hàng)
            $_SESSION['admin_id'] = $user['id_khachhang'];
            $_SESSION['admin_name'] = $user['ten_khachhang'];
            $_SESSION['admin_email'] = $user['email'];
            
            return ['status' => true, 'user' => $user];
        }

        return ['status' => false, 'message' => 'Mật khẩu quản trị không chính xác!'];
    }
}
?>
