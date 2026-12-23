<?php
/**
 * Lớp kết nối Database bằng PDO chuẩn MVC
 */
class connect {
    var $db = null;

    public function __construct() {
        $dsn = 'mysql:host=localhost;dbname=shop_noithat;charset=utf8mb4';
        $user = 'root';
        $pass = '';
        try {
            $this->db = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]);
        } catch (PDOException $e) {
            echo "Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage();
            exit();
        }
    }

    // Lấy danh sách nhiều bản ghi (Query trực tiếp)
    public function getList($select) {
        $stmt = $this->db->query($select);
        return $stmt ? $stmt->fetchAll() : [];
    }

    // Lấy 1 bản ghi duy nhất (Query trực tiếp)
    public function getInstance($select) {
        $results = $this->db->query($select);
        $result = $results->fetch();
        return $result;
    }

    // Thực thi câu lệnh Insert/Update/Delete trực tiếp
    public function exec($query) {
        $result = $this->db->exec($query);
        return $result;
    }

    // Thực thi Prepared Statement an toàn (Insert/Update/Delete)
    public function execP($query, $params = []) {
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute($params);
        return $result;
    }

    // Lấy danh sách nhiều bản ghi qua Prepared Statement
    public function getListP($query, $params = []) {
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Lấy 1 bản ghi qua Prepared Statement
    public function getInstanceP($query, $params = []) {
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    // Lấy ID vừa chèn tự động tăng
    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }
}
?>
