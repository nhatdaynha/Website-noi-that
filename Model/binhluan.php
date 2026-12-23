<?php
/**
 * MODEL: binhluan.php (Quản lý Bình luận & Đánh giá sao sản phẩm theo chuẩn MVC & OOP)
 */
class binhluan {
    private static $schemaInitialized = false;

    public function __construct() {
        $this->ensureBinhLuanSchema();
    }

    // Tự động khởi tạo bảng binhluan & dữ liệu đánh giá mẫu thực tế nếu chưa có
    public function ensureBinhLuanSchema() {
        if (self::$schemaInitialized) return;
        self::$schemaInitialized = true;

        try {
            $db = new connect();
            $db->exec("CREATE TABLE IF NOT EXISTS `binhluan` (
                `id_binhluan` INT AUTO_INCREMENT PRIMARY KEY,
                `id_sanpham` INT NOT NULL,
                `id_khachhang` INT NOT NULL,
                `so_sao` TINYINT DEFAULT 5 COMMENT 'Điểm đánh giá từ 1 đến 5 sao',
                `noi_dung` TEXT NOT NULL,
                `phan_hoi_admin` TEXT DEFAULT NULL COMMENT 'Phản hồi chính thức từ Quản trị viên Mộc Cổ Xưa',
                `ngay_phan_hoi` DATETIME DEFAULT NULL,
                `trang_thai` TINYINT DEFAULT 1 COMMENT '1: Hiển thị, 0: Đang ẩn, 2: Vi phạm/Spam',
                `da_mua_hang` TINYINT DEFAULT 0 COMMENT '1: Đã mua hàng tại tiệm, 0: Khách quan tâm',
                `huu_ich` INT DEFAULT 0 COMMENT 'Số lượt đánh giá hữu ích',
                `ngay_binhluan` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            // Kiểm tra và bổ sung các cột nếu bảng đã tồn tại từ trước
            $cols = $db->getList("SHOW COLUMNS FROM binhluan");
            $existing = [];
            foreach ($cols as $c) {
                $existing[$c['Field']] = true;
            }
            if (!isset($existing['so_sao'])) {
                $db->exec("ALTER TABLE binhluan ADD COLUMN so_sao TINYINT DEFAULT 5 AFTER id_khachhang");
            }
            if (!isset($existing['phan_hoi_admin'])) {
                $db->exec("ALTER TABLE binhluan ADD COLUMN phan_hoi_admin TEXT DEFAULT NULL AFTER noi_dung");
            }
            if (!isset($existing['ngay_phan_hoi'])) {
                $db->exec("ALTER TABLE binhluan ADD COLUMN ngay_phan_hoi DATETIME DEFAULT NULL AFTER phan_hoi_admin");
            }
            if (!isset($existing['trang_thai'])) {
                $db->exec("ALTER TABLE binhluan ADD COLUMN trang_thai TINYINT DEFAULT 1 AFTER ngay_phan_hoi");
            }
            if (!isset($existing['da_mua_hang'])) {
                $db->exec("ALTER TABLE binhluan ADD COLUMN da_mua_hang TINYINT DEFAULT 0 AFTER trang_thai");
            }
            if (!isset($existing['huu_ich'])) {
                $db->exec("ALTER TABLE binhluan ADD COLUMN huu_ich INT DEFAULT 0 AFTER da_mua_hang");
            }

            // Dọn các bình luận của sản phẩm đã bị xóa
            $db->exec("DELETE FROM binhluan WHERE id_sanpham NOT IN (SELECT id_sanpham FROM sanpham)");

            // Tạo dữ liệu bình luận mẫu thực tế nếu bảng đang trống
            $countRow = $db->getInstance("SELECT COUNT(*) AS cnt FROM binhluan");
            if (($countRow['cnt'] ?? 0) == 0) {
                $products = $db->getList("SELECT id_sanpham, ten_sanpham FROM sanpham ORDER BY id_sanpham ASC LIMIT 8");
                if (!empty($products)) {
                    $sampleReviews = [
                        [
                            'idx' => 0,
                            'id_kh' => 2,
                            'so_sao' => 5,
                            'noi_dung' => 'Bộ trường kỷ giao tới nhà nhìn ngoài đời thực còn bề thế và sắc nét hơn trong ảnh rất nhiều. Chất gỗ gụ ta nặng trịch, mộng thắt kín khít, đục chạm tích cổ đồ kênh bong rất có hồn. Anh em tài xế xe tải bọc xốp 3 lớp cẩn thận, kê tận phòng khách.',
                            'phan_hoi' => 'Mộc Cổ Xưa chân thành cảm ơn anh Nguyễn Văn An đã tin tưởng sưu tầm tác phẩm! Chúc gia đình anh luôn an khang, thịnh vượng. Khi cần bảo dưỡng đánh sáp ong định kỳ anh cứ nhắn hotline xưởng nhé ạ!',
                            'da_mua' => 1,
                            'huu_ich' => 14,
                            'days_ago' => 5
                        ],
                        [
                            'idx' => 0,
                            'id_kh' => 3,
                            'so_sao' => 5,
                            'noi_dung' => 'Mình rất ấn tượng với nước vecni trần của tiệm, sờ vào mát mịn đúng chất gỗ gụ Quảng Bình xưa. Đang cân nhắc lấy thêm chiếc tủ chè cánh khảm ốc để kê đồng bộ.',
                            'phan_hoi' => 'Dạ cảm ơn chị Trần Thị Bình ạ! Nếu chị lấy thêm tủ chè kê đồng bộ với trường kỷ, xưởng sẽ có mức ưu đãi tri ân khách quen và miễn phí vận chuyển tận nhà cho mình ạ.',
                            'da_mua' => 1,
                            'huu_ich' => 8,
                            'days_ago' => 3
                        ],
                        [
                            'idx' => 1,
                            'id_kh' => 4,
                            'so_sao' => 5,
                            'noi_dung' => 'Hàng đại 2m37 kê vào gian thờ và phòng khách nhà gỗ 5 gian cực kỳ cân đối. Vai cuốn dày dặn, vân gỗ gụ cuộn tự nhiên không vết rác. Rất đáng đồng tiền bát gạo!',
                            'phan_hoi' => 'Cảm ơn anh Phạm Hoàng Long đã gửi phản hồi quý báu! Xưởng cam kết bảo hành cốt gỗ trọn đời cho gia đình mình ạ.',
                            'da_mua' => 1,
                            'huu_ich' => 11,
                            'days_ago' => 4
                        ],
                        [
                            'idx' => 2,
                            'id_kh' => 2,
                            'so_sao' => 5,
                            'noi_dung' => 'Ốc khảm xà cừ Singapore lên màu đỏ lửa lấp lánh dưới ánh đèn vàng đẹp mê hồn. Nghệ nhân Hải Minh cẩn tỉ mỉ từng chi tiết nhỏ.',
                            'phan_hoi' => null,
                            'da_mua' => 0,
                            'huu_ich' => 6,
                            'days_ago' => 2
                        ],
                        [
                            'idx' => 3,
                            'id_kh' => 3,
                            'so_sao' => 4,
                            'noi_dung' => 'Tủ bày đồ dáng cá rất thanh thoát, trưng bình rượu và đồ gốm cổ nhìn sang hẳn phòng khách. Giao hàng hơi trễ khoảng 1 tiếng do kẹt xe nhưng nhân viên gọi báo trước rất lịch sự.',
                            'phan_hoi' => 'Dạ Mộc Cổ Xưa xin ghi nhận góp ý của chị Bình về thời gian vận chuyển và rất mong chị thông cảm do xe tải lớn di chuyển giờ cao điểm ạ. Cảm ơn chị đã ủng hộ xưởng!',
                            'da_mua' => 1,
                            'huu_ich' => 5,
                            'days_ago' => 1
                        ]
                    ];

                    foreach ($sampleReviews as $sr) {
                        $pItem = $products[$sr['idx']] ?? $products[0];
                        $id_sp = (int)$pItem['id_sanpham'];
                        $days = (int)$sr['days_ago'];
                        $ngayPh = $sr['phan_hoi'] ? "DATE_SUB(NOW(), INTERVAL " . max(0, $days - 1) . " DAY)" : "NULL";
                        $db->execP(
                            "INSERT INTO binhluan (id_sanpham, id_khachhang, so_sao, noi_dung, phan_hoi_admin, ngay_phan_hoi, trang_thai, da_mua_hang, huu_ich, ngay_binhluan)
                             VALUES (:id_sp, :id_kh, :sao, :nd, :ph, " . ($sr['phan_hoi'] ? "DATE_SUB(NOW(), INTERVAL 1 DAY)" : "NULL") . ", 1, :dm, :hi, DATE_SUB(NOW(), INTERVAL $days DAY))",
                            [
                                ':id_sp' => $id_sp,
                                ':id_kh' => $sr['id_kh'],
                                ':sao' => $sr['so_sao'],
                                ':nd' => $sr['noi_dung'],
                                ':ph' => $sr['phan_hoi'],
                                ':dm' => $sr['da_mua'],
                                ':hi' => $sr['huu_ich']
                            ]
                        );
                    }
                }
            }
        } catch (Throwable $e) {
            // Bỏ qua lỗi nếu DB đang khởi tạo
        }
    }

    // Kiểm tra xem khách hàng đã từng đặt mua sản phẩm này chưa (Verified Purchase)
    public function kiemTraDaMuaSanPham($id_khachhang, $id_sanpham) {
        if ($id_khachhang <= 0 || $id_sanpham <= 0) return 0;
        $db = new connect();
        $row = $db->getInstanceP(
            "SELECT COUNT(*) AS cnt
             FROM hoadon h
             JOIN chitiet_hoadon ct ON h.id_hoadon = ct.id_hoadon
             WHERE h.id_khachhang = :id_kh AND ct.id_sanpham = :id_sp AND h.trang_thai != 4",
            [':id_kh' => $id_khachhang, ':id_sp' => $id_sanpham]
        );
        return (($row['cnt'] ?? 0) > 0) ? 1 : 0;
    }

    // Lấy danh sách bình luận của 1 sản phẩm (Hiển thị bình luận đã duyệt; nếu là Admin thì thấy cả bình luận đang ẩn)
    public function getBinhLuanBySanPham($id_sanpham, $filter_sao = 0, $is_admin_viewer = false, $current_user_id = 0) {
        $db = new connect();
        $where = " WHERE b.id_sanpham = :id_sp ";
        $params = [':id_sp' => (int)$id_sanpham];

        if (!$is_admin_viewer) {
            if ($current_user_id > 0) {
                $where .= " AND (b.trang_thai = 1 OR b.id_khachhang = :uid) ";
                $params[':uid'] = (int)$current_user_id;
            } else {
                $where .= " AND b.trang_thai = 1 ";
            }
        }

        if ($filter_sao >= 1 && $filter_sao <= 5) {
            $where .= " AND b.so_sao = :sao ";
            $params[':sao'] = (int)$filter_sao;
        }

        $sql = "SELECT b.*, k.ten_khachhang, k.email, k.vai_tro
                FROM binhluan b
                JOIN khachhang k ON b.id_khachhang = k.id_khachhang
                $where
                ORDER BY b.ngay_binhluan DESC";
        return $db->getListP($sql, $params);
    }

    // Thống kê điểm đánh giá sao trung bình & phân bổ 1-5 sao của sản phẩm
    public function getThongKeDanhGiaSanPham($id_sanpham) {
        $db = new connect();
        $rows = $db->getListP(
            "SELECT so_sao, COUNT(*) AS so_luong
             FROM binhluan
             WHERE id_sanpham = :id_sp AND trang_thai = 1
             GROUP BY so_sao",
            [':id_sp' => (int)$id_sanpham]
        );

        $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $total = 0;
        $sumScore = 0;

        foreach ($rows as $r) {
            $star = max(1, min(5, (int)$r['so_sao']));
            $cnt = (int)$r['so_luong'];
            $breakdown[$star] += $cnt;
            $total += $cnt;
            $sumScore += ($star * $cnt);
        }

        $avg = $total > 0 ? round($sumScore / $total, 1) : 5.0;
        $percentages = [];
        for ($s = 5; $s >= 1; $s--) {
            $percentages[$s] = $total > 0 ? round(($breakdown[$s] / $total) * 100) : ($s === 5 ? 100 : 0);
        }

        return [
            'total' => $total,
            'avg' => $avg,
            'breakdown' => $breakdown,
            'percentages' => $percentages
        ];
    }

    // Thêm bình luận & đánh giá mới
    public function themBinhLuan($id_sanpham, $id_khachhang, $so_sao, $noi_dung) {
        $db = new connect();
        $so_sao = max(1, min(5, (int)$so_sao));
        $da_mua = $this->kiemTraDaMuaSanPham($id_khachhang, $id_sanpham);

        return $db->execP(
            "INSERT INTO binhluan (id_sanpham, id_khachhang, so_sao, noi_dung, trang_thai, da_mua_hang, ngay_binhluan)
             VALUES (:id_sp, :id_kh, :sao, :nd, 1, :dm, NOW())",
            [
                ':id_sp' => (int)$id_sanpham,
                ':id_kh' => (int)$id_khachhang,
                ':sao' => $so_sao,
                ':nd' => trim($noi_dung),
                ':dm' => $da_mua
            ]
        );
    }

    // Khách hàng tự chỉnh sửa bình luận của mình
    public function suaBinhLuanCuaToi($id_binhluan, $id_khachhang, $so_sao, $noi_dung) {
        $db = new connect();
        $so_sao = max(1, min(5, (int)$so_sao));
        return $db->execP(
            "UPDATE binhluan
             SET so_sao = :sao, noi_dung = :nd
             WHERE id_binhluan = :id_bl AND id_khachhang = :id_kh",
            [
                ':sao' => $so_sao,
                ':nd' => trim($noi_dung),
                ':id_bl' => (int)$id_binhluan,
                ':id_kh' => (int)$id_khachhang
            ]
        );
    }

    // Xóa bình luận (Chủ bình luận hoặc Admin)
    public function xoaBinhLuan($id_binhluan, $id_khachhang, $is_admin = false) {
        $db = new connect();
        if ($is_admin) {
            return $db->execP("DELETE FROM binhluan WHERE id_binhluan = :id", [':id' => (int)$id_binhluan]);
        }
        return $db->execP(
            "DELETE FROM binhluan WHERE id_binhluan = :id AND id_khachhang = :id_kh",
            [':id' => (int)$id_binhluan, ':id_kh' => (int)$id_khachhang]
        );
    }

    // Admin phản hồi trực tiếp từ trang chi tiết sản phẩm hoặc Admin Panel
    public function capNhatPhanHoiAdmin($id_binhluan, $phan_hoi) {
        $db = new connect();
        $phan_hoi = trim($phan_hoi);
        if ($phan_hoi === '') {
            return $db->execP(
                "UPDATE binhluan SET phan_hoi_admin = NULL, ngay_phan_hoi = NULL WHERE id_binhluan = :id",
                [':id' => (int)$id_binhluan]
            );
        }
        return $db->execP(
            "UPDATE binhluan SET phan_hoi_admin = :ph, ngay_phan_hoi = NOW() WHERE id_binhluan = :id",
            [':ph' => $phan_hoi, ':id' => (int)$id_binhluan]
        );
    }

    // Admin ẩn/hiện nhanh bình luận từ trang sản phẩm
    public function doiTrangThaiBinhLuan($id_binhluan, $trang_thai) {
        $db = new connect();
        return $db->execP(
            "UPDATE binhluan SET trang_thai = :tt WHERE id_binhluan = :id",
            [':tt' => (int)$trang_thai, ':id' => (int)$id_binhluan]
        );
    }

    // Tăng lượt "Hữu ích"
    public function tangLuotHuuIch($id_binhluan) {
        $db = new connect();
        $db->execP("UPDATE binhluan SET huu_ich = huu_ich + 1 WHERE id_binhluan = :id", [':id' => (int)$id_binhluan]);
        $row = $db->getInstanceP("SELECT huu_ich FROM binhluan WHERE id_binhluan = :id", [':id' => (int)$id_binhluan]);
        return (int)($row['huu_ich'] ?? 0);
    }
}
?>

