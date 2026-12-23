<?php
class giohang {
    public function __construct() {
        $this->initCart();
    }

    // Xác định key lưu trữ giỏ hàng: nếu đã đăng nhập thì theo user_id, nếu chưa thì dùng cart_guest
    private function getCartKey() {
        if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0) {
            return 'cart_user_' . (int)$_SESSION['user_id'];
        }
        return 'cart_guest';
    }

    // Khởi tạo và liên kết session giỏ hàng
    public function initCart() {
        $key = $this->getCartKey();
        if (!isset($_SESSION[$key]) || !is_array($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }
        // Nếu chuyển từ guest sang user đã đăng nhập mà cart_user rỗng và cart_guest có hàng -> tự động merge!
        if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0 && empty($_SESSION[$key]) && !empty($_SESSION['cart_guest'])) {
            $_SESSION[$key] = $_SESSION['cart_guest'];
            unset($_SESSION['cart_guest']);
        }
        // Đồng bộ tham chiếu $_SESSION['cart'] để tương thích tuyệt đối toàn hệ thống
        $_SESSION['cart'] = &$_SESSION[$key];
    }

    // Thêm sản phẩm vào giỏ hàng
    public function add_item($id_sanpham, $soluong = 1) {
        $this->initCart();
        $db = new connect();
        $select = "SELECT id_sanpham, ten_sanpham, gia_ban, hinh_anh, chat_lieu, tinh_trang 
                   FROM sanpham 
                   WHERE id_sanpham = :id";
        $sp = $db->getInstanceP($select, [':id' => $id_sanpham]);

        if (!$sp) {
            return false;
        }

        $id = (int)$id_sanpham;
        $soluong = max(1, (int)$soluong);

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['soluong'] += $soluong;
            $_SESSION['cart'][$id]['thanhtien'] = $_SESSION['cart'][$id]['soluong'] * $_SESSION['cart'][$id]['gia_ban'];
        } else {
            $_SESSION['cart'][$id] = [
                'id_sanpham' => $sp['id_sanpham'],
                'ten_sanpham' => $sp['ten_sanpham'],
                'gia_ban' => (float)$sp['gia_ban'],
                'hinh_anh' => $sp['hinh_anh'],
                'chat_lieu' => $sp['chat_lieu'],
                'tinh_trang' => $sp['tinh_trang'],
                'soluong' => $soluong,
                'thanhtien' => (float)$sp['gia_ban'] * $soluong
            ];
        }
        return true;
    }

    // Cập nhật số lượng
    public function update_item($id_sanpham, $soluong) {
        $this->initCart();
        $id = (int)$id_sanpham;
        $soluong = (int)$soluong;

        if (isset($_SESSION['cart'][$id])) {
            if ($soluong <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['soluong'] = $soluong;
                $_SESSION['cart'][$id]['thanhtien'] = $_SESSION['cart'][$id]['soluong'] * $_SESSION['cart'][$id]['gia_ban'];
            }
        }
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function delete_item($id_sanpham) {
        $this->initCart();
        $id = (int)$id_sanpham;
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
    }

    // Lấy tổng số lượng mặt hàng
    public function getCount() {
        $this->initCart();
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            return 0;
        }
        $count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['soluong'];
        }
        return $count;
    }

    // Lấy tổng tiền giỏ hàng
    public function getTotal() {
        $this->initCart();
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            return 0;
        }
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['thanhtien'];
        }
        return $total;
    }

    // Lấy toàn bộ items
    public function getItems() {
        $this->initCart();
        return $_SESSION['cart'] ?? [];
    }

    // Xóa trắng giỏ hàng
    public function emptyCart() {
        $this->initCart();
        $key = $this->getCartKey();
        $_SESSION[$key] = [];
        $_SESSION['cart'] = [];
    }
}
?>
