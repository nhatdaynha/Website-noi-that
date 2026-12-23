-- ==============================================================================
-- DATABASE: noithatcu (Website Bán và Đấu giá Nội thất Cũ)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `shop_noithat` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `shop_noithat`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `chitiet_hoadon`;
DROP TABLE IF EXISTS `hoadon`;
DROP TABLE IF EXISTS `lichsu_daugia`;
DROP TABLE IF EXISTS `phien_daugia`;
DROP TABLE IF EXISTS `sanpham`;
DROP TABLE IF EXISTS `loai_sanpham`;
DROP TABLE IF EXISTS `khachhang`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Bảng Khách hàng & Quản trị viên
CREATE TABLE `khachhang` (
  `id_khachhang` INT AUTO_INCREMENT PRIMARY KEY,
  `ten_khachhang` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `mat_khau` VARCHAR(255) NOT NULL,
  `dien_thoai` VARCHAR(20) DEFAULT NULL,
  `dia_chi` VARCHAR(255) DEFAULT NULL,
  `vai_tro` INT DEFAULT 0 COMMENT '0: Khách hàng, 1: Admin',
  `trang_thai` INT DEFAULT 1 COMMENT '1: Hoạt động, 0: Bị khóa',
  `ngay_dang_ky` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng Loại Sản phẩm (Danh mục)
CREATE TABLE `loai_sanpham` (
  `id_loai` INT AUTO_INCREMENT PRIMARY KEY,
  `ten_loai` VARCHAR(100) NOT NULL,
  `mo_ta` TEXT DEFAULT NULL,
  `hinh_anh` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Sản phẩm (Hàng hóa nội thất)
CREATE TABLE `sanpham` (
  `id_sanpham` INT AUTO_INCREMENT PRIMARY KEY,
  `ten_sanpham` VARCHAR(500) NOT NULL,
  `id_loai` INT NOT NULL,
  `gia_ban` DECIMAL(15,2) DEFAULT 0 COMMENT 'Giá bán trực tiếp (nếu có)',
  `gia_khoi_diem` DECIMAL(15,2) DEFAULT 0 COMMENT 'Giá khởi điểm nếu đấu giá',
  `hinh_anh` VARCHAR(255) NOT NULL,
  `hinh_anh_phu` TEXT DEFAULT NULL COMMENT 'JSON danh sách nhiều ảnh chi tiết xưởng mộc',
  `video_url` VARCHAR(500) DEFAULT NULL COMMENT 'Link video YouTube',
  `video_cover` VARCHAR(255) DEFAULT NULL COMMENT 'Ảnh bìa video preview',
  `chat_lieu` TEXT DEFAULT NULL COMMENT 'Gỗ Gụ, Gỗ Hương, Mun sọc, Cẩm lai...',
  `tinh_trang` TEXT DEFAULT NULL COMMENT 'Mới 95%, Nguyên mộc xưa, Đã đánh vecni...',
  `kich_thuoc` TEXT DEFAULT NULL,
  `xuat_xu` TEXT DEFAULT NULL,
  `mo_ta` LONGTEXT DEFAULT NULL,
  `so_luong_ton` INT DEFAULT 1,
  `loai_hinh` INT DEFAULT 0 COMMENT '0: Bán trực tiếp, 1: Đấu giá, 2: Cả bán & đấu giá',
  `noi_bat` TINYINT DEFAULT 0 COMMENT '1: Nổi bật trang chủ',
  `luot_xem` INT DEFAULT 0,
  `ngay_them` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_sanpham_loai` FOREIGN KEY (`id_loai`) REFERENCES `loai_sanpham` (`id_loai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng Phiên Đấu giá
CREATE TABLE `phien_daugia` (
  `id_daugia` INT AUTO_INCREMENT PRIMARY KEY,
  `id_sanpham` INT NOT NULL,
  `gia_khoi_diem` DECIMAL(15,2) NOT NULL,
  `buoc_gia` DECIMAL(15,2) NOT NULL,
  `gia_hien_tai` DECIMAL(15,2) NOT NULL,
  `gia_mua_ngay` DECIMAL(15,2) DEFAULT NULL,
  `thoi_gian_bat_dau` DATETIME NOT NULL,
  `thoi_gian_ket_thuc` DATETIME NOT NULL,
  `id_nguoi_thang` INT DEFAULT NULL,
  `id_hang_2` INT DEFAULT NULL,
  `gia_hang_2` DECIMAL(15,2) DEFAULT 0.00,
  `id_hang_3` INT DEFAULT NULL,
  `gia_hang_3` DECIMAL(15,2) DEFAULT 0.00,
  `id_nguoi_duoc_mua` INT DEFAULT NULL,
  `gia_duoc_mua` DECIMAL(15,2) DEFAULT 0.00,
  `loai_nguoi_mua` VARCHAR(30) DEFAULT 'none' COMMENT 'winner, runner_up, third_place, none',
  `han_thanh_toan` DATETIME DEFAULT NULL,
  `so_gio_han_tt` INT DEFAULT 24,
  `trang_thai_tt` VARCHAR(30) DEFAULT 'unpaid' COMMENT 'unpaid, paid, passed_to_runner_up, passed_to_third_place, expired',
  `id_hoadon_thang` INT DEFAULT NULL,
  `trang_thai` INT DEFAULT 1 COMMENT '0: Sắp diễn ra, 1: Đang diễn ra, 2: Đã kết thúc thành công, 3: Đã hủy / Hết giờ không ai đấu',
  `ngay_tao` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_daugia_sanpham` FOREIGN KEY (`id_sanpham`) REFERENCES `sanpham` (`id_sanpham`) ON DELETE CASCADE,
  CONSTRAINT `fk_daugia_nguoithang` FOREIGN KEY (`id_nguoi_thang`) REFERENCES `khachhang` (`id_khachhang`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Lịch sử Đặt giá Đấu giá
CREATE TABLE `lichsu_daugia` (
  `id_lichsu` INT AUTO_INCREMENT PRIMARY KEY,
  `id_daugia` INT NOT NULL,
  `id_khachhang` INT NOT NULL,
  `gia_dat` DECIMAL(15,2) NOT NULL,
  `thoi_gian_dat` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ghi_chu` VARCHAR(255) DEFAULT NULL,
  CONSTRAINT `fk_lichsu_daugia` FOREIGN KEY (`id_daugia`) REFERENCES `phien_daugia` (`id_daugia`) ON DELETE CASCADE,
  CONSTRAINT `fk_lichsu_khachhang` FOREIGN KEY (`id_khachhang`) REFERENCES `khachhang` (`id_khachhang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng Hóa đơn (Đơn hàng)
CREATE TABLE `hoadon` (
  `id_hoadon` INT AUTO_INCREMENT PRIMARY KEY,
  `id_khachhang` INT NOT NULL,
  `ten_nguoi_nhan` VARCHAR(100) NOT NULL,
  `dien_thoai_nhan` VARCHAR(20) NOT NULL,
  `dia_chi_nhan` VARCHAR(255) NOT NULL,
  `ghi_chu` TEXT DEFAULT NULL,
  `ngay_dat` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `tong_tien` DECIMAL(15,2) NOT NULL,
  `tien_coc` DECIMAL(15,2) DEFAULT 0 COMMENT 'Số tiền đặt cọc trước (áp dụng cho hàng nội thất giá trị cao)',
  `da_thanh_toan` DECIMAL(15,2) DEFAULT 0 COMMENT 'Tổng số tiền khách đã thanh toán lũy kế qua các đợt',
  `con_lai` DECIMAL(15,2) DEFAULT 0 COMMENT 'Số tiền còn lại thanh toán khi nhận bàn giao mộc',
  `phuong_thuc_tt` VARCHAR(50) DEFAULT 'COD' COMMENT 'COD, Chuyển khoản',
  `trang_thai` INT DEFAULT 0 COMMENT '0: Chờ xác nhận, 1: Đã xác nhận, 2: Đang giao hàng, 3: Hoàn thành, 4: Đã hủy',
  `loai_don` INT DEFAULT 0 COMMENT '0: Đơn hàng mua sắm, 1: Đơn thắng đấu giá',
  CONSTRAINT `fk_hoadon_khachhang` FOREIGN KEY (`id_khachhang`) REFERENCES `khachhang` (`id_khachhang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Bảng Chi tiết Hóa đơn
CREATE TABLE `chitiet_hoadon` (
  `id_chitiet` INT AUTO_INCREMENT PRIMARY KEY,
  `id_hoadon` INT NOT NULL,
  `id_sanpham` INT NOT NULL,
  `so_luong` INT DEFAULT 1,
  `don_gia` DECIMAL(15,2) NOT NULL,
  `thanh_tien` DECIMAL(15,2) NOT NULL,
  CONSTRAINT `fk_chitiet_hoadon` FOREIGN KEY (`id_hoadon`) REFERENCES `hoadon` (`id_hoadon`) ON DELETE CASCADE,
  CONSTRAINT `fk_chitiet_sanpham` FOREIGN KEY (`id_sanpham`) REFERENCES `sanpham` (`id_sanpham`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================================================================
-- DỮ LIỆU MẪU (SEED DATA)
-- ==============================================================================

-- 1. Tài khoản mẫu (Mật khẩu 'admin123' mã hóa $2y$10$..., '123456' mã hóa)
-- $2y$10$4yK2J8l7gX4uF2v5aK8U1e0l4/2w0D1yWjQYxKzO4t6N7v8o1p2iq = 123456
-- $2y$10$wO3o0P6d.y4cR0J3qX9iU.B4vL6s9Y1kG0z.J9hK1t0o7w8v9u1m. = admin123
-- Ta chèn password hash chuẩn PHP password_hash()
INSERT INTO `khachhang` (`id_khachhang`, `ten_khachhang`, `email`, `mat_khau`, `dien_thoai`, `dia_chi`, `vai_tro`, `trang_thai`) VALUES
(1, 'Trịnh Trần Đăng Nhật', 'dangnhattrinhtran@gmail.com', '$2y$10$vN91N/f5XjL017QWqCjV5uK9hO1oZ7p6s8h5QxMv3x7sZk7p6s8h5', '0708362513', '553/16/4 Đ. Lũy Bán Bích, Phú Thạnh, TP. Hồ Chí Minh', 1, 1),
(2, 'Nguyễn Văn An', 'nguyenvanan@gmail.com', '$2y$10$gN7d8uF2wU4m1Z4q0kL6euLgTq4m1Z4q0kL6euLgTq4m1Z4q0kL6e', '0912345678', '123 Nguyễn Trãi, Thanh Xuân, Hà Nội', 0, 1),
(3, 'Trần Thị Bình', 'tranthibinh@gmail.com', '$2y$10$gN7d8uF2wU4m1Z4q0kL6euLgTq4m1Z4q0kL6euLgTq4m1Z4q0kL6e', '0987654321', '456 Lê Duẩn, Quận 1, TP. Hồ Chí Minh', 0, 1),
(4, 'Phạm Hoàng Long', 'hoanglong@gmail.com', '$2y$10$gN7d8uF2wU4m1Z4q0kL6euLgTq4m1Z4q0kL6euLgTq4m1Z4q0kL6e', '0933445566', '78 Trần Phú, Hải Châu, Đà Nẵng', 0, 1);

-- Cập nhật mật khẩu chuẩn theo password_hash('123456', PASSWORD_DEFAULT) và password_hash('admin123', PASSWORD_DEFAULT)
UPDATE `khachhang` SET `mat_khau` = 'y$rNoCDSYKrbLNEwd0kZKw6.De15DTJZxd5oIW9yaqFPzrpRbbIWpcS' WHERE `id_khachhang` = 1; -- admin123
UPDATE `khachhang` SET `mat_khau` = 'y$ynSxjDrPgblqMdcnMMQP3uxrGSoQtho2UbgAMu9tC7C3bCRyBfZ8W' WHERE `id_khachhang` IN (2, 3, 4); -- 123456

-- 2. Danh mục loại nội thất
INSERT INTO `loai_sanpham` (`id_loai`, `ten_loai`, `mo_ta`, `hinh_anh`) VALUES
(1, 'Bàn Ghế Phòng Khách Cổ', 'Trường kỷ, bàn ghế móc mỏ, minh đào, sofa gỗ xưa đục chạm tinh xảo', 'danhmuc_banghe.jpg'),
(2, 'Tủ & Kệ Gỗ Cổ Điển', 'Tủ chè khảm ốc xà cừ, tủ búp phê thập niên 70, tủ rượu phong cách Pháp', 'danhmuc_tu.jpg'),
(3, 'Bàn Ăn & Bếp Gỗ Quý', 'Bàn ăn nguyên tấm gỗ gõ đỏ, bàn tròn gỗ hương 6-8 ghế phong cách vintage', 'danhmuc_banan.jpg'),
(4, 'Giường Ngủ & Sập Gụ Xưa', 'Sập gụ mai điểu, sập ba thành, giường công chúa gỗ gụ khảm trai truyền thống', 'danhmuc_giuong.jpg'),
(5, 'Đồng Hồ Cổ & Đèn Trang Trí', 'Đồng hồ quả lắc Odo Pháp, đèn chùm đồng cổ điển, đèn dầu thời Pháp thuộc', 'danhmuc_dongho.jpg'),
(6, 'Tượng & Tranh Gỗ Phong Thủy', 'Tượng Di Lặc, Quan Công gỗ trắc/hương, tranh tứ quý đục tay liền khối', 'danhmuc_tuong.jpg');

-- 3. Hàng hóa / Sản phẩm nội thất (14 sản phẩm đồ gỗ cổ kèm Album ảnh thật hinh_anh_phu)
INSERT INTO `sanpham` (`id_sanpham`, `ten_sanpham`, `id_loai`, `gia_ban`, `gia_khoi_diem`, `hinh_anh`, `hinh_anh_phu`, `chat_lieu`, `tinh_trang`, `kich_thuoc`, `xuat_xu`, `mo_ta`, `so_luong_ton`, `loai_hinh`, `noi_bat`, `luot_xem`) VALUES
(11, 'Bàn Ghế Trường Kỷ Đại – Tích Cổ Đồ (Gỗ Gụ Ta Quảng Bình Đục Kênh Bong)', 1, 34000000, 35000000, 'truong_ky_co_do_main.jpg', '["truong_ky_co_do_main.jpg","truong_ky_co_do_xuong.jpg","truong_ky_co_do_doan.jpg","truong_ky_co_do_tua.jpg","truong_ky_co_do_ban.jpg","truong_ky_co_do_chan.jpg","thumb_7.jpg","thumb_8.jpg"]', 'Gỗ Gụ Ta Quảng Bình', 'Nguyên bản trên 50 năm, đục kênh bong 3D sống động', 'Đoản ghế: 2m – 68cm / Bàn: Rộng 75 cm x Cao 80 cm x Dài 150 cm', 'Cố Đô Huế / Làng nghề Hải Minh', 'Bộ trường kỷ đại – tích cổ đồ đục chạm thủ công kinh điển. Kích thước đại to cao, kết hợp hoàn hảo giữa phong cách móc mỏ và con tiện, lô tựa ghế đục tích cổ đồ mang ý nghĩa an lạc, thịnh vượng.', 2, 2, 1, 894),
(12, 'Bàn Ghế Trường Kỷ Gỗ Gụ Vân – Hàng Đại 2m37', 1, 38000000, 28000000, 'prod_1_ban_ghe_truong_ky_go_gu.jpg', '["prod_1_ban_ghe_truong_ky_go_gu.jpg","gallery_1_2.jpg","gallery_1_3.jpg"]', 'Gỗ Gụ Vân Quảng Bình Tuyển Chọn', 'Mới 100% tại xưởng làng nghề Hải Minh, vân gỗ đanh chắc', 'Đoản ghế: 2m37 x 65cm | Bàn: 1m37 x 65cm | Chân 13 chỉ vai 18cm dày 13cm', 'Làng nghề Hải Minh - Nam Định', 'Bộ bàn ghế trường kỷ gỗ gụ vân hàng đại 2m37 gồm 3 món (2 đoản dài + 1 bàn đại). Sản phẩm là một trong những mẫu trường kỷ to đại bề thế nhất hiện nay.', 2, 2, 1, 521),
(13, 'Bộ Bàn Ghế Trường Kỷ Ngũ Sơn Khảm Ốc Gỗ Gụ Mật', 1, 52000000, 36000000, 'prod_2_truong_ky_ngu_son_can_oc.jpg', '["prod_2_truong_ky_ngu_son_can_oc.jpg","gallery_2_2.jpg"]', 'Gỗ Gụ Mật Liền Khối, Ốc Singapore Cực Phẩm', 'Nghệ nhân Hải Minh cẩn ốc thủ công tinh xảo, mới 100%', 'Đoản ghế: 2m05 x 62cm | Bàn: 1m35 x 65cm | Đôn kẹp: 50cm x 40cm', 'Làng nghề Hải Minh - Nam Định', 'Trường kỷ ngũ sơn cẩn ốc xà cừ đỏ lửa liên ba tích cổ. Từng đường khảm ốc sắc sảo phát quang ngũ sắc rực rỡ, gỗ gụ mật già đanh chắc chắn.', 1, 2, 1, 484),
(14, 'Tủ Bày Đồ Dáng Cá Gỗ Gụ Sang Trọng', 2, 24000000, 18000000, 'prod_3_tu_bay_do_ca.jpg', '["prod_3_tu_bay_do_ca.jpg","gallery_3_2.jpg","gallery_3_3.jpg"]', 'Gỗ Gụ Ta Quảng Bình & Kính Lọng Hoa Văn', 'Mới 100% tại xưởng, vecni trần bóng mờ tự nhiên', 'Cao 2m10 x Rộng 1m20 x Sâu 40cm', 'Làng nghề Hải Minh - Nam Định', 'Mẫu tủ bày đồ dáng cá cách điệu uốn lượn sang trọng, thiết kế nhiều ngăn đợt kính lọng hoa văn nghệ thuật, thích hợp để trưng bày bình rượu quý và cổ vật.', 2, 2, 1, 340),
(15, 'Tủ Chè Cổ Gỗ Gụ Tích Sen Vịt Cánh Khảm Ốc', 2, 28000000, 20000000, 'prod_4_tu_che_sen_vit.jpg', '["prod_4_tu_che_sen_vit.jpg","gallery_4_2.jpg","gallery_4_3.jpg"]', 'Gỗ Gụ Mật & Ốc Khảm Xà Cừ Nhập Khẩu', 'Chế tác thủ công làng nghề Hải Minh, hoàn thiện kỹ', 'Dài 1m85 x Sâu 52cm x Cao 73cm', 'Làng nghề Hải Minh - Nam Định', 'Mẫu tủ chè cổ truyền tích sen vịt với đôi cánh cẩn ốc liên ba, lèo và bệ đục chạm hoa sen chim vịt kênh bong sống động.', 1, 2, 1, 410),
(16, 'Giường Ba Thành Gỗ Trắc Quý Hiếm Đẳng Cấp', 4, 68000000, 45000000, 'prod_5_giuong_ba_thanh_go_trac.jpg', '["prod_5_giuong_ba_thanh_go_trac.jpg","gallery_5_2.jpg","gallery_5_3.jpg"]', 'Gỗ Trắc Đỏ Đen Tự Nhiên Cực Quý', 'Gỗ trắc nguyên khối tuyển vân, lên ten bóng mịn tự nhiên', 'Rộng 1m80 x Dài 2m20 x Cao thành 1m15', 'Làng nghề Hải Minh - Nam Định', 'Mẫu giường ba thành gỗ trắc siêu chất, đẳng cấp thượng lưu. Từng nan giường và ba thành bao quanh được ghép mộng kín khít.', 1, 2, 1, 650),
(17, 'Bàn Trang Điểm Tân Cổ Điển Gỗ Gụ Gương Bỉ', 4, 18500000, 0, 'prod_6_ban_trang_diem_go_gu.jpg', '["prod_6_ban_trang_diem_go_gu.jpg","gallery_6_2.jpg","gallery_6_3.jpg"]', 'Gỗ Gụ Ta, Gương Bỉ Tráng Bạc Cao Cấp', 'Mới 100%, thiết kế tao nhã thanh lịch', 'Rộng 1m10 x Sâu 50cm x Cao 1m65 (cả gương)', 'Làng nghề Hải Minh - Nam Định', 'Mẫu bàn trang điểm gỗ gụ phong cách cổ điển, tích hợp gương vòm viền hoa hồng chạm tay và hệ thống ngăn kéo trượt êm ái.', 3, 0, 1, 292),
(18, 'Đồng Hồ Cây Gỗ Gụ DH02 Máy Cơ Nhập Đức', 5, 26000000, 19000000, 'prod_7_dong_ho_cay_go_gu_dh02.jpg', '["prod_7_dong_ho_cay_go_gu_dh02.jpg","gallery_7_2.jpg","gallery_7_3.jpg"]', 'Vỏ Gỗ Gụ Điêu Khắc & Bộ Máy Cơ Nhập Đức', 'Máy cơ Đức 3 tạ xích chuẩn xác, chuông ngân vang bính boong', 'Cao 2m30 x Rộng 85cm x Sâu 45cm', 'Làng nghề Hải Minh - Nam Định', 'Đồng hồ cây dáng quý tộc cổ điển DH02, vỏ gỗ gụ đục chạm hoa lá tây bề thế. Bộ máy cơ nhập khẩu từ Đức chạy tạ kéo bền bỉ.', 1, 2, 1, 380),
(19, 'Đồng Hồ Cây Gỗ Gụ Cổ Điển Hợp Phong Thủy', 5, 22000000, 0, 'prod_8_dong_ho_cay_go_gu.jpg', '["prod_8_dong_ho_cay_go_gu.jpg","gallery_8_2.jpg","gallery_8_3.jpg"]', 'Gỗ Gụ Vân Tự Nhiên & Đồng Thau Mạ Vàng', 'Máy chuẩn xác, quả lắc chạm hoa văn phong thủy đại cát', 'Cao 2m15 x Rộng 75cm x Sâu 40cm', 'Làng nghề Hải Minh - Nam Định', 'Mẫu đồng hồ cây gỗ gụ được nhiều gia chủ lựa chọn bởi kiểu dáng thanh thoát trang nhã kết hợp quả lắc đồng hoa văn phong thủy.', 2, 0, 1, 262),
(20, 'Bộ Bàn Ghế Ăn Nguyên Khối Gỗ Gõ Đỏ 8 Ghế Hoàng Gia', 3, 45000000, 32000000, 'prod_9_ban_ghe_an_nguyen_khoi.jpg', '["prod_9_ban_ghe_an_nguyen_khoi.jpg","gallery_9_2.jpg","gallery_9_3.jpg"]', 'Gỗ Gõ Đỏ Pachy Liền Khối Tuyển Chọn', 'Mặt bàn nguyên tấm dày dặn, sơn PU bóng mờ chống trầy', 'Mặt bàn nguyên tấm dài 2m40 x rộng 90cm x dày 10cm, 8 ghế Louis', 'Làng nghề Hải Minh - Nam Định', 'Bộ bàn ghế ăn nguyên khối gỗ gõ đỏ 8 ghế cực kỳ bề thế và đẳng cấp. Mặt bàn nguyên khối phẳng phiu vân gỗ cuộn sóng tự nhiên.', 1, 2, 1, 594),
(21, 'Bộ Bàn Ghế Ăn Louis Kiểu Pháp Tân Cổ Điển Sang Trọng', 3, 32000000, 0, 'prod_10_bo_ban_an_kieu_dang_luois_phap.jpg', '["prod_10_bo_ban_an_kieu_dang_luois_phap.jpg","gallery_10_2.jpg","gallery_10_3.jpg"]', 'Gỗ Tự Nhiên Cao Cấp, Đệm Nỉ Sang Trọng', 'Mới 100%, phong cách quý tộc Pháp sang trọng', 'Bàn dài 1m80 x rộng 90cm x cao 78cm, 6 ghế tựa uốn lượn', 'Làng nghề Hải Minh - Nam Định', 'Mẫu bàn ghế ăn Louis kiểu Pháp với những đường cong mềm mại thanh tao, đệm mút êm ái đàn hồi cao bọc nỉ hoa văn cổ điển.', 2, 0, 1, 310),
(22, 'Tranh Khảm Ốc Thuận Buồm Xuôi Gió Gỗ Gụ', 6, 18500000, 12000000, 'prod_11_tranh_thuan_buom_xuoi_gio.jpg', '["prod_11_tranh_thuan_buom_xuoi_gio.jpg","gallery_11_2.jpg","gallery_11_3.jpg"]', 'Gỗ Gụ Mật, Cẩn Ốc Đỏ Singapore Ngũ Sắc', 'Khảm tay thủ công kênh bong sắc nét, mới 100%', 'Dài 1m60 x Cao 80cm x Dày khung 5cm', 'Làng nghề Hải Minh - Nam Định', 'Bức tranh khảm ốc Thuận Buồm Xuôi Gió tái hiện hình tượng con thuyền lướt sóng ra khơi chở đầy tài lộc.', 2, 2, 1, 432),
(23, 'Bộ Tranh Tứ Quý Khảm Ốc Xà Cừ Tùng Cúc Trúc Mai (Mã 6712)', 6, 21000000, 0, 'prod_12_tranh_tu_quy_kham.jpg', '["prod_12_tranh_tu_quy_kham.jpg","gallery_12_2.jpg","gallery_12_3.jpg"]', 'Gỗ Gụ Mật Liền Khối, Ốc Khảm Nhập Khẩu', 'Khảm xà cừ thủ công tinh xảo, mới 100%', 'Bộ 4 bức: Mỗi bức Cao 1m20 x Rộng 35cm', 'Làng nghề Hải Minh - Nam Định', 'Bộ tranh Tứ Quý Tùng Cúc Trúc Mai đại diện cho bốn mùa Xuân Hạ Thu Đông mưa thuận gió hòa, ấm no hạnh phúc.', 2, 0, 1, 378),
(24, 'Tượng Phật Di Lặc Gỗ Cẩm Lai Tự Nhiên Liền Khối', 6, 15500000, 10000000, 'prod_13_tuong_di_lac_go_cam_lai.jpg', '["prod_13_tuong_di_lac_go_cam_lai.jpg"]', 'Gỗ Cẩm Lai Quý Hiếm Liền Khối', 'Gỗ cẩm lai vân chỉ sắc nét, đục tạc thủ công sắc sảo', 'Cao 75cm x Ngang 55cm x Sâu 40cm', 'TP. Hồ Chí Minh', 'Tác phẩm tượng Phật Di Lặc cười tươi hoan hỷ ngồi gốc tùng đại thụ, tay cầm thỏi vàng và bao tiền tài lộc.', 1, 2, 1, 500);

-- 4. Phiên Đấu Giá (Thời gian tính động theo mốc thời gian hiện tại)
INSERT INTO `phien_daugia` (`id_daugia`, `id_sanpham`, `gia_khoi_diem`, `buoc_gia`, `gia_hien_tai`, `gia_mua_ngay`, `thoi_gian_bat_dau`, `thoi_gian_ket_thuc`, `id_nguoi_thang`, `trang_thai`) VALUES
(1, 12, 28000000, 1000000, 31000000, 42000000, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_ADD(NOW(), INTERVAL 3 DAY), NULL, 1),
(2, 16, 45000000, 2000000, 51000000, 72000000, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 1 DAY), NULL, 1),
(3, 18, 19000000, 500000, 20500000, 29000000, DATE_SUB(NOW(), INTERVAL 3 HOUR), DATE_ADD(NOW(), INTERVAL 5 DAY), NULL, 1),
(4, 13, 36000000, 1000000, 40000000, 54000000, DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 1 HOUR), 2, 2);

-- 5. Lịch sử đấu giá mẫu
INSERT INTO `lichsu_daugia` (`id_lichsu`, `id_daugia`, `id_khachhang`, `gia_dat`, `thoi_gian_dat`, `ghi_chu`) VALUES
-- Cho phiên 1
(1, 1, 2, 36000000, DATE_SUB(NOW(), INTERVAL 1 DAY), 'Đấu giá mở màn'),
(2, 1, 3, 37000000, DATE_SUB(NOW(), INTERVAL 18 HOUR), 'Theo 1 bước giá'),
(3, 1, 4, 38000000, DATE_SUB(NOW(), INTERVAL 6 HOUR), 'Sưu tầm bộ trường kỷ đẹp'),

-- Cho phiên 2
(4, 2, 4, 50000000, DATE_SUB(NOW(), INTERVAL 20 HOUR), 'Đặt giá sớm'),
(5, 2, 2, 52000000, DATE_SUB(NOW(), INTERVAL 12 HOUR), 'Cạnh tranh sập gụ tủ chè'),
(6, 2, 3, 54000000, DATE_SUB(NOW(), INTERVAL 2 HOUR), 'Giá quyết tâm'),

-- Cho phiên 3
(7, 3, 2, 22500000, DATE_SUB(NOW(), INTERVAL 2 HOUR), 'Thích âm thanh ODO'),
(8, 3, 4, 23000000, DATE_SUB(NOW(), INTERVAL 1 HOUR), 'Trả thêm'),
(9, 3, 3, 23500000, DATE_SUB(NOW(), INTERVAL 20 MINUTE), 'Treo biệt thự'),

-- Cho phiên 4 (Đã kết thúc, người thắng là User 2 Nguyễn Văn An)
(10, 4, 3, 18500000, DATE_SUB(NOW(), INTERVAL 2 DAY), 'Mở giá tượng di lặc'),
(11, 4, 4, 19000000, DATE_SUB(NOW(), INTERVAL 1 DAY), 'Thích gỗ trắc đỏ đen'),
(12, 4, 2, 19500000, DATE_SUB(NOW(), INTERVAL 3 HOUR), 'Trả giá chốt thắng');

-- 6. Đơn hàng (Để trống để Quản trị viên và Khách hàng tự đặt hàng thực tế)

-- 7. Bảng thông tin cửa hàng & chi nhánh showroom
CREATE TABLE IF NOT EXISTS `thongtin_tiem` (
  `id_thongtin` int(11) NOT NULL AUTO_INCREMENT,
  `ten_tiem` varchar(255) NOT NULL DEFAULT 'Mộc Cổ Xưa',
  `hotline` varchar(50) NOT NULL DEFAULT '0708.362.513',
  `email` varchar(150) NOT NULL DEFAULT 'dangnhattrinhtran@gmail.com',
  `dia_chi` varchar(255) NOT NULL DEFAULT '553/16/4 Đ. Lũy Bán Bích, Phú Thạnh, TP. Hồ Chí Minh',
  `gio_mo_cua` varchar(150) DEFAULT '08:00 - 21:00 (Hàng ngày)',
  `gioi_thieu` text DEFAULT NULL,
  `la_chinh` tinyint(1) DEFAULT 1,
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_thongtin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `thongtin_tiem` (`id_thongtin`, `ten_tiem`, `hotline`, `email`, `dia_chi`, `gio_mo_cua`, `gioi_thieu`, `la_chinh`) VALUES
(1, 'Mộc Cổ Xưa - Trụ Sở Chính', '0708.362.513', 'dangnhattrinhtran@gmail.com', '553/16/4 Đ. Lũy Bán Bích, Phú Thạnh, TP. Hồ Chí Minh', '08:00 - 21:00 (Tất cả các ngày trong tuần)', 'Hệ thống sưu tầm, thẩm định, kinh doanh và sàn đấu giá trực tuyến đồ nội thất gỗ cổ, bàn ghế trường kỷ, sập gụ tủ chè, đồng hồ và tác phẩm mỹ nghệ xưa hàng đầu Việt Nam.', 1);

-- 8. Bảng Bình luận & Đánh giá sao sản phẩm
CREATE TABLE IF NOT EXISTS `binhluan` (
  `id_binhluan` INT AUTO_INCREMENT PRIMARY KEY,
  `id_sanpham` INT NOT NULL,
  `id_khachhang` INT NOT NULL,
  `so_sao` TINYINT DEFAULT 5 COMMENT 'Điểm đánh giá từ 1 đến 5 sao',
  `noi_dung` TEXT NOT NULL,
  `phan_hoi_admin` TEXT DEFAULT NULL COMMENT 'Phản hồi chính thức từ Quản trị viên Mộc Cổ Xưa',
  `ngay_phan_hoi` DATETIME DEFAULT NULL,
  `trang_thai` TINYINT DEFAULT 1 COMMENT '1: Hiển thị, 0: Đang ẩn, 2: Vi phạm/Spam',
  `da_mua_hang` TINYINT DEFAULT 0 COMMENT '1: Đã mua hàng tại tiệm, 0: Khách quan tâm',
  `huu_ich` INT DEFAULT 0 COMMENT 'Số lượt đánh giá hữu ích',
  `ngay_binhluan` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



