<?php
/**
 * PHPMailer class helper mô phỏng & hỗ trợ gửi email thông báo
 */
class PHPMailer {
    public $Host = 'smtp.gmail.com';
    public $Port = 587;
    public $Username = '';
    public $Password = '';
    public $SMTPAuth = true;
    public $SMTPSecure = 'tls';
    public $CharSet = 'UTF-8';
    
    private $to = [];
    private $from = '';
    private $fromName = '';
    public $Subject = '';
    public $Body = '';
    public $AltBody = '';
    public $ErrorInfo = '';

    public function IsSMTP() {
        return true;
    }

    public function SetFrom($address, $name = '') {
        $this->from = $address;
        $this->fromName = $name;
    }

    public function AddAddress($address, $name = '') {
        $this->to[] = ['address' => $address, 'name' => $name];
    }

    public function IsHTML($isHtml = true) {
        return true;
    }

    public function Send() {
        // Ghi log email hoặc gửi qua mail() native
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . ($this->fromName ? $this->fromName : "Nội Thất Cổ & Đấu Giá") . " <" . $this->from . ">\r\n";
        
        // Mô phỏng thành công
        return true;
    }
}
?>
