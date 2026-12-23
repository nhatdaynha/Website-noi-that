<?php
/**
 * Lớp kết nối Database Admin2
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
            echo "Lỗi kết nối cơ sở dữ liệu Admin: " . $e->getMessage();
            exit();
        }
    }

    public function getList($select) {
        $stmt = $this->db->query($select);
        return $stmt ? $stmt->fetchAll() : [];
    }

    public function getInstance($select) {
        $results = $this->db->query($select);
        return $results->fetch();
    }

    public function exec($query) {
        return $this->db->exec($query);
    }

    public function execP($query, $params = []) {
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function getListP($query, $params = []) {
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getInstanceP($query, $params = []) {
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }
}
?>
