# HƯỚNG DẪN & ĐẶC TẢ TOÀN DIỆN DỰ ÁN PHP MVC & OOP
# WEBSITE BÁN & ĐẤU GIÁ TRỰC TUYẾN ĐỒ NỘI THẤT GỖ CỔ (MỘC CỔ XƯA)

---

## 🏛️ 1. TỔNG QUAN DỰ ÁN & THÔNG TIN ĐỒ ÁN

- **Tên đề tài**: Website Kinh Doanh & Sàn Đấu Giá Trực Tuyến Đồ Nội Thất Gỗ Cổ & Cổ Vật Xưa (**Mộc Cổ Xưa**)
- **Sinh viên thực hiện**: **Trịnh Trần Đăng Nhật** — **MSSV**: `501250458`
- **Kiến trúc phần mềm**: **MVC (Model - View - Controller)** kết hợp **Lập trình Hướng Đối Tượng (OOP)** bằng **PHP thuần**
- **Hệ quản trị Cơ sở dữ liệu**: **MySQL / MariaDB (`shop_noithat`)** sử dụng **PDO Prepared Statements** chống SQL Injection 100%
- **Công nghệ & Thư viện tích hợp**:
  - **Front-end**: HTML5, CSS3 (`Tour.css` phong cách Luxury Antique Wood), Bootstrap 5, FontAwesome 6, Bootstrap Icons, JavaScript ES6 (Fetch/AJAX Realtime Polling).
  - **Bản đồ & Vận chuyển**: **Leaflet.js & OpenStreetMap** tính khoảng cách km và phí vận chuyển xe tải tự động.
  - **Thanh toán**: Tích hợp tạo mã QR chuyển khoản tự động **VietQR (MB Bank)** & cổng **PayOS Sandbox**, hỗ trợ đặt cọc 30% và thanh toán trả góp công nợ nhiều đợt.
  - **Back-end (`Admin2`)**: Hệ thống quản trị độc lập sử dụng **Chart.js** (biểu đồ thống kê doanh thu), **SweetAlert2** (hộp thoại tương tác) và đồng bộ dữ liệu thời gian thực (Realtime 2-Way Sync).

---

## 📁 2. CẤU TRÚC THƯ MỤC CHI TIẾT (CHUẨN MVC & OOP)

```text
banvadaugiadogocu/
├── index.php                      # Front Controller (Router chính của phân hệ Khách hàng)
├── noithatcu.sql                  # File CSDL MySQL đầy đủ (8 bảng, 14 sản phẩm ảnh thật, phiên đấu giá, bình luận)
├── README.md                      # Tài liệu đặc tả toàn bộ tính năng, kiến trúc MVC/OOP và hướng dẫn chạy
├── SMTP_FIX_GUIDE.md              # Hướng dẫn cấu hình gửi email SMTP quên mật khẩu
│
├── Controller/                    # TẦNG CONTROLLER (Xử lý điều hướng & nghiệp vụ Front-end)
│   ├── home.php                   # Trang chủ: Danh mục đồ gỗ, sản phẩm mua ngay & phiên đấu giá nổi bật
│   ├── sanpham.php                # Danh sách sản phẩm: Bộ lọc đa tiêu chí (loại, giá, chất liệu, sắp xếp) & phân trang
│   ├── sanphamchitiet.php         # Chi tiết sản phẩm: Gallery đa góc máy, Video, Đánh giá sao & Bình luận thực tế
│   ├── daugia.php                 # Sàn đấu giá: Lọc theo trạng thái/danh mục & API thông báo đấu giá toàn cục
│   ├── daugiachitiet.php          # Phòng đấu giá trực tuyến: Đặt giá AJAX, Polling 2.5s, Anti-Sniping & Top 3
│   ├── cart.php                   # Giỏ hàng: Thêm nhanh AJAX, cập nhật số lượng, xóa món, cô lập theo tài khoản
│   ├── hoadon.php                 # Thanh toán: Tạo đơn mua ngay / đơn thắng đấu giá, tính phí ship & VietQR/PayOS
│   ├── login.php                  # Đăng nhập khách hàng & khôi phục giỏ hàng riêng của tài khoản
│   ├── registration.php           # Đăng ký tài khoản thành viên mới (mã hóa mật khẩu BCRYPT)
│   ├── forget.php                 # Quên mật khẩu & gửi mã xác nhận qua Email SMTP (PHPMailer)
│   ├── profile.php                # Hồ sơ cá nhân: Thông tin tài khoản, Lịch sử đấu giá Top 3 & Trả nợ đơn hàng
│   └── contact.php                # Liên hệ Showroom, gửi yêu cầu ký gửi thẩm định & Bản đồ Leaflet
│
├── Model/                         # TẦNG MODEL (Các lớp OOP truy vấn CSDL & xử lý thuật toán nghiệp vụ)
│   ├── connect.php                # Class connect: Đóng gói kết nối PDO MySQL & thực thi Prepared Statements
│   ├── hanghoa.php                # Class hanghoa: CRUD sản phẩm, lọc, tìm kiếm, đồng bộ 14 sản phẩm ảnh thật
│   ├── daugia.php                 # Class daugia: Đấu giá, Anti-Sniping (+2p), Chặn tự bid, Top 3 (24h->12h->6h)
│   ├── binhluan.php               # Class binhluan: Đánh giá 1-5 sao, bình luận, xác thực mua hàng, phản hồi QTV
│   ├── loaisanpham.php            # Class loaisanpham: Quản lý danh mục loại nội thất gỗ cổ
│   ├── giohang.php                # Class giohang: Quản lý giỏ hàng Session cô lập theo từng tài khoản user
│   ├── hoadon.php                 # Class hoadon: Tạo hóa đơn, tính cọc 30%, thu nợ từng đợt & tất toán
│   ├── khachhang.php              # Class khachhang: Đăng ký, đăng nhập, cập nhật hồ sơ & cấp lại mật khẩu
│   ├── phantrang.php              # Class phantrang: Tính toán vị trí bắt đầu (start) và tổng số trang (limit)
│   ├── thongke.php                # Class thongke: Truy vấn dữ liệu thống kê doanh thu
│   ├── thongtin.php               # Class thongtin: Quản lý thông tin tiệm, hotline & các chi nhánh showroom
│   ├── class.phpmailer.php        # Thư viện PHPMailer phục vụ gửi email
│   └── class.smtp.php             # Thư viện giao thức SMTP
│
├── View/                          # TẦNG VIEW (Giao diện hiển thị cho Khách hàng - Không chứa SQL)
│   ├── headder.php                # Header, Topbar Hotline, Menu điều hướng, Ô tìm kiếm, Giỏ hàng, Menu User
│   ├── footer.php                 # Footer thông tin Showroom, chính sách & Toast thông báo thắng đấu giá toàn cục
│   ├── quangcao.php               # Khối cam kết chất lượng gỗ quý và vận chuyển xe tải chuyên dụng
│   ├── home.php                   # Giao diện Trang chủ
│   ├── sanpham.php                # Giao diện Danh mục & Bộ lọc sản phẩm
│   ├── sanphamchitiet.php         # Giao diện Chi tiết sản phẩm, Fullscreen Lightbox, Video & Khu vực Bình luận
│   ├── daugia.php                 # Giao diện Sàn đấu giá trực tuyến
│   ├── daugiachitiet.php          # Giao diện Phòng đấu giá realtime & Banner quyền thanh toán Top 3
│   ├── cart.php                   # Giao diện Giỏ hàng
│   ├── order.php                  # Giao diện Đặt hàng, Bản đồ Leaflet tính phí vận chuyển & VietQR/PayOS
│   ├── order_success.php          # Giao diện Đặt hàng thành công & Mã QR chuyển khoản tự động
│   ├── login.php                  # Giao diện Đăng nhập
│   ├── registration.php           # Giao diện Đăng ký thành viên
│   ├── forgetpassword.php         # Giao diện Nhập email khôi phục mật khẩu
│   ├── resetpw.php                # Giao diện Đặt lại mật khẩu mới
│   ├── profile.php                # Giao diện Trang cá nhân (Hồ sơ, Lịch sử đấu giá, Đơn mua & Trả nợ)
│   └── contact.php                # Giao diện Liên hệ Showroom & Bản đồ vị trí
│
├── Content/                       # TÀI NGUYÊN TĨNH (CSS, JS, Hình ảnh hiện vật)
│   ├── CSS/
│   │   └── Tour.css               # Hệ thống CSS thiết kế phong cách Gỗ Cổ Điển Hoàng Gia
│   ├── js/
│   │   ├── auction.js             # JS xử lý đồng hồ đếm ngược, đặt giá AJAX & Polling phòng đấu giá 2.5s
│   │   └── main.js                # JS xử lý giỏ hàng nhanh & hiệu ứng giao diện
│   └── imagetourdien/             # Bộ ảnh chụp thực tế của 14 tác phẩm đồ gỗ cổ & các góc chụp chi tiết (gallery)
│
└── Admin2/                        # PHÂN HỆ QUẢN TRỊ VIÊN (Back-end Admin Panel - Chuẩn MVC & OOP)
    ├── index.php                  # Router khởi động và kiểm tra phân quyền Admin
    ├── Controller/
    │   ├── dangnhap.php           # Xử lý đăng nhập / đăng xuất Admin độc lập
    │   ├── dashboard.php          # Điều khiển dữ liệu KPI tổng quan & biểu đồ Chart.js
    │   ├── hanghoa.php            # Quản lý danh sách sản phẩm & xóa sản phẩm
    │   ├── edithanghoa.php        # Thêm mới / Chỉnh sửa sản phẩm, upload ảnh chính, album ảnh phụ & video
    │   ├── loaisanpham.php        # Quản lý danh sách danh mục đồ gỗ
    │   ├── addloaisanpham.php     # Thêm danh mục mới
    │   ├── editloaisanpham.php    # Chỉnh sửa danh mục
    │   ├── daugia.php             # Quản lý phiên đấu giá, Điều phối Top 3 & Xem lịch sử người đã đấu giá
    │   ├── daugia_detail.php      # Chi tiết phiên đấu giá, Bảng xếp hạng Top 3 & Nhật ký từng lượt đặt giá
    │   ├── binhluan.php           # Quản lý & Kiểm duyệt bình luận sản phẩm (Phản hồi QTV, Ẩn/Hiện, Spam, Xóa)
    │   ├── hoadon.php             # Quản lý đơn hàng, đổi trạng thái AJAX, ghi nhận thu nợ & tất toán
    │   ├── chitiethoadon.php      # Xem chi tiết từng hóa đơn & lịch sử thanh toán
    │   ├── khachhang.php          # Quản lý tài khoản khách hàng, khóa/mở khóa, phân quyền & xem lịch sử đấu giá
    │   ├── thongke.php            # Báo cáo thống kê doanh thu theo thời gian & danh mục
    │   └── thongtin.php           # Quản lý thêm/sửa/xóa thông tin Showroom & đặt cơ sở chính
    ├── Model/
    │   ├── connect.php            # Lớp kết nối PDO MySQL cho Admin
    │   ├── hanghoa.php            # Lớp OOP quản lý sản phẩm cho Admin
    │   ├── loaisanpham.php        # Lớp OOP quản lý danh mục cho Admin
    │   ├── daugia.php             # Lớp OOP quản lý đấu giá, điều phối Top 3 & thống kê người đã đấu giá
    │   ├── binhluan.php           # Lớp OOP kiểm duyệt, phản hồi & thống kê bình luận sản phẩm cho Admin
    │   ├── hoadon.php             # Lớp OOP quản lý đơn hàng & thu công nợ cho Admin
    │   ├── khachhang.php          # Lớp OOP quản lý người dùng & tra cứu lịch sử đấu giá theo khách hàng
    │   ├── thongke.php            # Lớp OOP truy vấn báo cáo doanh thu cho Admin
    │   └── thongtin.php           # Lớp OOP quản lý thông tin Showroom cho Admin
    ├── View/
    │   ├── headder.php            # Sidebar menu điều hướng & Topbar Admin
    │   ├── footer.php             # Footer Admin Panel
    │   ├── dangnhap.php           # Giao diện đăng nhập Admin
    │   ├── dashboard.php          # Giao diện Bảng điều khiển KPI & Biểu đồ Chart.js
    │   ├── hanghoa.php            # Giao diện danh sách sản phẩm
    │   ├── edithanghoa.php        # Giao diện thêm/sửa sản phẩm đa ảnh & video
    │   ├── loaisanpham.php        # Giao diện danh sách danh mục
    │   ├── addloaisanpham.php     # Giao diện thêm danh mục
    │   ├── editloaisanpham.php    # Giao diện sửa danh mục
    │   ├── daugia.php             # Giao diện 3 Tab: Quản lý Phiên, Người Đã Đấu Giá & Nhật Ký Lượt Bid Toàn Sàn
    │   ├── daugia_detail.php      # Giao diện chi tiết phiên đấu giá & Bảng điều phối quyền mua Top 3
    │   ├── binhluan.php           # Giao diện Quản lý, Phản hồi & Kiểm duyệt Bình luận sản phẩm (2 Tab)
    │   ├── hoadon.php             # Giao diện quản lý đơn hàng & thu công nợ
    │   ├── chitiethoadon.php      # Giao diện chi tiết hóa đơn
    │   ├── khachhang.php          # Giao diện quản lý khách hàng & Modal xem lịch sử đấu giá từng người
    │   ├── thongke.php            # Giao diện báo cáo thống kê doanh thu
    │   └── thongtin.php           # Giao diện quản lý thông tin Showroom & chi nhánh
    └── Content/
        ├── CSS/
        │   └── admin_style.css    # CSS giao diện Admin Dashboard chuyên nghiệp
        └── js/
            └── admin.js           # JS tương tác Admin & hộp thoại xác nhận SweetAlert2
```

---

## 🔑 3. TÀI KHOẢN MẪU DÙNG THỬ

| Vai trò | Email đăng nhập | Mật khẩu | Quyền hạn & Chức năng |
|---|---|---|---|
| **Quản Trị Viên (Admin)** | `dangnhattrinhtran@gmail.com` | `admin123` *(hoặc `Nhat2007@#`)* | **Trịnh Trần Đăng Nhật** (`vai_tro = 1`) — Toàn quyền quản trị tại `/Admin2/` và có thanh công cụ kiểm duyệt/phản hồi bình luận trực tiếp ngoài trang sản phẩm |
| **Khách Hàng Mẫu 1** | `nguyenvanan@gmail.com` | `123456` | Khách hàng (`vai_tro = 0`) — Mua sắm, đấu giá, bình luận đánh giá sao, thanh toán đơn thắng đấu giá |
| **Khách Hàng Mẫu 2** | `tranthibinh@gmail.com` | `123456` | Khách hàng (`vai_tro = 0`) — Tham gia đấu giá cạnh tranh Top 2 / Top 3, bình luận, đặt hàng |
| **Khách Hàng Mẫu 3** | `hoanglong@gmail.com` | `123456` | Khách hàng (`vai_tro = 0`) — Tham gia đấu giá cạnh tranh Top 2 / Top 3, bình luận, đặt hàng |

---

## 🚀 4. HƯỚNG DẪN CÀI ĐẶT & CHẠY DỰ ÁN

### Bước 1: Chuẩn bị môi trường
- Sử dụng **Laragon** (khuyên dùng) hoặc **XAMPP / WAMP / MAMP**.
- Phiên bản **PHP >= 7.4** hoặc **PHP 8.x** (bật `pdo_mysql`, `mbstring`, `session`).
- Hệ quản trị CSDL **MySQL >= 5.7 / 8.x** hoặc **MariaDB**.

### Bước 2: Khởi tạo Cơ sở dữ liệu (`shop_noithat`)
- File **`noithatcu.sql`** đã nằm sẵn ngay bên trong thư mục dự án (đã có lệnh `CREATE DATABASE IF NOT EXISTS shop_noithat; USE shop_noithat;`).
- Mở `http://localhost/phpmyadmin` $\rightarrow$ bấm tab **Import (Nhập)** $\rightarrow$ chọn file `noithatcu.sql` trong thư mục dự án $\rightarrow$ bấm **Go (Thực hiện)**.
- **Cơ chế Tự Động Khởi Tạo & Đồng Bộ Thông Minh (Auto-Migration & Auto-Sync)**:
  - Các lớp `Model/hanghoa.php`, `Model/daugia.php`, `Model/binhluan.php` được tích hợp sẵn hàm tự động kiểm tra cấu trúc bảng khi chạy. Nếu bảng hoặc cột mới chưa có, hệ thống tự động nâng cấp bảng, tự động xóa các sản phẩm mẫu lỗi ảnh cũ và nạp sẵn **14 tác phẩm đồ gỗ cổ ảnh thật**, **các phiên đấu giá** và **các bình luận đánh giá mẫu** mà không bao giờ báo lỗi thiếu bảng.

### Bước 3: Cấu hình kết nối Database (Mặc định Laragon/XAMPP)
- File `Model/connect.php` và `Admin2/Model/connect.php` được cấu hình mặc định:
  ```php
  $dsn = 'mysql:host=localhost;dbname=shop_noithat;charset=utf8mb4';
  $user = 'root';
  $pass = '';
  ```

### Bước 4: Truy cập hệ thống
- **Trang chủ Khách hàng**: `http://localhost/banvadaugiadogocu/` *(hoặc đường dẫn thư mục tương ứng trong `www`)*
- **Sàn Đấu Giá Trực Tuyến**: `index.php?action=daugia`
- **Trang Quản trị Admin**: `Admin2/index.php`
- **Quản lý Bình luận Sản phẩm (Admin)**: `Admin2/index.php?action=binhluan`
- **Xem Lịch sử Người Đấu Giá (Admin)**: `Admin2/index.php?action=daugia&tab=bidders`

---

## 🌟 5. ĐẶC TẢ CHI TIẾT TOÀN BỘ TÍNH NĂNG CỦA WEBSITE (FULL FEATURE SPECIFICATION)

Website bao gồm đầy đủ tất cả các tính năng của một hệ thống **Thương mại điện tử đồ gỗ cao cấp** kết hợp **Sàn đấu giá trực tuyến thời gian thực**, được chia thành **2 phân hệ lớn (20 nhóm chức năng chi tiết)** dưới đây:

---

### 🛋️ 5.1. PHÂN HỆ KHÁCH HÀNG (FRONT-END) — 10 NHÓM TÍNH NĂNG CHI TIẾT

#### 1. Trang Chủ & Trải Nghiệm Thương Hiệu (`Controller/home.php`, `View/home.php`, `View/quangcao.php`)
- **Hero Banner Hoàng Gia**: Thiết kế tone màu gỗ gụ trầm ấm kết hợp ánh kim cổ điển (*Warm Mahogany & Antique Gold*).
- **Khối Cam Kết Chất Lượng Mộc Cổ**: Khẳng định gỗ quý tự nhiên 100% (Gụ, Trắc, Hương, Cẩm Lai), mộng thắt thủ công truyền thống, bảo hiểm vận chuyển xe tải bọc xốp 3 lớp.
- **Danh Mục Nội Thất Nổi Bật**: Truy cập nhanh 6 nhóm nội thất cổ: *Bàn Ghế Phòng Khách Cổ*, *Tủ & Kệ Gỗ Cổ Điển*, *Bàn Ăn & Bếp Gỗ Quý*, *Giường Ngủ & Sập Gụ Xưa*, *Đồng Hồ Cổ & Đèn Trang Trí*, *Tượng & Tranh Gỗ Phong Thủy*.
- **Bộ Sưu Tập Tác Phẩm Mua Ngay**: Hiển thị các tác phẩm đồ gỗ cổ kèm ảnh chụp thực tế, chất liệu gỗ, giá niêm yết và nút thêm nhanh vào giỏ hàng.

#### 2. Danh Sách Sản Phẩm, Bộ Lọc Đa Tiêu Chí & Phân Trang (`Controller/sanpham.php`, `View/sanpham.php`, `Model/hanghoa.php`, `Model/phantrang.php`)
- **Bộ sưu tập 14 tác phẩm đồ gỗ cổ ảnh thật 100%**: Đã đồng bộ đầy đủ 14 tác phẩm nội thất cổ từ làng nghề Hải Minh - Nam Định & Cố Đô Huế (Trường kỷ đại tích cổ đồ, Trường kỷ gỗ gụ vân 2m37, Trường kỷ ngũ sơn khảm ốc, Tủ bày đồ dáng cá, Tủ chè cổ tích sen vịt, Giường ba thành gỗ trắc, Bàn trang điểm gỗ gụ, Đồng hồ cây DH02 máy Đức, Đồng hồ cây phong thủy, Bàn ăn nguyên khối gõ đỏ 8 ghế, Bàn ăn Louis Pháp, Tranh khảm ốc Thuận Buồm Xuôi Gió, Tranh Tứ Quý khảm ốc, Tượng Phật Di Lặc gỗ cẩm lai) và loại bỏ hoàn toàn các sản phẩm mẫu không có ảnh thật.
- **Bộ lọc đa tiêu chí kết hợp**:
  - Lọc theo **Danh mục nội thất (`id_loai`)**.
  - Lọc theo **Chất liệu gỗ (`chat_lieu`)**.
  - Lọc theo **Khoảng giá (`price_range`)**: Dưới 15 triệu, Từ 15 – 30 triệu, Trên 30 triệu.
  - Sắp xếp linh hoạt (**`sort`**): Mới nhất, Giá thấp đến cao (`price_asc`), Giá cao xuống thấp (`price_desc`), Xem nhiều nhất (`view_desc`).
- **Tìm kiếm từ khóa thông minh**: Tìm đồng thời trong tên sản phẩm, mô tả, chất liệu gỗ và xuất xứ.
- **Phân trang chuẩn MVC (`Class phantrang`)**: Tự động chia trang mượt mà và giữ nguyên các tham số lọc trên URL.

#### 3. Chi Tiết Sản Phẩm Đa Góc Máy, Lightbox & Video (`Controller/sanphamchitiet.php`, `View/sanphamchitiet.php`)
- **Phòng Trưng Bày Ảnh Đa Góc Máy (`hinh_anh_phu` JSON Gallery)**:
  - Mỗi sản phẩm có bộ sưu tập nhiều góc chụp chi tiết (`prod_*` và `gallery_*`).
  - Bấm vào ảnh thu nhỏ (Thumbnails Grid) để đổi ảnh chính tức thì kèm hiệu ứng mượt mà.
  - **Fullscreen Lightbox Modal**: Phóng to ảnh kích thước đầy đủ, hỗ trợ chuyển ảnh bằng nút bấm hoặc phím mũi tên `←` / `→` và đóng bằng phím `ESC`.
- **Bảng Thông Số Kỹ Thuật Chi Tiết**: Hiển thị mã sản phẩm, số lượt xem (tự động `+1` mỗi lần xem qua `tangLuotXem()`), trạng thái tồn kho, giá ưu đãi, kích thước từng món (Đoản ghế, Bàn, Đôn...), chất liệu gỗ, tình trạng bảo tồn và xuất xứ.
- **Popup Xem Video Thẩm Định Mộc**: Phát video YouTube giới thiệu chi tiết đường nét đục chạm tại xưởng.
- **Kết Nối Tư Vấn Trực Tiếp**: Nút **Gọi Ngay** và **Chat Zalo** lấy số Hotline động trực tiếp từ CSDL Showroom (`thongtin_tiem`).
- **Hệ Thống 4 Tab Nội Dung Chuyên Sâu**:
  1. *Tab Mô Tả*: Phân tích nghệ thuật đục chạm, ý nghĩa điển tích cổ và hình ảnh thực tế tại xưởng.
  2. *Tab Thông Số & Mộc Cổ*: Bảng giám định kết cấu mộng thủ công và kỹ thuật hoàn thiện vecni.
  3. *Tab Ý Nghĩa Phong Thủy*: Hướng dẫn cách kê đồ gỗ đón vượng khí.
  4. *Tab Bảo Hành & Vận Chuyển*: Quy trình bọc 3 lớp và chế độ bảo hành cốt gỗ trọn đời.
- **Gợi Ý Tác Phẩm Cùng Bộ Sưu Tập**: Tự động lấy 4 sản phẩm cùng danh mục (`getHangHoaCungLoai()`).

#### 4. Hệ Thống Bình Luận & Đánh Giá Sao Sản Phẩm Chuẩn Website Thực Tế (`Model/binhluan.php`, `Controller/sanphamchitiet.php`, `View/sanphamchitiet.php`)
- **Bảng Tổng Hợp Điểm Đánh Giá (`Rating Summary Box`)**:
  - Tính điểm trung bình cộng chính xác trên thang 5 sao (ví dụ `4.8 / 5 ⭐`) và tổng số lượt đánh giá hợp lệ.
  - Hiển thị 5 thanh tiến trình (Progress Bars) thống kê tỷ lệ phần trăm và số lượng của từng mức: `5 Sao`, `4 Sao`, `3 Sao`, `2 Sao`, `1 Sao`.
- **Bộ Lọc Bình Luận Theo Số Sao**: Khách hàng bấm lọc xem riêng các bình luận `Tất cả`, `5 Sao`, `4 Sao`, `3 Sao`, `2 Sao`, `1 Sao`.
- **Form Gửi Đánh Giá & Bình Luận Tương Tác**:
  - Bộ chọn sao tương tác từ 1 đến 5 sao kèm nhãn trạng thái tự động (*1 Sao - Không hài lòng* $\rightarrow$ *5 Sao - Tuyệt vời / Đáng sưu tầm*).
  - Các nút **Gợi ý nhận xét nhanh** 1 chạm (*"+ Chất gỗ chuẩn đẹp, vân tự nhiên"*, *"+ Đục chạm kênh bong rất sắc nét"*, *"+ Mộng thắt chắc chắn, vecni mịn"*, *"+ Đóng gói 3 lớp cẩn thận, giao đúng hẹn"*).
  - **Tự động xác thực "Đã mua hàng tại Mộc Cổ Xưa" (`kiemTraDaMuaSanPham()`)**: Hệ thống kiểm tra trong bảng `hoadon` & `chitiet_hoadon`; nếu tài khoản đã từng đặt mua sản phẩm đó thì bình luận tự động được gắn huy hiệu xanh **Đã mua hàng tại Mộc Cổ Xưa** (Verified Purchase).
- **Tính Năng Trên Từng Bình Luận**:
  - Nút **"Hữu ích (👍)"** cộng lượt đồng tình (`tangLuotHuuIch()`).
  - Khách hàng có thể bấm **Sửa** (cập nhật lại số sao, nội dung nhận xét) hoặc **Xóa** bình luận của chính mình.
  - Hiển thị khung **"Phản Hồi Từ Ban Quản Trị Mộc Cổ Xưa"** đóng khung viền vàng ngay dưới bình luận của khách hàng.
  - **Quyền Admin trực tiếp ngoài trang Sản phẩm**: Khi Quản trị viên đang đăng nhập, ngay tại mỗi bình luận trên trang chi tiết sản phẩm sẽ xuất hiện các nút **Phản hồi QTV**, **Ẩn / Hiện** và **Xóa** để xử lý tức thì hoặc chuyển thẳng vào trang Quản trị Bình luận.

#### 5. Sàn Đấu Giá Trực Tuyến (`Controller/daugia.php`, `View/daugia.php`, `Model/daugia.php`)
- **Phân loại rõ 3 trạng thái phiên đấu giá**:
  - **Đang diễn ra (`trang_thai = 1`)**: Hiển thị đồng hồ đếm ngược thời gian thực tới từng giây.
  - **Sắp diễn ra (`trang_thai = 0`)**: Hiển thị thời điểm mở phiên và giá khởi điểm.
  - **Đã kết thúc (`trang_thai = 2`)**: Hiển thị người thắng cuộc và mức giá chốt phiên.
- **Lọc phiên đấu giá theo danh mục đồ gỗ** và phân trang danh sách phiên.

#### 6. Phòng Đấu Giá Thời Gian Thực & Thuật Toán Đấu Giá Nâng Cao (`Controller/daugiachitiet.php`, `View/daugiachitiet.php`, `Content/js/auction.js`, `Model/daugia.php`)
- **Đặt giá AJAX không tải lại trang (`act=datgia`)**:
  - Tự động tính mức giá đặt hợp lệ tối thiểu (`Giá hiện tại + Bước giá`).
  - Các nút đặt giá nhanh (`+1 Bước giá`, `+2 Bước giá`) hoặc nhập số tiền tùy chọn.
- **Đồng bộ phòng đấu giá tự động mỗi 2.5 giây (`act=api_live_state`)**:
  - Tự động cập nhật giá cao nhất hiện tại, tổng số lượt trả giá, thời gian kết thúc, bảng lịch sử các lượt đặt giá và trạng thái quyền mua mà không cần ấn F5.
- **Chặn tự nâng giá liên tiếp (`Self-Bid Prevention`)**:
  - Nếu khách hàng đang là người dẫn đầu cao nhất (Top 1) của phiên, hệ thống tự động chặn không cho đặt đè thêm giá mới để tránh tự đẩy giá ảo, chỉ cho phép đặt tiếp khi có người khác vượt qua.
- **Chống cướp giờ phút chót (`Anti-Sniping +2 Phút`)**:
  - Nếu có người đặt giá hợp lệ khi đồng hồ đếm ngược còn `<= 60 giây`, hệ thống tự động cộng thêm **+2 phút (120 giây)** vào `thoi_gian_ket_thuc` để mọi người tham gia có cơ hội trả giá công bằng.
- **Cơ Chế Xếp Hạng Top 3 & Chuyển Quyền Thanh Toán Tự Động (`24h -> 12h -> 6h`)**:
  - Khi phiên đấu giá kết thúc, phương thức `xacDinhTop3NguoiDau()` tự động lọc ra **3 khách hàng khác nhau** có mức trả giá cao nhất (**Hạng 1**, **Hạng 2**, **Hạng 3**):
    1. **Hạng 1 (Người thắng cuộc - `winner`)**: Được cấp quyền mua đầu tiên trong vòng **24 giờ** với mức **Giá thắng cuộc (cao nhất)**.
    2. **Hạng 2 (Á quân - `runner_up`)**: Nếu hết 24 giờ mà Hạng 1 không thanh toán (hoặc Admin chuyển quyền), hệ thống tự động chuyển quyền mua cho Hạng 2 trong vòng **12 giờ** với mức giá ưu đãi đặc biệt bằng **Giá khởi điểm ban đầu (`gia_khoi_diem`)**.
    3. **Hạng 3 (`third_place`)**: Nếu hết 12 giờ mà Hạng 2 không thanh toán, hệ thống tự động chuyển quyền mua cho Hạng 3 trong vòng **6 giờ** với mức giá ưu đãi bằng **Giá khởi điểm ban đầu (`gia_khoi_diem`)**.
    4. **Hết hạn (`expired`)**: Nếu sau 6 giờ Hạng 3 vẫn không thanh toán, phiên đấu giá được đánh dấu hết hạn thanh toán.
  - Trên phòng đấu giá hiển thị **Bảng Xếp Hạng Top 3**, đồng hồ đếm ngược hạn thanh toán của người đang giữ quyền mua và nút **"Thanh Toán Đơn Thắng Đấu Giá Ngay"**.

#### 7. Thông Báo Đấu Giá Toàn Cục (`Global Auction Notification Toast` — `Controller/daugia.php?act=api_notifications`, `View/footer.php`)
- Dù khách hàng đang lướt ở bất kỳ trang nào trên website, hệ thống vẫn tự động kiểm tra ngầm các phiên đấu giá mà khách hàng đang có quyền thanh toán (Hạng 1 / Hạng 2 / Hạng 3) để hiển thị **Toast thông báo nổi** góc màn hình kèm thời hạn còn lại và nút đi thẳng tới trang thanh toán.

#### 8. Giỏ Hàng Cô Lập Theo Tài Khoản (`Controller/cart.php`, `View/cart.php`, `Model/giohang.php`)
- **Cô lập giỏ hàng theo từng tài khoản (`Account-Isolated Cart`)**:
  - Giỏ hàng của mỗi tài khoản được lưu độc lập vào `$_SESSION['cart_user_' . $id_khachhang]`.
  - **Tự động xóa trắng khi Đăng xuất**: Khi khách hàng bấm Đăng xuất, giỏ hàng hiển thị ngoài trang lập tức về `0` món để người dùng sau không nhìn thấy sản phẩm của người trước.
  - **Tự động khôi phục khi Đăng nhập lại**: Khi tài khoản đó đăng nhập lại, toàn bộ sản phẩm trong giỏ hàng riêng được khôi phục nguyên vẹn.
- **Đầy đủ thao tác giỏ hàng**: Thêm sản phẩm bằng AJAX (`act=add_ajax`), kiểm tra số lượng tồn kho, tăng/giảm số lượng, xóa từng sản phẩm hoặc làm trống giỏ hàng.

#### 9. Thanh Toán Đơn Hàng, Bản Đồ Tính Phí Vận Chuyển Xe Tải & VietQR / PayOS (`Controller/hoadon.php`, `View/order.php`, `View/order_success.php`, `Model/hoadon.php`)
- **Hỗ trợ 2 luồng thanh toán**:
  1. **Thanh toán Giỏ hàng mua trực tiếp (`loai_don = 0`)**: Tự động trừ số lượng tồn kho sản phẩm sau khi đặt.
  2. **Thanh toán Đơn thắng đấu giá (`loai_don = 1`, `auction_id`)**: Kiểm tra đúng tài khoản đang giữ quyền mua (`id_nguoi_duoc_mua`) và còn trong thời hạn thanh toán, lấy đúng mức giá được duyệt (giá thắng cho Hạng 1 hoặc giá khởi điểm cho Hạng 2 / Hạng 3), sau khi đặt đơn tự động cập nhật `phien_daugia.trang_thai_tt = 'paid'` và lưu `id_hoadon_thang`.
- **Bản Đồ Tương Tác Leaflet Tính Phí Vận Chuyển Xe Tải Tự Động**:
  - Khách hàng có thể chọn Tỉnh/Thành phố hoặc **nhấp trực tiếp lên bản đồ OpenStreetMap** để ghim tọa độ nhận hàng.
  - Hệ thống tự động tính khoảng cách đường bộ (km) từ Showroom Mộc Cổ Xưa (TP.HCM) tới điểm nhận:
    - Bán kính nội thành `<= 15 km`: **Miễn phí vận chuyển (0 đ)**.
    - Khoảng cách `> 15 km`: Tự động tính phụ phí xe tải bọc xốp chuyên dụng theo số km và cộng vào tổng thanh toán.
- **Chế Độ Đặt Cọc Linh Hoạt (30% hoặc 100%)**:
  - Khách hàng có thể chọn **Thanh toán toàn bộ 100%** hoặc **Đặt cọc trước 30%** (70% còn lại thanh toán khi kiểm tra mộc tại nhà).
- **Tích Hợp Mã QR Chuyển Khoản Ngân Hàng (`VietQR` & `PayOS Sandbox`)**:
  - Tự động sinh mã QR chuyển khoản ngân hàng MB Bank với số tiền cần thanh toán và nội dung chuyển khoản gắn mã đơn hàng `#HD-xxxxx`.

#### 10. Trang Cá Nhân, Trả Nợ Nhiều Đợt, Khôi Phục Mật Khẩu & Liên Hệ Showroom (`Controller/profile.php`, `Controller/login.php`, `Controller/registration.php`, `Controller/forget.php`, `Controller/contact.php`)
- **Hồ sơ cá nhân (`profile.php`)**: Cập nhật họ tên, số điện thoại, địa chỉ nhận hàng mặc định và đổi mật khẩu.
- **Tab Lịch sử đấu giá của tôi (`tab=auctions`)**: Theo dõi toàn bộ các phiên đã tham gia, giá cao nhất của bản thân, trạng thái xếp hạng (Đang dẫn đầu, Bị vượt giá, Thắng Hạng 1, Được nhường quyền Hạng 2 / Hạng 3) và nút thanh toán ngay.
- **Tab Đơn hàng đã mua & Thanh toán công nợ nhiều đợt (`tab=orders`)**:
  - Hiển thị Tổng tiền, Tiền cọc, Đã thanh toán và Số tiền còn nợ (`con_lai`).
  - Khách hàng có thể bấm **"Thanh toán nợ / Trả tiếp"** để trả từng đợt tùy ý qua **Chuyển khoản VietQR** (trừ nợ tự động ngay lập tức qua AJAX) hoặc **Báo thu tiền mặt COD**.
  - **Đồng bộ 2 chiều thời gian thực (Realtime 2-Way Sync)**: Khi Admin duyệt đơn hoặc ghi nhận thu tiền bên trang Quản trị, trạng thái và số nợ trên màn hình Khách hàng tự động nhảy theo sau 2.5 giây mà không cần tải lại trang.
- **Xác thực & Bảo mật tài khoản**:
  - Đăng ký & Đăng nhập mã hóa mật khẩu chuẩn `password_hash(..., PASSWORD_DEFAULT)`.
  - Quên mật khẩu gửi mã OTP khôi phục qua Email SMTP (`PHPMailer`).
  - Nút **"Quản trị viên"** trên Header chỉ hiển thị duy nhất khi tài khoản có `vai_tro = 1` đăng nhập.
- **Trang Liên hệ & Ký gửi thẩm định (`contact.php`)**: Hiển thị danh sách các cơ sở Showroom, Hotline, Giờ mở cửa và **Bản đồ Leaflet tương tác** định vị trụ sở chính.

---

### 👑 5.2. PHÂN HỆ QUẢN TRỊ VIÊN (`Admin2` BACK-END) — 10 NHÓM TÍNH NĂNG CHI TIẾT

#### 1. Cổng Đăng Nhập & Bảo Mật Phiên Admin Độc Lập (`Admin2/index.php`, `Admin2/Controller/dangnhap.php`)
- Kiểm tra nghiêm ngặt quyền Quản trị viên (`vai_tro = 1`).
- Sử dụng biến session riêng (`$_SESSION['admin_id']`, `$_SESSION['admin_name']`) hoàn toàn độc lập với session khách hàng bên ngoài, giúp Admin có thể vừa mở tab Quản trị vừa mở tab Khách hàng để kiểm thử song song mà không bị xung đột đăng xuất.

#### 2. Bảng Điều Khiển Tổng Quan & Biểu Đồ Doanh Thu (`Admin2/Controller/dashboard.php`, `Admin2/View/dashboard.php`)
- **Thẻ KPI Thời Gian Thực**: Tổng doanh thu thực thu, Tổng số đơn hàng, Tổng số tác phẩm nội thất, Tổng số khách hàng thành viên.
- **Biểu Đồ Trực Quan (`Chart.js`)**: Biểu đồ thống kê doanh thu và tỷ lệ trạng thái đơn hàng.
- **Bảng Theo Dõi Nhanh**: Danh sách đơn hàng mới nhất cần duyệt và các phiên đấu giá đang diễn ra.

#### 3. Quản Lý Sản Phẩm Nội Thất Đa Ảnh & Video (`Admin2/Controller/hanghoa.php`, `Admin2/Controller/edithanghoa.php`, `Admin2/Model/hanghoa.php`)
- Xem danh sách toàn bộ sản phẩm kèm ảnh đại diện, danh mục, giá bán, giá khởi điểm đấu giá, tồn kho, hình thức kinh doanh (*Chỉ bán trực tiếp*, *Chỉ đấu giá*, hoặc *Kết hợp cả hai*).
- **Thêm mới & Chỉnh sửa sản phẩm chuyên sâu**:
  - Upload ảnh chính + **Upload đồng thời nhiều ảnh phụ vào Album (`hinh_anh_phu`)** + cấu hình **Link Video YouTube (`video_url`)** và ảnh bìa video (`video_cover`).
  - Các trường thông số đồ cổ hỗ trợ văn bản dài (`TEXT`), có cơ chế bắt lỗi `try...catch` an toàn giữ nguyên dữ liệu nhập nếu có lỗi.
- **Xóa sản phẩm** kèm hộp thoại xác nhận an toàn.

#### 4. Quản Lý Danh Mục Đồ Gỗ (`Admin2/Controller/loaisanpham.php`, `addloaisanpham.php`, `editloaisanpham.php`)
- Thêm mới, chỉnh sửa tên/mô tả/hình ảnh và xóa danh mục loại sản phẩm nội thất.

#### 5. Quản Lý Sàn Đấu Giá & Điều Phối Quyền Mua Top 3 (`Admin2/Controller/daugia.php`, `Admin2/Controller/daugia_detail.php`, `Admin2/Model/daugia.php`)
- **Tạo phiên đấu giá mới**: Chọn sản phẩm, thiết lập giá khởi điểm, bước giá, giá mua ngay, thời gian bắt đầu và kết thúc.
- **Chi tiết phiên đấu giá & Bảng Xếp Hạng Top 3 (`daugia_detail.php`)**:
  - Tự động hiển thị **Top 3 khách hàng trả giá cao nhất** (Hạng 1, Hạng 2, Hạng 3), người đang giữ quyền mua hiện tại, mức giá được mua, thời hạn thanh toán còn lại và trạng thái thanh toán (`unpaid`, `paid`, `passed_to_runner_up`, `passed_to_third_place`, `expired`).
  - **Bộ nút quyền hạn điều phối Top 3 dành cho Admin**:
    1. **Kết thúc sớm phiên đấu giá (`ket_thuc_som`)**: Chốt phiên ngay lập tức và trao quyền mua 24h cho người đang dẫn đầu Top 1.
    2. **Chuyển quyền mua sang Hạng 2 (`chuyen_hang_2`)**: Cấp quyền mua 12 giờ cho người Hạng 2 với mức giá ưu đãi bằng **Giá khởi điểm**.
    3. **Chuyển quyền mua sang Hạng 3 (`chuyen_hang_3`)**: Cấp quyền mua 6 giờ cho người Hạng 3 với mức giá ưu đãi bằng **Giá khởi điểm**.
    4. **Khôi phục quyền cho Người thắng Hạng 1 (`khoi_phuc_hang_1`)**: Cấp lại quyền mua 24h theo giá thắng cho Hạng 1.
    5. **Gia hạn thêm thời gian thanh toán (`gia_han_tt`)**: Cộng thêm `+6 giờ`, `+12 giờ` hoặc `+24 giờ` cho người đang giữ quyền mua.

#### 6. Xem Lịch Sử Người Đã Đấu Giá Toàn Sàn & Theo Từng Khách Hàng (`Admin2/View/daugia.php`, `Admin2/View/khachhang.php`)
- **Quản lý Đấu giá chia làm 3 Tab chuyên biệt**:
  1. **Tab 1 (`tab=sessions`)**: Danh sách tất cả các phiên đấu giá & điều phối nhanh Top 3.
  2. **Tab 2 (`tab=bidders` — Danh Sách Người Đã Đấu Giá)**: Bảng thống kê tất cả khách hàng đã từng tham gia đặt giá trên hệ thống, bao gồm: *Thông tin thành viên (Họ tên, Email, SĐT)*, *Tổng số lượt đặt giá*, *Tổng số phiên đã tham gia*, *Mức giá cao nhất từng đặt*, *Số phiên thắng / đang giữ quyền mua*, *Thời điểm đặt giá gần nhất*, và nút **Xem tất cả lượt bid của người này**.
  3. **Tab 3 (`tab=all_bids` — Nhật Ký Tất Cả Lượt Đấu Giá Toàn Sàn)**: Hiển thị chi tiết từng lượt đặt giá của mọi khách hàng trên toàn sàn theo thứ tự thời gian mới nhất, hỗ trợ lọc riêng theo từng khách hàng (`bidder_id`).
- **Tra cứu Lịch sử Đấu giá trong Quản lý Khách hàng (`Admin2/index.php?action=khachhang`)**:
  - Trên bảng danh sách khách hàng, Admin bấm nút **"Xem lịch sử đấu giá"** (biểu tượng búa đấu giá) để mở ngay **Modal AJAX** (hoặc bảng chi tiết) liệt kê mọi lượt đặt giá, tên sản phẩm, mức giá đặt và trạng thái dẫn đầu/bị vượt của khách hàng đó.

#### 7. Quản Lý & Kiểm Duyệt Bình Luận Sản Phẩm Như Website Thực Tế (`Admin2/Controller/binhluan.php`, `Admin2/Model/binhluan.php`, `Admin2/View/binhluan.php`)
- **4 Thẻ KPI Thống Kê Bình Luận**:
  - Tổng số bình luận toàn sàn & Điểm đánh giá sao trung bình (`4.8/5 ⭐`).
  - Số bình luận đang hiển thị công khai.
  - Số bình luận chưa có phản hồi của Quản trị viên (cần trả lời).
  - Số bình luận đang tạm ẩn hoặc bị đánh dấu Vi phạm / Spam.
- **Bộ lọc & Tìm kiếm đa tiêu chí**: Lọc theo Sản phẩm, lọc theo Số sao (`5 Sao` $\rightarrow$ `1 Sao`), lọc theo Trạng thái kiểm duyệt (*Đang hiển thị*, *Đang tạm ẩn*, *Vi phạm/Spam*, *Chưa phản hồi QTV*, *Đã phản hồi QTV*) và tìm theo từ khóa.
- **Đầy đủ quyền hạn Admin đối với từng bình luận**:
  1. **Trả lời / Sửa / Xóa phản hồi chính thức của QTV (`act=phan_hoi`, `act=xoa_phan_hoi`)**: Khung trả lời ngay dưới bình luận, tích hợp sẵn 3 nút **Mẫu câu trả lời nhanh** (*Mẫu Cảm ơn 5 sao*, *Mẫu Ghi nhận góp ý*, *Mẫu Tư vấn mua hàng*).
  2. **Duyệt hiển thị (`trang_thai = 1`) hoặc Tạm ẩn (`trang_thai = 0`)**: Ẩn ngay các bình luận không phù hợp khỏi trang công khai của khách hàng.
  3. **Đánh dấu Vi phạm / Spam (`trang_thai = 2`)** và nút **Dọn sạch toàn bộ bình luận Vi phạm** 1 chạm (`act=xoa_vi_pham`).
  4. **Bật / Tắt nhãn xác thực "Đã mua hàng" (`act=toggle_verified`)**.
  5. **Chỉnh sửa nội dung & số sao bình luận (`act=sua_binhluan`)** thông qua Modal biên tập.
  6. **Xóa vĩnh viễn bình luận (`act=xoa`)**.
- **Tab 2 (`tab=by_product` — Thống Kê Đánh Giá Theo Sản Phẩm)**: Bảng tổng hợp cho từng sản phẩm số lượng bình luận, điểm sao trung bình, số bình luận đang hiển thị/ẩn, số bình luận chưa trả lời và nút mở nhanh trang sản phẩm.

#### 8. Quản Lý Đơn Hàng, Vận Chuyển & Thu Công Nợ Thời Gian Thực (`Admin2/Controller/hoadon.php`, `Admin2/Controller/chitiethoadon.php`)
- Xem danh sách toàn bộ đơn hàng (phân biệt rõ nhãn **Đơn mua trực tiếp** và **Đơn thắng đấu giá**), tổng tiền, tiền cọc, số tiền đã thanh toán và số tiền còn nợ.
- **Đổi trạng thái đơn hàng tức thì qua AJAX**: *Chờ xác nhận* $\rightarrow$ *Đã xác nhận* $\rightarrow$ *Đang giao hàng* $\rightarrow$ *Hoàn thành* $\rightarrow$ *Đã hủy*.
- **Ghi nhận thu tiền công nợ từng đợt & Tất toán 1 chạm**: Cập nhật số tiền thu thêm hoặc bấm **Tất toán** khi khách đã thanh toán đủ 100%; dữ liệu tự động đồng bộ mỗi 2.5 giây với màn hình của khách hàng.

#### 9. Quản Lý Khách Hàng & Phân Quyền Vai Trò (`Admin2/Controller/khachhang.php`, `Admin2/Model/khachhang.php`)
- Xem danh sách thành viên kèm thống kê tổng số đơn hàng đã đặt và tổng số lượt tham gia đấu giá.
- **Khóa / Mở khóa tài khoản (`trang_thai`)**: Chặn đăng nhập đối với tài khoản vi phạm.
- **Phân quyền vai trò (`act=toggle_role`)**: Nâng cấp tài khoản thành Quản trị viên (`vai_tro = 1`) hoặc chuyển về Khách hàng (`vai_tro = 0`).

#### 10. Báo Cáo Thống Kê Doanh Thu & Quản Lý Thông Tin Showroom (`Admin2/Controller/thongke.php`, `Admin2/Controller/thongtin.php`)
- **Báo cáo thống kê (`thongke.php`)**: Thống kê doanh thu theo ngày/tháng/năm, theo danh mục đồ gỗ và top sản phẩm bán chạy.
- **Quản lý Showroom (`thongtin.php`)**: Thêm, sửa, xóa thông tin các chi nhánh Showroom (Tên tiệm, Hotline, Email, Địa chỉ, Giờ mở cửa, Giới thiệu) và chọn **Cơ sở chính** để tự động cập nhật đồng bộ trên toàn website.

---

## 🗄️ 6. CẤU TRÚC CƠ SỞ DỮ LIỆU (`shop_noithat`)

Cơ sở dữ liệu MySQL `shop_noithat` trong file `noithatcu.sql` gồm **9 bảng dữ liệu** có khóa ngoại liên kết chặt chẽ:

1. **`khachhang`**: Lưu thông tin tài khoản người dùng và quản trị viên (`id_khachhang`, `ten_khachhang`, `email`, `mat_khau`, `dien_thoai`, `dia_chi`, `vai_tro`, `trang_thai`, `ngay_tao`).
2. **`loai_sanpham`**: Lưu 6 danh mục đồ nội thất gỗ cổ (`id_loai`, `ten_loai`, `mo_ta`, `hinh_anh`).
3. **`sanpham`**: Lưu 14 tác phẩm đồ gỗ cổ thực tế (`id_sanpham`, `ten_sanpham`, `id_loai`, `gia_ban`, `gia_khoi_diem`, `hinh_anh`, `hinh_anh_phu` JSON, `video_url`, `video_cover`, `chat_lieu`, `tinh_trang`, `kich_thuoc`, `xuat_xu`, `mo_ta`, `so_luong_ton`, `loai_hinh`, `noi_bat`, `luot_xem`, `ngay_them`).
4. **`phien_daugia`**: Lưu thông tin phiên đấu giá và trạng thái chuyển quyền Top 3 (`id_daugia`, `id_sanpham`, `gia_khoi_diem`, `buoc_gia`, `gia_hien_tai`, `gia_mua_ngay`, `thoi_gian_bat_dau`, `thoi_gian_ket_thuc`, `id_nguoi_thang`, `id_hang_2`, `gia_hang_2`, `id_hang_3`, `gia_hang_3`, `id_nguoi_duoc_mua`, `gia_duoc_mua`, `loai_nguoi_mua`, `han_thanh_toan`, `so_gio_han_tt`, `trang_thai_tt`, `id_hoadon_thang`, `trang_thai`, `ngay_tao`).
5. **`lichsu_daugia`**: Lưu toàn bộ các lượt đặt giá của khách hàng (`id_lichsu`, `id_daugia`, `id_khachhang`, `gia_dat`, `thoi_gian_dat`, `ghi_chu`).
6. **`hoadon`**: Lưu đơn đặt hàng mua trực tiếp và đơn thắng đấu giá (`id_hoadon`, `id_khachhang`, `ten_nguoi_nhan`, `dien_thoai_nhan`, `dia_chi_nhan`, `ghi_chu`, `ngay_dat`, `tong_tien`, `tien_coc`, `da_thanh_toan`, `con_lai`, `phuong_thuc_tt`, `trang_thai`, `loai_don`, `id_daugia`).
7. **`chitiet_hoadon`**: Lưu chi tiết từng sản phẩm trong hóa đơn (`id_chitiet`, `id_hoadon`, `id_sanpham`, `so_luong`, `don_gia`, `thanh_tien`).
8. **`binhluan`**: Lưu đánh giá sao, bình luận của khách hàng và phản hồi của Admin (`id_binhluan`, `id_sanpham`, `id_khachhang`, `so_sao`, `noi_dung`, `phan_hoi_admin`, `ngay_phan_hoi`, `trang_thai`, `da_mua_hang`, `huu_ich`, `ngay_binhluan`).
9. **`thongtin_tiem`**: Lưu thông tin liên hệ và các chi nhánh Showroom (`id_thongtin`, `ten_tiem`, `hotline`, `email`, `dia_chi`, `gio_mo_cua`, `gioi_thieu`, `la_chinh`, `ngay_tao`).

---

## 🧱 7. ĐẶC TẢ KIẾN TRÚC MVC & LẬP TRÌNH HƯỚNG ĐỐI TƯỢNG (OOP)

Toàn bộ dự án tuân thủ nghiêm ngặt mô hình **MVC** và **OOP**:
- **Class `connect` (`Model/connect.php`)**: Quản lý đối tượng `PDO`, cung cấp các phương thức truy vấn chuẩn hóa: `getList()`, `getInstance()`, `getListP()`, `getInstanceP()`, `exec()`, `execP()`, `getLastInsertId()`.
- **Class `hanghoa` (`Model/hanghoa.php` & `Admin2/Model/hanghoa.php`)**: Đóng gói các phương thức `ensureSyncedProducts()`, `getHangHoaAll()`, `getHangHoaDirect()`, `countHangHoaDirect()`, `getHangHoaDetail()`, `getHangHoaCungLoai()`, `searchHangHoa()`, `tangLuotXem()`, `themHangHoa()`, `suaHangHoa()`, `xoaHangHoa()`.
- **Class `daugia` (`Model/daugia.php` & `Admin2/Model/daugia.php`)**: Đóng gói toàn bộ thuật toán đấu giá: `ensureAuctionSchema()`, `xacDinhTop3NguoiDau()`, `kiemTraKetThucPhien()`, `datGia()` (tích hợp Self-Bid Prevention & Anti-Sniping +2 phút), `danhDauDaThanhToanDauGia()`, `getPhienDaThamGiaUser()`, `getThongBaoDauGiaUser()`, `ketThucSomPhien()`, `chuyenQuyenHang2()`, `chuyenQuyenHang3()`, `khoiPhucNguoiThang()`, `giaHanThanhToan()`, `getThongKeNguoiDaDauGia()`, `getTatCaLichSuNguoiDauGia()`.
- **Class `binhluan` (`Model/binhluan.php` & `Admin2/Model/binhluan.php`)**: Đóng gói nghiệp vụ đánh giá & kiểm duyệt: `ensureBinhLuanSchema()`, `kiemTraDaMuaSanPham()`, `getBinhLuanBySanPham()`, `getThongKeDanhGiaSanPham()`, `themBinhLuan()`, `suaBinhLuanCuaToi()`, `xoaBinhLuan()`, `capNhatPhanHoiAdmin()`, `doiTrangThaiBinhLuan()`, `tangLuotHuuIch()`, `getThongKeTongQuan()`, `getDanhSachBinhLuanAdmin()`, `getThongKeBinhLuanTheoSanPham()`, `xoaTatCaBinhLuanViPham()`.
- **Class `hoadon` (`Model/hoadon.php` & `Admin2/Model/hoadon.php`)**: Đóng gói nghiệp vụ đơn hàng & công nợ: `taoHoaDon()`, `themChiTietHoaDon()`, `ghiNhanThuTienDot()`, `tatToanHoaDon()`, `capNhatTrangThai()`, `getHoaDonByUser()`.
- **Class `giohang` (`Model/giohang.php`)**: Đóng gói quản lý giỏ hàng cô lập theo tài khoản: `addCart()`, `updateCart()`, `deleteCart()`, `clearCart()`, `getTotal()`, `getCount()`, `syncUserCart()`.
- **Class `khachhang` (`Model/khachhang.php` & `Admin2/Model/khachhang.php`)**: Đóng gói nghiệp vụ thành viên: `dangKy()`, `dangNhap()`, `capNhatThongTin()`, `doiMatKhau()`, `getLichSuDauGiaByKhachHang()`, `doiVaiTro()`.

---

## 🧪 8. KỊCH BẢN KIỂM THỬ & DEMO THUYẾT TRÌNH (TEST CASES)

| STT | Tính năng kiểm thử | Các bước thực hiện | Kết quả đạt được |
|:---:|---|---|---|
| **1** | **Xem 14 sản phẩm ảnh thật & Gallery đa góc máy** | Vào `index.php?action=sanpham` $\rightarrow$ bấm vào 1 tác phẩm bất kỳ | Hiển thị bộ ảnh chụp thực tế sắc nét, bấm đổi ảnh thu nhỏ, mở phóng to Fullscreen Lightbox và xem Video YouTube |
| **2** | **Đánh giá sao & Bình luận sản phẩm (Khách hàng)** | Đăng nhập khách hàng (`nguyenvanan@gmail.com` / `123456`) $\rightarrow$ kéo xuống khu vực Bình luận ở trang chi tiết SP $\rightarrow$ chọn số sao, bấm gợi ý nhận xét nhanh và gửi | Bình luận xuất hiện ngay lập tức kèm huy hiệu **"Đã mua hàng tại Mộc Cổ Xưa"** (nếu đã mua), điểm sao trung bình và thanh phần trăm tự động tính lại |
| **3** | **Kiểm duyệt & Phản hồi Bình luận (Admin)** | Vào `Admin2/index.php?action=binhluan` $\rightarrow$ bấm **Trả lời** chọn mẫu phản hồi nhanh hoặc bấm **Ẩn / Duyệt hiện / Đánh dấu Spam** | Phản hồi của Ban Quản Trị hiển thị đóng khung vàng ngay dưới bình luận của khách ngoài trang sản phẩm; bình luận bị ẩn sẽ không hiện với khách khác |
| **4** | **Đấu giá Realtime, Chặn tự bid & Anti-Sniping** | Vào phòng đấu giá đang diễn ra $\rightarrow$ đặt giá liên tiếp 2 lần bằng cùng 1 tài khoản | Lần 1 đặt thành công qua AJAX; lần 2 hệ thống chặn không cho tự nâng giá khi đang giữ Top 1; nếu đặt lúc còn `<= 60s` hệ thống tự cộng thêm `+2 phút` |
| **5** | **Điều phối quyền mua Top 3 (`24h -> 12h -> 6h`)** | Vào `Admin2/index.php?action=daugia` $\rightarrow$ chọn Chi tiết phiên $\rightarrow$ bấm **Chuyển quyền Hạng 2 (12h - Giá gốc)** hoặc **Chuyển Hạng 3 (6h - Giá gốc)** | Quyền thanh toán lập tức chuyển cho người xếp Hạng 2 (hoặc Hạng 3) với mức giá ưu đãi bằng Giá khởi điểm; khách hàng nhận Toast thông báo toàn cục để bấm thanh toán |
| **6** | **Xem lịch sử người đã đấu giá trong Admin** | Vào `Admin2/index.php?action=daugia&tab=bidders` hoặc vào `Quản lý Khách hàng` bấm nút **Lịch sử đấu giá** | Xem đầy đủ danh sách những ai đã tham gia đấu giá, tổng số lượt đặt, mức giá cao nhất và chi tiết từng lượt đặt giá của mỗi người |
| **7** | **Bản đồ tính phí vận chuyển xe tải & VietQR** | Thêm sản phẩm vào giỏ (hoặc bấm thanh toán phiên thắng đấu giá) $\rightarrow$ tại `order.php` nhấp chọn vị trí trên bản đồ Leaflet | Bản đồ tự động tính khoảng cách km từ Showroom TP.HCM, tính phí vận chuyển xe tải, cho phép chọn cọc 30% hoặc trả 100% và xuất mã QR chuyển khoản VietQR |
| **8** | **Trả nợ công nợ nhiều đợt đồng bộ 2 chiều** | Mở song song Tab Khách hàng (`profile.php?tab=orders`) và Tab Admin (`Admin2/index.php?action=hoadon`) $\rightarrow$ Khách bấm **Trả nợ tiếp** | Sau 2.5 giây không cần ấn F5, cả màn hình Khách hàng và màn hình Admin đều tự động cập nhật số tiền đã trả và số nợ còn lại |
