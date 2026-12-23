<?php
/**
 * ADMIN2 MODEL: binhluan.php (Quản trị & Kiểm duyệt Bình luận / Đánh giá sản phẩm theo chuẩn MVC & OOP)
 */
class binhluan {
    public function __construct() {
        // Tự động đảm bảo cấu trúc bảng binhluan & dữ liệu mẫu thông qua Model/binhluan.php hoặc trực tiếp
        $this->ensureSchema();
    }

    public function ensureSchema() {
        try {
            $frontFile = __DIR__ . '/../../Model/binhluan.php';
            if (file_exists($frontFile) && !class_exists('front_binhluan_sync', false)) {
                $code = file_get_contents($frontFile);
                $renamed = str_replace('class binhluan', 'class front_binhluan_sync', $code);
                $renamed = preg_replace('/^\s*<\?php/i', '', $renamed);
                $renamed = preg_replace('/\?>\s*$/', '', $renamed);
                eval($renamed);
                if (class_exists('front_binhluan_sync', false)) {
                    new front_binhluan_sync();
                }
            }
        } catch (Throwable $e) {}
    }

    // 1. Lấy thống kê tổng quan KPI Bình luận toàn hệ thống
    public function getThongKeTongQuan() {
        $db = new connect();
        $row = $db->getInstance(
            "SELECT 
                COUNT(*) AS tong_binh_luan,
                SUM(CASE WHEN trang_thai = 1 THEN 1 ELSE 0 END) AS dang_hien_thi,
                SUM(CASE WHEN trang_thai = 0 THEN 1 ELSE 0 END) AS dang_an,
                SUM(CASE WHEN trang_thai = 2 THEN 1 ELSE 0 END) AS vi_pham,
                SUM(CASE WHEN phan_hoi_admin IS NULL OR TRIM(phan_hoi_admin) = '' THEN 1 ELSE 0 END) AS chua_phan_hoi,
                ROUND(AVG(so_sao), 1) AS diem_trung_binh
             FROM binhluan"
        );
        return [
            'tong_binh_luan' => (int)($row['tong_binh_luan'] ?? 0),
            'dang_hien_thi' => (int)($row['dang_hien_thi'] ?? 0),
            'dang_an' => (int)($row['dang_an'] ?? 0),
            'vi_pham' => (int)($row['vi_pham'] ?? 0),
            'chua_phan_hoi' => (int)($row['chua_phan_hoi'] ?? 0),
            'diem_trung_binh' => (float)($row['diem_trung_binh'] ?? 5.0)
        ];
    }

    // 2. Lấy danh sách tất cả bình luận kèm bộ lọc đa tiêu chí cho Admin
    public function getDanhSachBinhLuanAdmin($id_sanpham = 0, $so_sao = 0, $filter_status = 'all', $keyword = '') {
        $db = new connect();
        $where = " WHERE 1=1 ";
        $params = [];

        if ($id_sanpham > 0) {
            $where .= " AND b.id_sanpham = :id_sp ";
            $params[':id_sp'] = (int)$id_sanpham;
        }

        if ($so_sao >= 1 && $so_sao <= 5) {
            $where .= " AND b.so_sao = :sao ";
            $params[':sao'] = (int)$so_sao;
        }

        if ($filter_status === 'visible') {
            $where .= " AND b.trang_thai = 1 ";
        } elseif ($filter_status === 'hidden') {
            $where .= " AND b.trang_thai = 0 ";
        } elseif ($filter_status === 'spam') {
            $where .= " AND b.trang_thai = 2 ";
        } elseif ($filter_status === 'unreplied') {
            $where .= " AND (b.phan_hoi_admin IS NULL OR TRIM(b.phan_hoi_admin) = '') ";
        } elseif ($filter_status === 'replied') {
            $where .= " AND (b.phan_hoi_admin IS NOT NULL AND TRIM(b.phan_hoi_admin) != '') ";
        }

        if ($keyword !== '') {
            $where .= " AND (k.ten_khachhang LIKE :kw OR k.email LIKE :kw OR s.ten_sanpham LIKE :kw OR b.noi_dung LIKE :kw OR b.phan_hoi_admin LIKE :kw) ";
            $params[':kw'] = "%$keyword%";
        }

        $sql = "SELECT b.*, 
                       k.ten_khachhang, k.email, k.dien_thoai, k.vai_tro,
                       s.ten_sanpham, s.hinh_anh, s.gia_ban
                FROM binhluan b
                JOIN khachhang k ON b.id_khachhang = k.id_khachhang
                JOIN sanpham s ON b.id_sanpham = s.id_sanpham
                $where
                ORDER BY b.ngay_binhluan DESC, b.id_binhluan DESC";

        return $db->getListP($sql, $params);
    }

    // 3. Thống kê đánh giá & bình luận gom nhóm theo từng Sản phẩm
    public function getThongKeBinhLuanTheoSanPham() {
        $db = new connect();
        $sql = "SELECT s.id_sanpham, s.ten_sanpham, s.hinh_anh, s.gia_ban,
                       COUNT(b.id_binhluan) AS tong_bl,
                       ROUND(AVG(b.so_sao), 1) AS tb_sao,
                       SUM(CASE WHEN b.trang_thai = 1 THEN 1 ELSE 0 END) AS sl_hien_thi,
                       SUM(CASE WHEN b.trang_thai != 1 THEN 1 ELSE 0 END) AS sl_an,
                       SUM(CASE WHEN b.phan_hoi_admin IS NULL OR TRIM(b.phan_hoi_admin) = '' THEN 1 ELSE 0 END) AS sl_chua_tl,
                       MAX(b.ngay_binhluan) AS bl_moi_nhat
                FROM sanpham s
                LEFT JOIN binhluan b ON s.id_sanpham = b.id_sanpham
                GROUP BY s.id_sanpham, s.ten_sanpham, s.hinh_anh, s.gia_ban
                HAVING COUNT(b.id_binhluan) > 0
                ORDER BY tong_bl DESC, bl_moi_nhat DESC";
        return $db->getList($sql);
    }

    // 4. Lấy danh sách sản phẩm để hiển thị trong dropdown lọc
    public function getDanhSachSanPhamFilter() {
        $db = new connect();
        return $db->getList("SELECT id_sanpham, ten_sanpham FROM sanpham ORDER BY id_sanpham DESC");
    }

    // 5. Quản trị viên trả lời / cập nhật phản hồi cho bình luận
    public function phanHoiBinhLuan($id_binhluan, $noi_dung_phan_hoi) {
        $db = new connect();
        $noi_dung_phan_hoi = trim($noi_dung_phan_hoi);
        if ($noi_dung_phan_hoi === '') {
            return $db->execP(
                "UPDATE binhluan SET phan_hoi_admin = NULL, ngay_phan_hoi = NULL WHERE id_binhluan = :id",
                [':id' => (int)$id_binhluan]
            );
        }
        return $db->execP(
            "UPDATE binhluan SET phan_hoi_admin = :ph, ngay_phan_hoi = NOW() WHERE id_binhluan = :id",
            [':ph' => $noi_dung_phan_hoi, ':id' => (int)$id_binhluan]
        );
    }

    // 6. Quản trị viên đổi trạng thái kiểm duyệt (1: Hiển thị, 0: Ẩn, 2: Vi phạm/Spam)
    public function capNhatTrangThai($id_binhluan, $trang_thai) {
        $db = new connect();
        $trang_thai = in_array((int)$trang_thai, [0, 1, 2], true) ? (int)$trang_thai : 1;
        return $db->execP(
            "UPDATE binhluan SET trang_thai = :tt WHERE id_binhluan = :id",
            [':tt' => $trang_thai, ':id' => (int)$id_binhluan]
        );
    }

    // 7. Quản trị viên bật/tắt nhãn xác thực "Đã mua hàng tại Mộc Cổ Xưa"
    public function doiTrangThaiDaMua($id_binhluan) {
        $db = new connect();
        return $db->execP(
            "UPDATE binhluan SET da_mua_hang = CASE WHEN da_mua_hang = 1 THEN 0 ELSE 1 END WHERE id_binhluan = :id",
            [':id' => (int)$id_binhluan]
        );
    }

    // 8. Quản trị viên chỉnh sửa nội dung / số sao bình luận (khi cần biên tập từ ngữ)
    public function suaNoiDungBinhLuanAdmin($id_binhluan, $so_sao, $noi_dung, $trang_thai) {
        $db = new connect();
        $so_sao = max(1, min(5, (int)$so_sao));
        $trang_thai = in_array((int)$trang_thai, [0, 1, 2], true) ? (int)$trang_thai : 1;
        return $db->execP(
            "UPDATE binhluan SET so_sao = :sao, noi_dung = :nd, trang_thai = :tt WHERE id_binhluan = :id",
            [
                ':sao' => $so_sao,
                ':nd' => trim($noi_dung),
                ':tt' => $trang_thai,
                ':id' => (int)$id_binhluan
            ]
        );
    }

    // 9. Xóa vĩnh viễn 1 bình luận
    public function xoaBinhLuan($id_binhluan) {
        $db = new connect();
        return $db->execP("DELETE FROM binhluan WHERE id_binhluan = :id", [':id' => (int)$id_binhluan]);
    }

    // 10. Xóa toàn bộ bình luận bị đánh dấu Vi phạm / Spam (trang_thai = 2)
    public function xoaTatCaBinhLuanViPham() {
        $db = new connect();
        return $db->exec("DELETE FROM binhluan WHERE trang_thai = 2");
    }
}
?>

