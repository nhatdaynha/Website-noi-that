<?php
class hanghoa {
    private static $adminSynced = false;

    public function __construct() {
        $this->syncFromFrontendModel();
    }

    private function syncFromFrontendModel() {
        if (self::$adminSynced) return;
        self::$adminSynced = true;

        try {
            // Đọc và chạy hàm ensureSyncedProducts từ Model/hanghoa.php bằng cách tạo bản sao tạm nếu cần
            $frontFile = __DIR__ . '/../../Model/hanghoa.php';
            if (file_exists($frontFile)) {
                $code = file_get_contents($frontFile);
                if (strpos($code, 'class hanghoa') !== false && !class_exists('front_hanghoa_auto_sync', false)) {
                    $renamed = str_replace('class hanghoa', 'class front_hanghoa_auto_sync', $code);
                    $renamed = preg_replace('/^\s*<\?php/i', '', $renamed);
                    $renamed = preg_replace('/\?>\s*$/', '', $renamed);
                    eval($renamed);
                    if (class_exists('front_hanghoa_auto_sync', false)) {
                        new front_hanghoa_auto_sync();
                    }
                }
            }
        } catch (Exception $e) {}
    }

    // Lấy tất cả sản phẩm
    public function getHangHoaAll() {
        $db = new connect();
        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   ORDER BY s.id_sanpham DESC";
        return $db->getList($select);
    }

    // Lấy 1 sản phẩm theo ID
    public function getHangHoaById($id) {
        $db = new connect();
        $select = "SELECT * FROM sanpham WHERE id_sanpham = :id";
        return $db->getInstanceP($select, [':id' => $id]);
    }

    // Thêm sản phẩm mới (Hỗ trợ nhiều ảnh album & Video)
    public function themHangHoa($ten_sanpham, $id_loai, $gia_ban, $gia_khoi_diem, $hinh_anh, $chat_lieu, $tinh_trang, $kich_thuoc, $xuat_xu, $mo_ta, $so_luong_ton, $loai_hinh, $noi_bat, $hinh_anh_phu = null, $video_url = null, $video_cover = null) {
        $db = new connect();
        $insert = "INSERT INTO sanpham (ten_sanpham, id_loai, gia_ban, gia_khoi_diem, hinh_anh, hinh_anh_phu, video_url, video_cover, chat_lieu, tinh_trang, kich_thuoc, xuat_xu, mo_ta, so_luong_ton, loai_hinh, noi_bat, ngay_them) 
                   VALUES (:ten, :id_loai, :gia_ban, :gia_kd, :img, :img_phu, :v_url, :v_cover, :cl, :tt, :kt, :xx, :mota, :sl, :lh, :nb, NOW())";
        return $db->execP($insert, [
            ':ten' => $ten_sanpham,
            ':id_loai' => $id_loai,
            ':gia_ban' => $gia_ban,
            ':gia_kd' => $gia_khoi_diem,
            ':img' => $hinh_anh,
            ':img_phu' => $hinh_anh_phu,
            ':v_url' => $video_url,
            ':v_cover' => $video_cover,
            ':cl' => $chat_lieu,
            ':tt' => $tinh_trang,
            ':kt' => $kich_thuoc,
            ':xx' => $xuat_xu,
            ':mota' => $mo_ta,
            ':sl' => $so_luong_ton,
            ':lh' => $loai_hinh,
            ':nb' => $noi_bat
        ]);
    }

    // Cập nhật sản phẩm (Hỗ trợ nhiều ảnh album & Video)
    public function suaHangHoa($id, $ten_sanpham, $id_loai, $gia_ban, $gia_khoi_diem, $hinh_anh, $chat_lieu, $tinh_trang, $kich_thuoc, $xuat_xu, $mo_ta, $so_luong_ton, $loai_hinh, $noi_bat, $hinh_anh_phu = null, $video_url = null, $video_cover = null) {
        $db = new connect();
        if (!empty($hinh_anh)) {
            $update = "UPDATE sanpham SET ten_sanpham = :ten, id_loai = :id_loai, gia_ban = :gia_ban, gia_khoi_diem = :gia_kd, 
                              hinh_anh = :img, hinh_anh_phu = :img_phu, video_url = :v_url, video_cover = :v_cover,
                              chat_lieu = :cl, tinh_trang = :tt, kich_thuoc = :kt, xuat_xu = :xx, 
                              mo_ta = :mota, so_luong_ton = :sl, loai_hinh = :lh, noi_bat = :nb 
                       WHERE id_sanpham = :id";
            return $db->execP($update, [
                ':ten' => $ten_sanpham,
                ':id_loai' => $id_loai,
                ':gia_ban' => $gia_ban,
                ':gia_kd' => $gia_khoi_diem,
                ':img' => $hinh_anh,
                ':img_phu' => $hinh_anh_phu,
                ':v_url' => $video_url,
                ':v_cover' => $video_cover,
                ':cl' => $chat_lieu,
                ':tt' => $tinh_trang,
                ':kt' => $kich_thuoc,
                ':xx' => $xuat_xu,
                ':mota' => $mo_ta,
                ':sl' => $so_luong_ton,
                ':lh' => $loai_hinh,
                ':nb' => $noi_bat,
                ':id' => $id
            ]);
        } else {
            $update = "UPDATE sanpham SET ten_sanpham = :ten, id_loai = :id_loai, gia_ban = :gia_ban, gia_khoi_diem = :gia_kd, 
                              hinh_anh_phu = :img_phu, video_url = :v_url, video_cover = :v_cover,
                              chat_lieu = :cl, tinh_trang = :tt, kich_thuoc = :kt, xuat_xu = :xx, 
                              mo_ta = :mota, so_luong_ton = :sl, loai_hinh = :lh, noi_bat = :nb 
                       WHERE id_sanpham = :id";
            return $db->execP($update, [
                ':ten' => $ten_sanpham,
                ':id_loai' => $id_loai,
                ':gia_ban' => $gia_ban,
                ':gia_kd' => $gia_khoi_diem,
                ':img_phu' => $hinh_anh_phu,
                ':v_url' => $video_url,
                ':v_cover' => $video_cover,
                ':cl' => $chat_lieu,
                ':tt' => $tinh_trang,
                ':kt' => $kich_thuoc,
                ':xx' => $xuat_xu,
                ':mota' => $mo_ta,
                ':sl' => $so_luong_ton,
                ':lh' => $loai_hinh,
                ':nb' => $noi_bat,
                ':id' => $id
            ]);
        }
    }

    // Xóa sản phẩm
    public function xoaHangHoa($id) {
        $db = new connect();
        $query = "DELETE FROM sanpham WHERE id_sanpham = :id";
        return $db->execP($query, [':id' => $id]);
    }
}
?>