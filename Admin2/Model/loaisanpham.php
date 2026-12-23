<?php
class loaisanpham {
    public function __construct() {}

    public function getLoaiAll() {
        $db = new connect();
        $select = "SELECT l.*, COUNT(s.id_sanpham) as so_luong_sp 
                   FROM loai_sanpham l 
                   LEFT JOIN sanpham s ON l.id_loai = s.id_loai 
                   GROUP BY l.id_loai 
                   ORDER BY l.id_loai ASC";
        return $db->getList($select);
    }

    public function getLoaiById($id) {
        $db = new connect();
        $select = "SELECT * FROM loai_sanpham WHERE id_loai = :id";
        return $db->getInstanceP($select, [':id' => $id]);
    }

    public function themLoai($ten_loai, $mo_ta, $hinh_anh = '') {
        $db = new connect();
        $insert = "INSERT INTO loai_sanpham (ten_loai, mo_ta, hinh_anh) VALUES (:ten, :mota, :img)";
        return $db->execP($insert, [
            ':ten' => $ten_loai,
            ':mota' => $mo_ta,
            ':img' => $hinh_anh
        ]);
    }

    public function suaLoai($id, $ten_loai, $mo_ta, $hinh_anh = '') {
        $db = new connect();
        if (!empty($hinh_anh)) {
            $update = "UPDATE loai_sanpham SET ten_loai = :ten, mo_ta = :mota, hinh_anh = :img WHERE id_loai = :id";
            return $db->execP($update, [
                ':ten' => $ten_loai,
                ':mota' => $mo_ta,
                ':img' => $hinh_anh,
                ':id' => $id
            ]);
        } else {
            $update = "UPDATE loai_sanpham SET ten_loai = :ten, mo_ta = :mota WHERE id_loai = :id";
            return $db->execP($update, [
                ':ten' => $ten_loai,
                ':mota' => $mo_ta,
                ':id' => $id
            ]);
        }
    }

    public function xoaLoai($id) {
        $db = new connect();
        $delete = "DELETE FROM loai_sanpham WHERE id_loai = :id";
        return $db->execP($delete, [':id' => $id]);
    }
}
?>
