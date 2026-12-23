<?php
class thongtin {
    public function __construct() {
        $this->ensureTable();
    }

    private function ensureTable() {
        $db = new connect();
        $sql = "CREATE TABLE IF NOT EXISTS `thongtin_tiem` (
            `id_thongtin` int(11) NOT NULL AUTO_INCREMENT,
            `ten_tiem` varchar(255) NOT NULL DEFAULT 'Mộc Cổ Xưa',
            `hotline` varchar(50) NOT NULL DEFAULT '0708.362.513',
            `email` varchar(150) NOT NULL DEFAULT 'dangnhattrinhtran@gmail.com',
            `dia_chi` varchar(255) NOT NULL DEFAULT '553/16/4 Đ. Lũy Bán Bích, Phú Thạnh, TP. Hồ Chí Minh',
            `gio_mo_cua` varchar(150) DEFAULT '08:00 - 21:00 (Hàng ngày)',
            `gioi_thieu` text DEFAULT NULL,
            `la_chinh` tinyint(1) DEFAULT 1,
            `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id_thongtin`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        $db->exec($sql);
    }

    // Lấy thông tin cơ sở chính (dùng cho Header & Footer)
    public function getThongTinChinh() {
        $db = new connect();
        $sql = "SELECT * FROM `thongtin_tiem` WHERE `la_chinh` = 1 ORDER BY `id_thongtin` ASC LIMIT 1";
        $row = $db->getInstance($sql);
        if (!$row) {
            $sql2 = "SELECT * FROM `thongtin_tiem` ORDER BY `id_thongtin` ASC LIMIT 1";
            $row = $db->getInstance($sql2);
        }
        if (!$row) {
            // Fallback an toàn nếu chưa có bản ghi
            return [
                'id_thongtin' => 1,
                'ten_tiem' => 'Mộc Cổ Xưa',
                'hotline' => '0708.362.513',
                'email' => 'dangnhattrinhtran@gmail.com',
                'dia_chi' => '553/16/4 Đ. Lũy Bán Bích, Phú Thạnh, TP. Hồ Chí Minh',
                'gio_mo_cua' => '08:00 - 21:00 (Tất cả các ngày trong tuần)',
                'gioi_thieu' => 'Hệ thống sưu tầm, thẩm định, kinh doanh và sàn đấu giá trực tuyến đồ nội thất gỗ cổ, bàn ghế trường kỷ, sập gụ tủ chè, đồng hồ và tác phẩm mỹ nghệ xưa hàng đầu Việt Nam.',
                'la_chinh' => 1
            ];
        }
        return $row;
    }

    // Lấy toàn bộ danh sách các cơ sở / chi nhánh của tiệm
    public function getAllThongTin() {
        $db = new connect();
        $sql = "SELECT * FROM `thongtin_tiem` ORDER BY `la_chinh` DESC, `id_thongtin` ASC";
        return $db->getList($sql);
    }

    // Lấy chi tiết thông tin theo id
    public function getThongTinById($id) {
        $db = new connect();
        $sql = "SELECT * FROM `thongtin_tiem` WHERE `id_thongtin` = :id";
        return $db->getInstanceP($sql, [':id' => $id]);
    }

    // Thêm cơ sở / thông tin tiệm mới
    public function themThongTin($ten_tiem, $hotline, $email, $dia_chi, $gio_mo_cua = '', $gioi_thieu = '', $la_chinh = 0) {
        $db = new connect();
        if ($la_chinh == 1) {
            $db->exec("UPDATE `thongtin_tiem` SET `la_chinh` = 0");
        }
        $sql = "INSERT INTO `thongtin_tiem` (`ten_tiem`, `hotline`, `email`, `dia_chi`, `gio_mo_cua`, `gioi_thieu`, `la_chinh`) 
                VALUES (:ten, :hotline, :email, :diachi, :giomocua, :gioithieu, :lachinh)";
        return $db->execP($sql, [
            ':ten' => $ten_tiem,
            ':hotline' => $hotline,
            ':email' => $email,
            ':diachi' => $dia_chi,
            ':giomocua' => $gio_mo_cua,
            ':gioithieu' => $gioi_thieu,
            ':lachinh' => $la_chinh
        ]);
    }

    // Cập nhật thông tin cơ sở
    public function capNhatThongTin($id, $ten_tiem, $hotline, $email, $dia_chi, $gio_mo_cua = '', $gioi_thieu = '', $la_chinh = 0) {
        $db = new connect();
        if ($la_chinh == 1) {
            $db->exec("UPDATE `thongtin_tiem` SET `la_chinh` = 0 WHERE `id_thongtin` != " . (int)$id);
        }
        $sql = "UPDATE `thongtin_tiem` 
                SET `ten_tiem` = :ten, 
                    `hotline` = :hotline, 
                    `email` = :email, 
                    `dia_chi` = :diachi, 
                    `gio_mo_cua` = :giomocua, 
                    `gioi_thieu` = :gioithieu, 
                    `la_chinh` = :lachinh 
                WHERE `id_thongtin` = :id";
        return $db->execP($sql, [
            ':ten' => $ten_tiem,
            ':hotline' => $hotline,
            ':email' => $email,
            ':diachi' => $dia_chi,
            ':giomocua' => $gio_mo_cua,
            ':gioithieu' => $gioi_thieu,
            ':lachinh' => $la_chinh,
            ':id' => $id
        ]);
    }

    // Xóa cơ sở (bảo đảm giữ lại ít nhất 1 cơ sở)
    public function xoaThongTin($id) {
        $db = new connect();
        $count = $db->getInstance("SELECT COUNT(*) as total FROM `thongtin_tiem`");
        if ((int)($count['total'] ?? 0) <= 1) {
            return ['status' => false, 'message' => 'Không thể xóa cơ sở duy nhất của tiệm!'];
        }
        $sql = "DELETE FROM `thongtin_tiem` WHERE `id_thongtin` = :id";
        $db->execP($sql, [':id' => $id]);
        
        // Nếu vừa xóa cơ sở chính, đặt cơ sở đầu tiên còn lại làm chính
        $chinh = $db->getInstance("SELECT COUNT(*) as total FROM `thongtin_tiem` WHERE `la_chinh` = 1");
        if ((int)($chinh['total'] ?? 0) === 0) {
            $db->exec("UPDATE `thongtin_tiem` SET `la_chinh` = 1 ORDER BY `id_thongtin` ASC LIMIT 1");
        }
        return ['status' => true, 'message' => 'Xóa cơ sở thành công!'];
    }

    // Đặt làm cơ sở chính hiển thị trên website
    public function datLamChinh($id) {
        $db = new connect();
        $db->exec("UPDATE `thongtin_tiem` SET `la_chinh` = 0");
        $sql = "UPDATE `thongtin_tiem` SET `la_chinh` = 1 WHERE `id_thongtin` = :id";
        return $db->execP($sql, [':id' => $id]);
    }
}
?>
