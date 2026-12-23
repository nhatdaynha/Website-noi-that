<?php
class daugia {
    private static $schemaChecked = false;

    public function __construct() {
        $this->ensureAuctionSchema();
        if (class_exists('hanghoa')) {
            new hanghoa();
        }
    }

    // Tự động đảm bảo cấu trúc bảng CSDL hỗ trợ Top 3 & Chuyển quyền (24h -> 12h -> 6h)
    public function ensureAuctionSchema() {
        if (self::$schemaChecked) return;
        self::$schemaChecked = true;

        try {
            $db = new connect();
            $cols = $db->getList("SHOW COLUMNS FROM phien_daugia");
            $existing = [];
            foreach ($cols as $c) {
                $existing[$c['Field']] = true;
            }

            $alterations = [
                'id_hang_2' => "ALTER TABLE phien_daugia ADD COLUMN id_hang_2 INT(11) DEFAULT NULL",
                'gia_hang_2' => "ALTER TABLE phien_daugia ADD COLUMN gia_hang_2 DECIMAL(15,2) DEFAULT 0.00",
                'id_hang_3' => "ALTER TABLE phien_daugia ADD COLUMN id_hang_3 INT(11) DEFAULT NULL",
                'gia_hang_3' => "ALTER TABLE phien_daugia ADD COLUMN gia_hang_3 DECIMAL(15,2) DEFAULT 0.00",
                'id_nguoi_duoc_mua' => "ALTER TABLE phien_daugia ADD COLUMN id_nguoi_duoc_mua INT(11) DEFAULT NULL",
                'gia_duoc_mua' => "ALTER TABLE phien_daugia ADD COLUMN gia_duoc_mua DECIMAL(15,2) DEFAULT 0.00",
                'loai_nguoi_mua' => "ALTER TABLE phien_daugia ADD COLUMN loai_nguoi_mua VARCHAR(30) DEFAULT 'none'",
                'han_thanh_toan' => "ALTER TABLE phien_daugia ADD COLUMN han_thanh_toan DATETIME DEFAULT NULL",
                'so_gio_han_tt' => "ALTER TABLE phien_daugia ADD COLUMN so_gio_han_tt INT(11) DEFAULT 24",
                'trang_thai_tt' => "ALTER TABLE phien_daugia ADD COLUMN trang_thai_tt VARCHAR(30) DEFAULT 'unpaid'",
                'id_hoadon_thang' => "ALTER TABLE phien_daugia ADD COLUMN id_hoadon_thang INT(11) DEFAULT NULL"
            ];

            foreach ($alterations as $col => $sql) {
                if (!isset($existing[$col])) {
                    $db->exec($sql);
                }
            }

            // Đồng bộ dữ liệu Top 3 cho các phiên đã kết thúc từ trước
            $uninitialized = $db->getList("SELECT id_daugia FROM phien_daugia WHERE trang_thai = 2 AND id_nguoi_thang IS NOT NULL AND id_nguoi_duoc_mua IS NULL AND trang_thai_tt = 'unpaid'");
            if (!empty($uninitialized)) {
                foreach ($uninitialized as $row) {
                    $this->dongBoTop3Phien((int)$row['id_daugia'], false);
                }
            }
        } catch (Exception $e) {
            // Bỏ qua nếu bảng chưa sẵn sàng
        }
    }

    // Xác định Top 3 khách hàng trả giá cao nhất (Không trùng lặp người dùng) trong 1 phiên
    public function xacDinhTop3NguoiDau($id_daugia) {
        $db = new connect();
        $sql = "SELECT ls.id_khachhang,
                       MAX(ls.gia_dat) as max_gia,
                       MIN(ls.id_lichsu) as first_max_id,
                       COUNT(ls.id_lichsu) as so_luot_bid,
                       MAX(ls.thoi_gian_dat) as lan_cuoi_dat,
                       k.ten_khachhang, k.email, k.dien_thoai, k.dia_chi
                FROM lichsu_daugia ls
                JOIN khachhang k ON ls.id_khachhang = k.id_khachhang
                WHERE ls.id_daugia = :id_dg
                GROUP BY ls.id_khachhang, k.ten_khachhang, k.email, k.dien_thoai, k.dia_chi
                ORDER BY max_gia DESC, first_max_id ASC
                LIMIT 3";
        return $db->getListP($sql, [':id_dg' => $id_daugia]);
    }

    // Đồng bộ hoặc chốt kết quả Top 3 cho 1 phiên đấu giá
    public function dongBoTop3Phien($id_daugia, $updateEndTimeNow = false) {
        $db = new connect();
        $top3 = $this->xacDinhTop3NguoiDau($id_daugia);

        if (!empty($top3)) {
            $win1 = $top3[0];
            $win2 = $top3[1] ?? null;
            $win3 = $top3[2] ?? null;

            $timeSql = $updateEndTimeNow ? ", thoi_gian_ket_thuc = NOW()" : "";
            $update = "UPDATE phien_daugia 
                       SET trang_thai = 2,
                           gia_hien_tai = :gia_win,
                           id_nguoi_thang = :id_1,
                           id_hang_2 = :id_2,
                           gia_hang_2 = :gia_2,
                           id_hang_3 = :id_3,
                           gia_hang_3 = :gia_3,
                           id_nguoi_duoc_mua = :id_claim,
                           gia_duoc_mua = :gia_claim,
                           loai_nguoi_mua = 'winner',
                           so_gio_han_tt = 24,
                           han_thanh_toan = DATE_ADD(NOW(), INTERVAL 24 HOUR),
                           trang_thai_tt = 'unpaid'
                           $timeSql
                       WHERE id_daugia = :id_dg";
            return $db->execP($update, [
                ':gia_win' => $win1['max_gia'],
                ':id_1' => $win1['id_khachhang'],
                ':id_2' => $win2 ? $win2['id_khachhang'] : null,
                ':gia_2' => $win2 ? $win2['max_gia'] : 0,
                ':id_3' => $win3 ? $win3['id_khachhang'] : null,
                ':gia_3' => $win3 ? $win3['max_gia'] : 0,
                ':id_claim' => $win1['id_khachhang'],
                ':gia_claim' => $win1['max_gia'],
                ':id_dg' => $id_daugia
            ]);
        } else {
            $timeSql = $updateEndTimeNow ? ", thoi_gian_ket_thuc = NOW()" : "";
            $update = "UPDATE phien_daugia SET trang_thai = 3, trang_thai_tt = 'expired' $timeSql WHERE id_daugia = :id_dg";
            return $db->execP($update, [':id_dg' => $id_daugia]);
        }
    }

    // Lấy danh sách tất cả phiên đấu giá cho Admin
    public function getPhienAll() {
        $db = new connect();
        $select = "SELECT d.*, s.ten_sanpham, s.hinh_anh, s.gia_ban, l.ten_loai,
                          k1.ten_khachhang as ten_nguoi_thang,
                          k2.ten_khachhang as ten_hang_2,
                          k3.ten_khachhang as ten_hang_3,
                          kc.ten_khachhang as ten_nguoi_duoc_mua,
                          COUNT(ls.id_lichsu) as so_luot_dau,
                          COUNT(DISTINCT ls.id_khachhang) as so_nguoi_dau,
                          TIMESTAMPDIFF(SECOND, NOW(), d.han_thanh_toan) as giay_con_lai_tt
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   LEFT JOIN khachhang k1 ON d.id_nguoi_thang = k1.id_khachhang 
                   LEFT JOIN khachhang k2 ON d.id_hang_2 = k2.id_khachhang 
                   LEFT JOIN khachhang k3 ON d.id_hang_3 = k3.id_khachhang 
                   LEFT JOIN khachhang kc ON d.id_nguoi_duoc_mua = kc.id_khachhang 
                   LEFT JOIN lichsu_daugia ls ON d.id_daugia = ls.id_daugia 
                   GROUP BY d.id_daugia 
                   ORDER BY d.id_daugia DESC";
        return $db->getList($select);
    }

    // Lấy chi tiết 1 phiên (Kèm bảng xếp hạng Top 3 người trả giá cao nhất)
    public function getPhienById($id) {
        $db = new connect();
        $select = "SELECT d.*, s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang,
                          k1.ten_khachhang as ten_nguoi_thang, k1.email as email_nguoi_thang, k1.dien_thoai as sdt_nguoi_thang,
                          k2.ten_khachhang as ten_hang_2, k2.email as email_hang_2, k2.dien_thoai as sdt_hang_2,
                          k3.ten_khachhang as ten_hang_3, k3.email as email_hang_3, k3.dien_thoai as sdt_hang_3,
                          kc.ten_khachhang as ten_nguoi_duoc_mua, kc.email as email_nguoi_duoc_mua, kc.dien_thoai as sdt_nguoi_duoc_mua,
                          TIMESTAMPDIFF(SECOND, NOW(), d.han_thanh_toan) as giay_con_lai_tt
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   LEFT JOIN khachhang k1 ON d.id_nguoi_thang = k1.id_khachhang 
                   LEFT JOIN khachhang k2 ON d.id_hang_2 = k2.id_khachhang 
                   LEFT JOIN khachhang k3 ON d.id_hang_3 = k3.id_khachhang 
                   LEFT JOIN khachhang kc ON d.id_nguoi_duoc_mua = kc.id_khachhang 
                   WHERE d.id_daugia = :id";
        $phien = $db->getInstanceP($select, [':id' => $id]);
        if ($phien) {
            $phien['top3_bidders'] = $this->xacDinhTop3NguoiDau($id);
        }
        return $phien;
    }

    // Thêm phiên đấu giá mới
    public function themPhien($id_sanpham, $gia_khoi_diem, $buoc_gia, $gia_mua_ngay, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $trang_thai = 1) {
        $db = new connect();
        $insert = "INSERT INTO phien_daugia (id_sanpham, gia_khoi_diem, buoc_gia, gia_hien_tai, gia_mua_ngay, thoi_gian_bat_dau, thoi_gian_ket_thuc, trang_thai, ngay_tao) 
                   VALUES (:id_sp, :gia_kd, :buoc_gia, :gia_ht, :gia_mn, :tg_bd, :tg_kt, :tt, NOW())";
        return $db->execP($insert, [
            ':id_sp' => $id_sanpham,
            ':gia_kd' => $gia_khoi_diem,
            ':buoc_gia' => $buoc_gia,
            ':gia_ht' => $gia_khoi_diem,
            ':gia_mn' => !empty($gia_mua_ngay) ? $gia_mua_ngay : null,
            ':tg_bd' => $thoi_gian_bat_dau,
            ':tg_kt' => $thoi_gian_ket_thuc,
            ':tt' => $trang_thai
        ]);
    }

    // Cập nhật phiên đấu giá
    public function suaPhien($id, $gia_khoi_diem, $buoc_gia, $gia_mua_ngay, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $trang_thai) {
        $db = new connect();
        $update = "UPDATE phien_daugia 
                   SET gia_khoi_diem = :gia_kd, buoc_gia = :buoc_gia, gia_mua_ngay = :gia_mn,
                       thoi_gian_bat_dau = :tg_bd, thoi_gian_ket_thuc = :tg_kt, trang_thai = :tt 
                   WHERE id_daugia = :id";
        return $db->execP($update, [
            ':gia_kd' => $gia_khoi_diem,
            ':buoc_gia' => $buoc_gia,
            ':gia_mn' => !empty($gia_mua_ngay) ? $gia_mua_ngay : null,
            ':tg_bd' => $thoi_gian_bat_dau,
            ':tg_kt' => $thoi_gian_ket_thuc,
            ':tt' => $trang_thai,
            ':id' => $id
        ]);
    }

    // Đổi trạng thái phiên (0: Sắp diễn ra, 1: Đang chạy, 2: Kết thúc, 3: Đã hủy)
    public function doiTrangThai($id, $trang_thai) {
        $db = new connect();
        if ((int)$trang_thai === 2) {
            return $this->dongBoTop3Phien($id, false);
        }
        $update = "UPDATE phien_daugia SET trang_thai = :tt WHERE id_daugia = :id";
        return $db->execP($update, [':tt' => $trang_thai, ':id' => $id]);
    }

    // 1. Kết thúc sớm phiên đấu giá (Xác định Top 3 ngay lập tức, trao quyền 24h cho Hạng 1)
    public function ketThucSomPhien($id_daugia) {
        $top3 = $this->xacDinhTop3NguoiDau($id_daugia);
        $this->dongBoTop3Phien($id_daugia, true);
        if (!empty($top3)) {
            return [
                'status' => true,
                'message' => 'Đã kết thúc sớm phiên #DG-' . $id_daugia . '! Người thắng Hạng 1: ' . $top3[0]['ten_khachhang'] . ' (' . number_format($top3[0]['max_gia'], 0, ',', '.') . ' đ - Hạn thanh toán 24 giờ).'
            ];
        }
        return [
            'status' => true,
            'message' => 'Đã đóng phiên #DG-' . $id_daugia . ' (Không có người tham gia trả giá).'
        ];
    }

    // 2. Chuyển quyền mua cho Người về nhì - Hạng 2 (Mua với GIÁ GỐC KHỞI ĐIỂM trong 12 giờ)
    public function chuyenQuyenHang2($id_daugia, $hours = 12) {
        $db = new connect();
        // Đảm bảo đã cập nhật danh sách Top 3
        $top3 = $this->xacDinhTop3NguoiDau($id_daugia);
        if (count($top3) < 2) {
            return ['status' => false, 'message' => 'Phiên đấu giá này không có Người trả giá cao thứ 2 (Hạng 2)!'];
        }

        $phien = $this->getPhienById($id_daugia);
        if (($phien['trang_thai_tt'] ?? '') === 'paid') {
            return ['status' => false, 'message' => 'Phiên đấu giá này đã được thanh toán hoàn tất!'];
        }

        $runnerUp = $top3[1];
        $gia_goc = (float)$phien['gia_khoi_diem'];
        $hours = max(1, (int)$hours);

        $update = "UPDATE phien_daugia 
                   SET trang_thai = 2,
                       id_hang_2 = :id2,
                       gia_hang_2 = :gia2,
                       id_nguoi_duoc_mua = :id_claim,
                       gia_duoc_mua = :gia_goc,
                       loai_nguoi_mua = 'runner_up',
                       so_gio_han_tt = :hrs,
                       han_thanh_toan = DATE_ADD(NOW(), INTERVAL $hours HOUR),
                       trang_thai_tt = 'passed_to_runner_up'
                   WHERE id_daugia = :id_dg";
        $db->execP($update, [
            ':id2' => $runnerUp['id_khachhang'],
            ':gia2' => $runnerUp['max_gia'],
            ':id_claim' => $runnerUp['id_khachhang'],
            ':gia_goc' => $gia_goc,
            ':hrs' => $hours,
            ':id_dg' => $id_daugia
        ]);

        return [
            'status' => true,
            'message' => 'Đã chuyển quyền mua cho Hạng 2 (' . $runnerUp['ten_khachhang'] . ') với mức GIÁ KHỞI ĐIỂM ' . number_format($gia_goc, 0, ',', '.') . ' đ trong thời hạn ' . $hours . ' giờ!'
        ];
    }

    // 3. Chuyển quyền mua cho Người về ba - Hạng 3 (Mua với GIÁ GỐC KHỞI ĐIỂM trong 6 giờ)
    public function chuyenQuyenHang3($id_daugia, $hours = 6) {
        $db = new connect();
        $top3 = $this->xacDinhTop3NguoiDau($id_daugia);
        if (count($top3) < 3) {
            return ['status' => false, 'message' => 'Phiên đấu giá này không có Người trả giá cao thứ 3 (Hạng 3)!'];
        }

        $phien = $this->getPhienById($id_daugia);
        if (($phien['trang_thai_tt'] ?? '') === 'paid') {
            return ['status' => false, 'message' => 'Phiên đấu giá này đã được thanh toán hoàn tất!'];
        }

        $thirdPlace = $top3[2];
        $gia_goc = (float)$phien['gia_khoi_diem'];
        $hours = max(1, (int)$hours);

        $update = "UPDATE phien_daugia 
                   SET trang_thai = 2,
                       id_hang_3 = :id3,
                       gia_hang_3 = :gia3,
                       id_nguoi_duoc_mua = :id_claim,
                       gia_duoc_mua = :gia_goc,
                       loai_nguoi_mua = 'third_place',
                       so_gio_han_tt = :hrs,
                       han_thanh_toan = DATE_ADD(NOW(), INTERVAL $hours HOUR),
                       trang_thai_tt = 'passed_to_third_place'
                   WHERE id_daugia = :id_dg";
        $db->execP($update, [
            ':id3' => $thirdPlace['id_khachhang'],
            ':gia3' => $thirdPlace['max_gia'],
            ':id_claim' => $thirdPlace['id_khachhang'],
            ':gia_goc' => $gia_goc,
            ':hrs' => $hours,
            ':id_dg' => $id_daugia
        ]);

        return [
            'status' => true,
            'message' => 'Đã chuyển quyền mua cho Hạng 3 (' . $thirdPlace['ten_khachhang'] . ') với mức GIÁ KHỞI ĐIỂM ' . number_format($gia_goc, 0, ',', '.') . ' đ trong thời hạn ' . $hours . ' giờ!'
        ];
    }

    // 4. Khôi phục quyền mua cho Người thắng Hạng 1 (24 giờ với giá thắng cuộc)
    public function khoiPhucNguoiThang($id_daugia, $hours = 24) {
        $db = new connect();
        $top3 = $this->xacDinhTop3NguoiDau($id_daugia);
        if (empty($top3)) {
            return ['status' => false, 'message' => 'Phiên đấu giá này chưa có người đặt giá!'];
        }

        $winner = $top3[0];
        $hours = max(1, (int)$hours);

        $update = "UPDATE phien_daugia 
                   SET trang_thai = 2,
                       id_nguoi_thang = :id1,
                       id_nguoi_duoc_mua = :id_claim,
                       gia_duoc_mua = :gia_win,
                       loai_nguoi_mua = 'winner',
                       so_gio_han_tt = :hrs,
                       han_thanh_toan = DATE_ADD(NOW(), INTERVAL $hours HOUR),
                       trang_thai_tt = 'unpaid'
                   WHERE id_daugia = :id_dg";
        $db->execP($update, [
            ':id1' => $winner['id_khachhang'],
            ':id_claim' => $winner['id_khachhang'],
            ':gia_win' => $winner['max_gia'],
            ':hrs' => $hours,
            ':id_dg' => $id_daugia
        ]);

        return [
            'status' => true,
            'message' => 'Đã khôi phục quyền mua cho Người thắng Hạng 1 (' . $winner['ten_khachhang'] . ') với thời hạn ' . $hours . ' giờ!'
        ];
    }

    // 5. Gia hạn / Cập nhật thời hạn thanh toán cho người đang giữ quyền mua
    public function giaHanThanhToan($id_daugia, $hours = 24) {
        $db = new connect();
        $hours = max(1, (int)$hours);
        $update = "UPDATE phien_daugia 
                   SET so_gio_han_tt = :hrs,
                       han_thanh_toan = DATE_ADD(NOW(), INTERVAL $hours HOUR),
                       trang_thai_tt = CASE WHEN trang_thai_tt = 'expired' THEN 'unpaid' ELSE trang_thai_tt END
                   WHERE id_daugia = :id_dg";
        $db->execP($update, [':hrs' => $hours, ':id_dg' => $id_daugia]);
        return [
            'status' => true,
            'message' => 'Đã cập nhật / gia hạn thời gian thanh toán thêm ' . $hours . ' giờ tính từ hiện tại!'
        ];
    }

    // Xóa phiên đấu giá
    public function xoaPhien($id) {
        $db = new connect();
        $delete = "DELETE FROM phien_daugia WHERE id_daugia = :id";
        return $db->execP($delete, [':id' => $id]);
    }

    // Lấy toàn bộ lịch sử đấu giá của 1 phiên
    public function getLichSuPhien($id_daugia) {
        $db = new connect();
        $select = "SELECT ls.*, k.ten_khachhang, k.email, k.dien_thoai, k.dia_chi 
                   FROM lichsu_daugia ls 
                   JOIN khachhang k ON ls.id_khachhang = k.id_khachhang 
                   WHERE ls.id_daugia = :id 
                   ORDER BY ls.gia_dat DESC, ls.id_lichsu DESC";
        return $db->getListP($select, [':id' => $id_daugia]);
    }

    // =========================================================================
    // TÍNH NĂNG MỚI ADMIN: XEM LỊCH SỬ NGƯỜI ĐÃ ĐẤU GIÁ TOÀN SÀN & THEO KHÁCH HÀNG
    // =========================================================================

    // Lấy danh sách thống kê tổng hợp những người đã tham gia đấu giá trên sàn
    public function getThongKeNguoiDaDauGia() {
        $db = new connect();
        $sql = "SELECT k.id_khachhang, k.ten_khachhang, k.email, k.dien_thoai, k.dia_chi, k.trang_thai,
                       COUNT(ls.id_lichsu) as tong_luot_bid,
                       COUNT(DISTINCT ls.id_daugia) as so_phien_tham_gia,
                       MAX(ls.gia_dat) as muc_gia_cao_nhat,
                       MAX(ls.thoi_gian_dat) as lan_dau_gan_nhat,
                       (SELECT COUNT(*) FROM phien_daugia p1 WHERE p1.id_nguoi_thang = k.id_khachhang AND p1.trang_thai = 2) as so_phien_thang,
                       (SELECT COUNT(*) FROM phien_daugia p2 WHERE p2.id_hang_2 = k.id_khachhang) as so_lan_hang_2,
                       (SELECT COUNT(*) FROM phien_daugia p3 WHERE p3.id_hang_3 = k.id_khachhang) as so_lan_hang_3
                FROM khachhang k
                JOIN lichsu_daugia ls ON k.id_khachhang = ls.id_khachhang
                GROUP BY k.id_khachhang, k.ten_khachhang, k.email, k.dien_thoai, k.dia_chi, k.trang_thai
                ORDER BY lan_dau_gan_nhat DESC, tong_luot_bid DESC";
        return $db->getList($sql);
    }

    // Lấy chi tiết tất cả các lượt đặt giá của người dùng trên toàn sàn (Hoặc lọc theo khách hàng / phiên)
    public function getTatCaLichSuNguoiDauGia($id_khachhang = 0, $id_daugia = 0) {
        $db = new connect();
        $where = " WHERE 1=1 ";
        $params = [];

        if ($id_khachhang > 0) {
            $where .= " AND ls.id_khachhang = :id_kh ";
            $params[':id_kh'] = $id_khachhang;
        }
        if ($id_daugia > 0) {
            $where .= " AND ls.id_daugia = :id_dg ";
            $params[':id_dg'] = $id_daugia;
        }

        $sql = "SELECT ls.*, 
                       k.ten_khachhang, k.email, k.dien_thoai, k.dia_chi,
                       d.gia_khoi_diem, d.buoc_gia, d.gia_hien_tai, d.trang_thai as trang_thai_phien,
                       d.id_nguoi_thang, d.id_hang_2, d.id_hang_3, d.id_nguoi_duoc_mua, d.loai_nguoi_mua, d.trang_thai_tt,
                       s.id_sanpham, s.ten_sanpham, s.hinh_anh, s.chat_lieu,
                       (SELECT id_khachhang FROM lichsu_daugia l2 WHERE l2.id_daugia = ls.id_daugia ORDER BY l2.gia_dat DESC, l2.id_lichsu ASC LIMIT 1) as id_nguoi_dan_dau
                FROM lichsu_daugia ls
                JOIN khachhang k ON ls.id_khachhang = k.id_khachhang
                JOIN phien_daugia d ON ls.id_daugia = d.id_daugia
                JOIN sanpham s ON d.id_sanpham = s.id_sanpham
                $where
                ORDER BY ls.thoi_gian_dat DESC, ls.id_lichsu DESC";
        return $db->getListP($sql, $params);
    }
}
?>
