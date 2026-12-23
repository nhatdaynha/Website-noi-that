<?php
class daugia {
    private static $schemaChecked = false;

    public function __construct() {
        // Tự động đảm bảo cấu trúc bảng CSDL hỗ trợ Top 3 & Chuyển quyền (24h -> 12h -> 6h)
        $this->ensureAuctionSchema();
        // Tự động đồng bộ 14 sản phẩm & phiên đấu giá mới từ Front-End/Back-End nếu chưa có
        if (class_exists('hanghoa')) {
            new hanghoa();
        }
        // Tự động kiểm tra và cập nhật trạng thái các phiên đã hết giờ & chuyển quyền tự động
        $this->kiemTraKetThucPhien();
    }

    // Tự động kiểm tra và nâng cấp bảng phien_daugia & hoadon (An toàn, không làm mất dữ liệu cũ)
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

            // Kiểm tra cột id_daugia trong bảng hoadon
            $hdCols = $db->getList("SHOW COLUMNS FROM hoadon");
            $hdExisting = [];
            foreach ($hdCols as $c) {
                $hdExisting[$c['Field']] = true;
            }
            if (!isset($hdExisting['id_daugia'])) {
                $db->exec("ALTER TABLE hoadon ADD COLUMN id_daugia INT(11) DEFAULT NULL");
            }

            // Đồng bộ dữ liệu cho các phiên đã kết thúc từ trước nhưng chưa có thông tin Top 3 / Người được quyền mua
            $uninitialized = $db->getList("SELECT id_daugia FROM phien_daugia WHERE trang_thai = 2 AND id_nguoi_thang IS NOT NULL AND id_nguoi_duoc_mua IS NULL AND trang_thai_tt = 'unpaid'");
            if (!empty($uninitialized)) {
                foreach ($uninitialized as $row) {
                    $this->chotKetQuaPhien((int)$row['id_daugia'], false);
                }
            }
        } catch (Exception $e) {
            // Bỏ qua nếu đang khởi tạo DB lần đầu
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

    // Chốt kết quả phiên đấu giá và phân hạng Top 1 (24h), Top 2 (12h giá gốc), Top 3 (6h giá gốc)
    public function chotKetQuaPhien($id_daugia, $updateEndTimeNow = false) {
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
            $db->execP($update, [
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
            return true;
        } else {
            // Không có ai đấu giá -> Trạng thái 3 (Hết giờ / Không có người mua)
            $timeSql = $updateEndTimeNow ? ", thoi_gian_ket_thuc = NOW()" : "";
            $update = "UPDATE phien_daugia SET trang_thai = 3, trang_thai_tt = 'expired' $timeSql WHERE id_daugia = :id_dg";
            $db->execP($update, [':id_dg' => $id_daugia]);
            return false;
        }
    }

    // Tự động cập nhật phiên đã hết hạn thành trạng thái 2 (kết thúc), gán Top 3 và tự động chuyển quyền (24h -> 12h -> 6h)
    public function kiemTraKetThucPhien() {
        $db = new connect();
        // 1. Lấy các phiên đang diễn ra (trang_thai = 1) mà thời gian kết thúc đã qua
        $select = "SELECT id_daugia FROM phien_daugia WHERE trang_thai = 1 AND thoi_gian_ket_thuc <= NOW()";
        $expiredSessions = $db->getList($select);

        if ($expiredSessions) {
            foreach ($expiredSessions as $session) {
                $this->chotKetQuaPhien((int)$session['id_daugia'], false);
            }
        }

        // 2. Tự động kích hoạt các phiên sắp diễn ra (trang_thai = 0) nếu đã tới giờ bắt đầu
        $updateActive = "UPDATE phien_daugia SET trang_thai = 1 
                         WHERE trang_thai = 0 AND thoi_gian_bat_dau <= NOW() AND thoi_gian_ket_thuc > NOW()";
        $db->exec($updateActive);

        // 3. Tự động kiểm tra quá hạn thanh toán để chuyển quyền mua (Cascading: Hạng 1 [24h] -> Hạng 2 [12h giá gốc] -> Hạng 3 [6h giá gốc])
        $overdueClaims = $db->getList("SELECT * FROM phien_daugia 
                                       WHERE trang_thai = 2 
                                         AND trang_thai_tt NOT IN ('paid', 'expired') 
                                         AND han_thanh_toan IS NOT NULL 
                                         AND han_thanh_toan <= NOW()");
        if (!empty($overdueClaims)) {
            foreach ($overdueClaims as $auc) {
                $id_dg = (int)$auc['id_daugia'];
                $loai = $auc['loai_nguoi_mua'] ?? 'winner';
                $gia_goc = (float)$auc['gia_khoi_diem'];

                if ($loai === 'winner') {
                    if (!empty($auc['id_hang_2'])) {
                        // Chuyển quyền xuống Hạng 2: Mua với GIÁ KHỞI ĐIỂM trong 12 giờ
                        $db->execP("UPDATE phien_daugia 
                                    SET id_nguoi_duoc_mua = :id2,
                                        gia_duoc_mua = :gia_goc,
                                        loai_nguoi_mua = 'runner_up',
                                        so_gio_han_tt = 12,
                                        han_thanh_toan = DATE_ADD(NOW(), INTERVAL 12 HOUR),
                                        trang_thai_tt = 'passed_to_runner_up'
                                    WHERE id_daugia = :id_dg", [
                            ':id2' => $auc['id_hang_2'],
                            ':gia_goc' => $gia_goc,
                            ':id_dg' => $id_dg
                        ]);
                    } elseif (!empty($auc['id_hang_3'])) {
                        // Không có Hạng 2 thì chuyển xuống Hạng 3: Mua với GIÁ KHỞI ĐIỂM trong 6 giờ
                        $db->execP("UPDATE phien_daugia 
                                    SET id_nguoi_duoc_mua = :id3,
                                        gia_duoc_mua = :gia_goc,
                                        loai_nguoi_mua = 'third_place',
                                        so_gio_han_tt = 6,
                                        han_thanh_toan = DATE_ADD(NOW(), INTERVAL 6 HOUR),
                                        trang_thai_tt = 'passed_to_third_place'
                                    WHERE id_daugia = :id_dg", [
                            ':id3' => $auc['id_hang_3'],
                            ':gia_goc' => $gia_goc,
                            ':id_dg' => $id_dg
                        ]);
                    } else {
                        $db->execP("UPDATE phien_daugia SET id_nguoi_duoc_mua = NULL, loai_nguoi_mua = 'none', trang_thai_tt = 'expired' WHERE id_daugia = :id_dg", [':id_dg' => $id_dg]);
                    }
                } elseif ($loai === 'runner_up') {
                    if (!empty($auc['id_hang_3'])) {
                        // Hạng 2 quá hạn 12h -> Chuyển quyền xuống Hạng 3: Mua với GIÁ KHỞI ĐIỂM trong 6 giờ
                        $db->execP("UPDATE phien_daugia 
                                    SET id_nguoi_duoc_mua = :id3,
                                        gia_duoc_mua = :gia_goc,
                                        loai_nguoi_mua = 'third_place',
                                        so_gio_han_tt = 6,
                                        han_thanh_toan = DATE_ADD(NOW(), INTERVAL 6 HOUR),
                                        trang_thai_tt = 'passed_to_third_place'
                                    WHERE id_daugia = :id_dg", [
                            ':id3' => $auc['id_hang_3'],
                            ':gia_goc' => $gia_goc,
                            ':id_dg' => $id_dg
                        ]);
                    } else {
                        $db->execP("UPDATE phien_daugia SET id_nguoi_duoc_mua = NULL, loai_nguoi_mua = 'none', trang_thai_tt = 'expired' WHERE id_daugia = :id_dg", [':id_dg' => $id_dg]);
                    }
                } else {
                    // Hạng 3 cũng quá hạn 6h -> Hết hạn toàn bộ
                    $db->execP("UPDATE phien_daugia SET id_nguoi_duoc_mua = NULL, loai_nguoi_mua = 'none', trang_thai_tt = 'expired' WHERE id_daugia = :id_dg", [':id_dg' => $id_dg]);
                }
            }
        }
    }

    // Lấy danh sách phiên đấu giá hot cho Trang chủ
    public function getPhienDauGiaHot($limit = 4) {
        $db = new connect();
        $select = "SELECT d.*, s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang, s.xuat_xu, l.ten_loai,
                          COUNT(ls.id_lichsu) as so_luot_dau,
                          TIMESTAMPDIFF(SECOND, NOW(), d.thoi_gian_ket_thuc) as giay_con_lai
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   LEFT JOIN lichsu_daugia ls ON d.id_daugia = ls.id_daugia 
                   WHERE d.trang_thai = 1 
                   GROUP BY d.id_daugia 
                   ORDER BY d.thoi_gian_ket_thuc ASC 
                   LIMIT " . intval($limit);
        return $db->getList($select);
    }

    // Lấy danh sách sàn đấu giá theo bộ lọc
    public function getPhienDauGiaList($status = 'all', $id_loai = 0, $start = 0, $limit = 9) {
        $db = new connect();
        $where = " WHERE 1=1 ";
        $params = [];

        if ($status === 'active') {
            $where .= " AND d.trang_thai = 1 ";
        } elseif ($status === 'upcoming') {
            $where .= " AND d.trang_thai = 0 ";
        } elseif ($status === 'ended') {
            $where .= " AND d.trang_thai IN (2, 3) ";
        }

        if ($id_loai > 0) {
            $where .= " AND s.id_loai = :id_loai ";
            $params[':id_loai'] = $id_loai;
        }

        $select = "SELECT d.*, s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang, s.xuat_xu, l.ten_loai,
                          k.ten_khachhang as ten_nguoi_thang,
                          COUNT(ls.id_lichsu) as so_luot_dau,
                          TIMESTAMPDIFF(SECOND, NOW(), d.thoi_gian_ket_thuc) as giay_con_lai
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   LEFT JOIN khachhang k ON d.id_nguoi_thang = k.id_khachhang
                   LEFT JOIN lichsu_daugia ls ON d.id_daugia = ls.id_daugia 
                   $where 
                   GROUP BY d.id_daugia 
                   ORDER BY (d.trang_thai = 1) DESC, d.thoi_gian_ket_thuc ASC 
                   LIMIT " . intval($start) . ", " . intval($limit);

        return $db->getListP($select, $params);
    }

    public function countPhienDauGia($status = 'all', $id_loai = 0) {
        $db = new connect();
        $where = " WHERE 1=1 ";
        $params = [];

        if ($status === 'active') {
            $where .= " AND d.trang_thai = 1 ";
        } elseif ($status === 'upcoming') {
            $where .= " AND d.trang_thai = 0 ";
        } elseif ($status === 'ended') {
            $where .= " AND d.trang_thai IN (2, 3) ";
        }

        if ($id_loai > 0) {
            $where .= " AND s.id_loai = :id_loai ";
            $params[':id_loai'] = $id_loai;
        }

        $select = "SELECT COUNT(DISTINCT d.id_daugia) as total 
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   $where";
        $row = $db->getInstanceP($select, $params);
        return $row['total'] ?? 0;
    }

    // Chi tiết 1 phiên đấu giá (Kèm thông tin Top 3 & Người đang giữ quyền thanh toán)
    public function getPhienDauGiaDetail($id_daugia) {
        $db = new connect();
        $select = "SELECT d.*, s.ten_sanpham, s.hinh_anh, s.hinh_anh_phu, s.video_url, s.chat_lieu, s.tinh_trang, s.kich_thuoc, s.xuat_xu, s.mo_ta, s.id_loai,
                          l.ten_loai, 
                          k1.ten_khachhang as ten_nguoi_thang,
                          k2.ten_khachhang as ten_hang_2,
                          k3.ten_khachhang as ten_hang_3,
                          kc.ten_khachhang as ten_nguoi_duoc_mua,
                          COUNT(ls.id_lichsu) as so_luot_dau,
                          TIMESTAMPDIFF(SECOND, NOW(), d.thoi_gian_ket_thuc) as giay_con_lai,
                          TIMESTAMPDIFF(SECOND, NOW(), d.han_thanh_toan) as giay_con_lai_tt
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   LEFT JOIN khachhang k1 ON d.id_nguoi_thang = k1.id_khachhang 
                   LEFT JOIN khachhang k2 ON d.id_hang_2 = k2.id_khachhang 
                   LEFT JOIN khachhang k3 ON d.id_hang_3 = k3.id_khachhang 
                   LEFT JOIN khachhang kc ON d.id_nguoi_duoc_mua = kc.id_khachhang 
                   LEFT JOIN lichsu_daugia ls ON d.id_daugia = ls.id_daugia 
                   WHERE d.id_daugia = :id 
                   GROUP BY d.id_daugia";
        $detail = $db->getInstanceP($select, [':id' => $id_daugia]);
        if ($detail) {
            $detail['top3_bidders'] = $this->xacDinhTop3NguoiDau($id_daugia);
        }
        return $detail;
    }

    // Lấy danh sách lịch sử đặt giá của 1 phiên
    public function getLichSuDauGia($id_daugia) {
        $db = new connect();
        $select = "SELECT ls.*, k.ten_khachhang, k.email 
                   FROM lichsu_daugia ls 
                   JOIN khachhang k ON ls.id_khachhang = k.id_khachhang 
                   WHERE ls.id_daugia = :id 
                   ORDER BY ls.gia_dat DESC, ls.id_lichsu DESC";
        return $db->getListP($select, [':id' => $id_daugia]);
    }

    // Thực hiện đặt giá (Bid) an toàn + Chống tự nâng giá (Self-Bid Prevention) + Chống bắn tỉa phút chót (Anti-Sniping)
    public function datGia($id_daugia, $id_khachhang, $gia_dat, $ghi_chu = '') {
        $db = new connect();
        // Kiểm tra phiên đấu giá
        $session = $this->getPhienDauGiaDetail($id_daugia);
        if (!$session) {
            return ['status' => false, 'message' => 'Phiên đấu giá không tồn tại!'];
        }

        if ($session['trang_thai'] != 1 || $session['giay_con_lai'] <= 0) {
            return ['status' => false, 'message' => 'Phiên đấu giá đã kết thúc hoặc chưa bắt đầu!'];
        }

        // 1. Kiểm tra người đang dẫn đầu hiện tại (Chống tự đặt giá đè lên chính mình)
        $currentLeader = $db->getInstanceP(
            "SELECT id_khachhang, gia_dat FROM lichsu_daugia WHERE id_daugia = :id ORDER BY gia_dat DESC, id_lichsu ASC LIMIT 1",
            [':id' => $id_daugia]
        );
        if ($currentLeader && (int)$currentLeader['id_khachhang'] === (int)$id_khachhang) {
            return [
                'status' => false,
                'message' => 'Bạn hiện đang là người trả giá cao nhất (Đang dẫn đầu) của phiên này! Không cần đặt đè lên giá của chính mình.'
            ];
        }

        $gia_toi_thieu = ($session['so_luot_dau'] > 0) ? ($session['gia_hien_tai'] + $session['buoc_gia']) : $session['gia_khoi_diem'];

        if ($gia_dat < $gia_toi_thieu) {
            return [
                'status' => false, 
                'message' => 'Giá đặt phải tối thiểu là ' . number_format($gia_toi_thieu, 0, ',', '.') . ' VNĐ (Giá hiện tại + Bước giá)!'
            ];
        }

        try {
            // 2. Thêm bản ghi lịch sử đặt giá
            if (empty($ghi_chu)) {
                $ghi_chu = 'Đặt giá trực tuyến trên sàn';
            }
            $insert = "INSERT INTO lichsu_daugia (id_daugia, id_khachhang, gia_dat, ghi_chu) 
                       VALUES (:id_dg, :id_kh, :gia, :note)";
            $db->execP($insert, [
                ':id_dg' => $id_daugia,
                ':id_kh' => $id_khachhang,
                ':gia' => $gia_dat,
                ':note' => $ghi_chu
            ]);

            // 3. Cơ chế Anti-Sniping (Chống bắn tỉa phút chót: Nếu còn <= 60 giây thì tự động cộng thêm 2 phút)
            $extended = false;
            if ((int)$session['giay_con_lai'] > 0 && (int)$session['giay_con_lai'] <= 60) {
                $update = "UPDATE phien_daugia 
                           SET gia_hien_tai = :gia, 
                               thoi_gian_ket_thuc = DATE_ADD(thoi_gian_ket_thuc, INTERVAL 2 MINUTE) 
                           WHERE id_daugia = :id_dg";
                $db->execP($update, [':gia' => $gia_dat, ':id_dg' => $id_daugia]);
                $extended = true;
            } else {
                // Cập nhật giá hiện tại của phiên đấu giá
                $update = "UPDATE phien_daugia SET gia_hien_tai = :gia WHERE id_daugia = :id_dg";
                $db->execP($update, [':gia' => $gia_dat, ':id_dg' => $id_daugia]);
            }

            $updatedSession = $this->getPhienDauGiaDetail($id_daugia);
            $msg = 'Đặt giá thành công! Bạn đang là người trả giá cao nhất (' . number_format($gia_dat, 0, ',', '.') . ' VNĐ).';
            if ($extended) {
                $msg .= ' [Anti-Sniping: Phiên đấu giá được tự động cộng thêm 2 phút bù giờ!]';
            }

            return [
                'status' => true,
                'message' => $msg,
                'new_price' => $gia_dat,
                'extended' => $extended,
                'giay_con_lai' => (int)($updatedSession['giay_con_lai'] ?? 0)
            ];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Có lỗi xảy ra khi đặt giá: ' . $e->getMessage()];
        }
    }

    // Mua ngay trong phiên đấu giá
    public function muaNgayDauGia($id_daugia, $id_khachhang) {
        $db = new connect();
        $session = $this->getPhienDauGiaDetail($id_daugia);
        if (!$session || empty($session['gia_mua_ngay'])) {
            return ['status' => false, 'message' => 'Phiên đấu giá không hỗ trợ mua ngay!'];
        }

        if ($session['trang_thai'] != 1 || $session['giay_con_lai'] <= 0) {
            return ['status' => false, 'message' => 'Phiên đấu giá đã kết thúc!'];
        }

        $gia_mua_ngay = $session['gia_mua_ngay'];

        // Thêm vào lịch sử đấu giá giá mua ngay
        $insert = "INSERT INTO lichsu_daugia (id_daugia, id_khachhang, gia_dat, ghi_chu) 
                   VALUES (:id_dg, :id_kh, :gia, 'Mua ngay kết thúc sớm')";
        $db->execP($insert, [
            ':id_dg' => $id_daugia,
            ':id_kh' => $id_khachhang,
            ':gia' => $gia_mua_ngay
        ]);

        // Chốt phiên và tính Top 3
        $this->chotKetQuaPhien($id_daugia, true);

        return ['status' => true, 'message' => 'Chúc mừng! Bạn đã mua ngay và thắng phiên đấu giá thành công!'];
    }

    // Đánh dấu phiên đấu giá đã được người thắng / người được chuyển quyền thanh toán thành công
    public function danhDauDaThanhToanDauGia($id_daugia, $id_hoadon) {
        $db = new connect();
        $update = "UPDATE phien_daugia 
                   SET trang_thai_tt = 'paid', 
                       id_hoadon_thang = :id_hd 
                   WHERE id_daugia = :id_dg";
        return $db->execP($update, [':id_hd' => $id_hoadon, ':id_dg' => $id_daugia]);
    }

    // Lấy danh sách lịch sử đấu giá của 1 người dùng (Kèm đầy đủ trạng thái Top 1, Top 2, Top 3 & Quyền thanh toán)
    public function getLichSuDauGiaUser($id_khachhang) {
        $db = new connect();
        $select = "SELECT ls.*, 
                          d.trang_thai as trang_thai_phien, 
                          d.gia_khoi_diem,
                          d.gia_hien_tai, 
                          d.buoc_gia,
                          d.id_nguoi_thang,
                          d.id_hang_2,
                          d.gia_hang_2,
                          d.id_hang_3,
                          d.gia_hang_3,
                          d.id_nguoi_duoc_mua,
                          d.gia_duoc_mua,
                          d.loai_nguoi_mua,
                          d.han_thanh_toan,
                          d.so_gio_han_tt,
                          d.trang_thai_tt,
                          d.id_hoadon_thang,
                          TIMESTAMPDIFF(SECOND, NOW(), d.thoi_gian_ket_thuc) as giay_con_lai,
                          TIMESTAMPDIFF(SECOND, NOW(), d.han_thanh_toan) as giay_con_lai_tt,
                          s.id_sanpham, s.ten_sanpham, s.hinh_anh, s.chat_lieu
                   FROM lichsu_daugia ls 
                   JOIN phien_daugia d ON ls.id_daugia = d.id_daugia 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   WHERE ls.id_khachhang = :id_kh 
                   ORDER BY ls.id_lichsu DESC";
        return $db->getListP($select, [':id_kh' => $id_khachhang]);
    }

    // Lấy danh sách tổng hợp theo từng phiên đấu giá mà người dùng đã tham gia (Dùng cho trang Hồ sơ & Thông báo)
    public function getPhienDaThamGiaUser($id_khachhang) {
        $db = new connect();
        $select = "SELECT d.*,
                          s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang,
                          MAX(ls.gia_dat) as gia_cao_nhat_cua_toi,
                          COUNT(ls.id_lichsu) as so_lan_toi_dat,
                          MAX(ls.thoi_gian_dat) as lan_cuoi_toi_dat,
                          TIMESTAMPDIFF(SECOND, NOW(), d.thoi_gian_ket_thuc) as giay_con_lai,
                          TIMESTAMPDIFF(SECOND, NOW(), d.han_thanh_toan) as giay_con_lai_tt,
                          (SELECT id_khachhang FROM lichsu_daugia WHERE id_daugia = d.id_daugia ORDER BY gia_dat DESC, id_lichsu ASC LIMIT 1) as id_nguoi_dan_dau
                   FROM lichsu_daugia ls
                   JOIN phien_daugia d ON ls.id_daugia = d.id_daugia
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham
                   WHERE ls.id_khachhang = :id_kh
                   GROUP BY d.id_daugia
                   ORDER BY MAX(ls.id_lichsu) DESC";
        return $db->getListP($select, [':id_kh' => $id_khachhang]);
    }

    // Lấy danh sách các phiên người dùng đang có quyền thanh toán (Thắng Hạng 1, hoặc được chuyển quyền Hạng 2 / Hạng 3)
    public function getPhienThangUser($id_khachhang) {
        $db = new connect();
        $select = "SELECT d.*, s.ten_sanpham, s.hinh_anh, s.chat_lieu, s.tinh_trang,
                          TIMESTAMPDIFF(SECOND, NOW(), d.han_thanh_toan) as giay_con_lai_tt
                   FROM phien_daugia d 
                   JOIN sanpham s ON d.id_sanpham = s.id_sanpham 
                   WHERE (d.id_nguoi_thang = :id_kh OR d.id_nguoi_duoc_mua = :id_kh2) AND d.trang_thai = 2 
                   ORDER BY d.id_daugia DESC";
        return $db->getListP($select, [':id_kh' => $id_khachhang, ':id_kh2' => $id_khachhang]);
    }
}
?>
