<?php
class loaisanpham {
    public function __construct() {}

    // Lấy tất cả danh mục loại nội thất
    public function getLoai() {
        $db = new connect();
        $select = "SELECT * FROM loai_sanpham ORDER BY id_loai ASC";
        return $db->getList($select);
    }

    // Lấy thông tin 1 danh mục theo ID
    public function getLoaiById($id) {
        $db = new connect();
        $select = "SELECT * FROM loai_sanpham WHERE id_loai = :id";
        return $db->getInstanceP($select, [':id' => $id]);
    }

    // Đếm số lượng sản phẩm trong từng loại
    public function getLoaiWithCount() {
        $db = new connect();
        $select = "SELECT l.*, COUNT(s.id_sanpham) as so_luong_sp 
                   FROM loai_sanpham l 
                   LEFT JOIN sanpham s ON l.id_loai = s.id_loai 
                   GROUP BY l.id_loai 
                   ORDER BY l.id_loai ASC";
        return $db->getList($select);
    }
}
?>
