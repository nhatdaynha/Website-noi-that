<?php
class khachhang {
    public function __construct() {}

    // Đăng ký tài khoản mới (sử dụng password_hash)
    public function dangKy($ten, $email, $mat_khau, $sdt = '', $dia_chi = '') {
        $db = new connect();
        
        $email = trim(strtolower($email));
        // Kiểm tra email đã tồn tại chưa
        if ($this->kiemTraEmail($email)) {
            return ['status' => false, 'message' => 'Email này đã được sử dụng! Vui lòng chọn email khác hoặc đăng nhập.'];
        }

        $hashPassword = password_hash($mat_khau, PASSWORD_DEFAULT);
        $query = "INSERT INTO khachhang (ten_khachhang, email, mat_khau, dien_thoai, dia_chi, vai_tro, trang_thai, ngay_dang_ky) 
                  VALUES (:ten, :email, :pass, :sdt, :dia_chi, 0, 1, NOW())";
        
        $params = [
            ':ten' => $ten,
            ':email' => $email,
            ':pass' => $hashPassword,
            ':sdt' => $sdt,
            ':dia_chi' => $dia_chi
        ];

        if ($db->execP($query, $params)) {
            $id = $db->getLastInsertId();
            // Tự động đăng nhập sau khi đăng ký
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $ten;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 0;
            $_SESSION['user_phone'] = $sdt;
            $_SESSION['user_address'] = $dia_chi;

            return ['status' => true, 'id' => $id, 'message' => 'Đăng ký tài khoản thành công!'];
        }
        return ['status' => false, 'message' => 'Đăng ký thất bại, vui lòng thử lại sau!'];
    }

    // Đăng nhập tài khoản
    public function dangNhap($email, $mat_khau) {
        $db = new connect();
        $email = trim(strtolower($email));
        $query = "SELECT * FROM khachhang WHERE LOWER(email) = :email";
        $user = $db->getInstanceP($query, [':email' => $email]);

        if (!$user) {
            return ['status' => false, 'message' => 'Email không tồn tại trong hệ thống! Vui lòng kiểm tra lại hoặc đăng ký mới.'];
        }

        if ($user['trang_thai'] != 1) {
            return ['status' => false, 'message' => 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị!'];
        }

        // Kiểm tra mật khẩu (hỗ trợ password_verify, md5 fallback, plain text)
        $isMatch = password_verify($mat_khau, $user['mat_khau']) || 
                   $user['mat_khau'] === md5($mat_khau) || 
                   $user['mat_khau'] === $mat_khau;

        if ($isMatch) {
            // Lưu session Khách hàng (Tách biệt hoàn toàn, không can thiệp phiên Admin)
            $_SESSION['user_id'] = $user['id_khachhang'];
            $_SESSION['user_name'] = $user['ten_khachhang'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['vai_tro'];
            $_SESSION['user_phone'] = $user['dien_thoai'];
            $_SESSION['user_address'] = $user['dia_chi'];

            return ['status' => true, 'user' => $user];
        }

        return ['status' => false, 'message' => 'Mật khẩu không chính xác! Vui lòng kiểm tra lại.'];
    }

    // Kiểm tra email tồn tại
    public function kiemTraEmail($email) {
        $db = new connect();
        $email = trim(strtolower($email));
        $query = "SELECT COUNT(*) as count FROM khachhang WHERE LOWER(email) = :email";
        $row = $db->getInstanceP($query, [':email' => $email]);
        return ($row['count'] > 0);
    }

    // Cập nhật mật khẩu mới (quên mật khẩu / đổi mật khẩu)
    public function capNhatMatKhau($email, $mat_khau_moi) {
        $db = new connect();
        $email = trim(strtolower($email));
        $hashPassword = password_hash($mat_khau_moi, PASSWORD_DEFAULT);
        $query = "UPDATE khachhang SET mat_khau = :pass WHERE LOWER(email) = :email";
        return $db->execP($query, [':pass' => $hashPassword, ':email' => $email]);
    }

    // Lấy thông tin user theo ID
    public function getKhachHangById($id) {
        $db = new connect();
        $query = "SELECT * FROM khachhang WHERE id_khachhang = :id";
        return $db->getInstanceP($query, [':id' => $id]);
    }

    // Cập nhật thông tin tài khoản
    public function capNhatThongTin($id, $ten, $sdt, $dia_chi) {
        $db = new connect();
        $query = "UPDATE khachhang SET ten_khachhang = :ten, dien_thoai = :sdt, dia_chi = :dia_chi WHERE id_khachhang = :id";
        $res = $db->execP($query, [
            ':ten' => $ten,
            ':sdt' => $sdt,
            ':dia_chi' => $dia_chi,
            ':id' => $id
        ]);
        if ($res) {
            $_SESSION['user_name'] = $ten;
            $_SESSION['user_phone'] = $sdt;
            $_SESSION['user_address'] = $dia_chi;
        }
        return $res;
    }
}
?>
