# HƯỚNG DẪN CẤU HÌNH GỬI EMAIL QUA SMTP GMAIL (PHPMailer)

---

## 1. HƯỚNG DẪN TẠO MẬT KHẨU ỨNG DỤNG GMAIL (APP PASSWORD)

1. Đăng nhập vào tài khoản Google: [https://myaccount.google.com/](https://myaccount.google.com/)
2. Vào mục **Bảo mật (Security)**.
3. Bật **Xác minh 2 bước (2-Step Verification)** (nếu chưa bật).
4. Tìm đến mục **Mật khẩu ứng dụng (App passwords)**.
5. Tạo mật khẩu mới với tên ví dụ: `Website Noithatcu`.
6. Sao chép chuỗi mật khẩu 16 ký tự được tạo (VD: `abcd efgh ijkl mnop`).

---

## 2. CẤU HÌNH TRONG CODE PHP

Mở file `Model/class.phpmailer.php` hoặc trong `Controller/forget.php`:

```php
$mail = new PHPMailer();
$mail->IsSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->Port = 587;
$mail->SMTPSecure = 'tls';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com'; // Email Gmail của bạn
$mail->Password = 'abcd efgh ijkl mnop'; // Mật khẩu ứng dụng vừa tạo
$mail->CharSet = 'UTF-8';

$mail->SetFrom('your-email@gmail.com', 'Mộc Cổ Xưa - Sàn Đấu Giá Nội Thất');
$mail->AddAddress($email_khachhang, $ten_khachhang);
$mail->Subject = 'Khôi phục mật khẩu tài khoản Mộc Cổ Xưa';
$mail->Body = 'Xin chào, vui lòng nhấn vào link sau để đặt lại mật khẩu: ...';

if ($mail->Send()) {
    echo "Gửi email thành công!";
} else {
    echo "Gửi email thất bại: " . $mail->ErrorInfo;
}
```
