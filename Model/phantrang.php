<?php
class phantrang {
    // Tính tổng số trang
    public function findPage($total, $limit) {
        return (($total % $limit) == 0) ? ($total / $limit) : (floor($total / $limit) + 1);
    }

    // Tính vị trí bắt đầu (OFFSET)
    public function findStart($limit) {
        if (!isset($_GET['page']) || ($_GET['page'] == "1")) {
            $start = 0;
            $_GET['page'] = 1;
        } else {
            $start = ($_GET['page'] - 1) * $limit;
        }
        return $start;
    }
}
?>
