<?php
class hanghoa {
    private static $synced = false;

    public function __construct() {
        $this->ensureSyncedProducts();
    }

    // Tự động đồng bộ hình ảnh và 14 sản phẩm đồ gỗ cổ từ dự án Front-End / Back-End sang CSDL PHP
    public function ensureSyncedProducts() {
        if (self::$synced) return;
        self::$synced = true;

        try {
            // 1. Tự động copy các file ảnh sản phẩm & gallery nếu chưa có trong Content/imagetourdien
            $srcDir = 'D:/Hoc Tren Truong/bài thuyết trình/Do An/501250458_TrinhTranDangNhat_websitebanvadaugianoithatcu/frontend/public/imagetourdien';
            $dstDir = is_dir(__DIR__ . '/../Content/imagetourdien')
                ? (__DIR__ . '/../Content/imagetourdien')
                : (__DIR__ . '/../../Content/imagetourdien');
            if (is_dir($srcDir) && is_dir($dstDir)) {
                $files = @scandir($srcDir);
                if (is_array($files)) {
                    foreach ($files as $f) {
                        if ($f === '.' || $f === '..') continue;
                        $sFile = $srcDir . '/' . $f;
                        $dFile = $dstDir . '/' . $f;
                        if (is_file($sFile) && !file_exists($dFile)) {
                            @copy($sFile, $dFile);
                        }
                    }
                }
            }

            $db = new connect();

            // 2. Đảm bảo bảng sanpham có các cột hinh_anh_phu, video_url, video_cover
            $cols = $db->getList("SHOW COLUMNS FROM sanpham");
            $existingCols = [];
            foreach ($cols as $c) {
                $existingCols[$c['Field']] = true;
            }
            if (!isset($existingCols['hinh_anh_phu'])) {
                $db->exec("ALTER TABLE sanpham ADD COLUMN hinh_anh_phu TEXT DEFAULT NULL AFTER hinh_anh");
            }
            if (!isset($existingCols['video_url'])) {
                $db->exec("ALTER TABLE sanpham ADD COLUMN video_url VARCHAR(255) DEFAULT NULL AFTER hinh_anh_phu");
            }
            if (!isset($existingCols['video_cover'])) {
                $db->exec("ALTER TABLE sanpham ADD COLUMN video_cover VARCHAR(255) DEFAULT NULL AFTER video_url");
            }

            // 2.5. Xóa các sản phẩm mẫu cũ không có ảnh thật hoặc ảnh placeholder chữ để giao diện gọn đẹp
            $placeholderSamples = [
                'sp_truongky_gu_1.jpg', 'sp_sapgu_khamoc_2.jpg', 'sp_tuche_3.jpg', 'sp_banan_4.jpg',
                'sp_giuong_5.jpg', 'sp_dongho_6.jpg', 'sp_tuong_7.jpg', 'sp_minhquoc_8.jpg',
                'sp_hoanhphi_9.jpg', 'sp_banphan_10.jpg',
                'bo_moc_mo_gogu.jpg', 'sap_gu_mai_dieu.jpg', 'truong_ky_kham_oc.jpg', 'tu_ruou_tan_co_dien.jpg',
                'ban_an_go_huong.jpg', 'tu_buffet_retro.jpg', 'giuong_hoang_gia.jpg', 'dong_ho_odo.jpg',
                'tuong_dilac_gotrac.jpg', 'den_chum_dong_co.jpg'
            ];
            $placeholderNames = [
                'Bộ Trường Kỷ Gỗ Gụ Khảm Ốc Xà Cừ Ngũ Sơn',
                'Sập Gụ Tủ Chè Mai Điểu Cổ Khảm Ốc Đỏ Nhất Đẳng',
                'Đồng Hồ Cây ODO Pháp Cổ Vỏ Gỗ Mun Đúc Đồng',
                'Tượng Di Lặc Ngũ Phúc Gỗ Trắc Đỏ Đen Liền Khối',
                'Bộ Bàn Ăn Tròn Gỗ Hương Đá 8 Ghế Hoàng Gia Tân Cổ Điển',
                'Tủ Búp Phê (Buffet) Gỗ Cẩm Lai Thập Niên 1970 Phong Cách Retro',
                'Giường Ngủ Hoàng Gia Gỗ Gõ Đỏ Bọc Da Bò Ý',
                'Bộ Ghế Móc Mỏ 6 Món Gỗ Gụ Lối Tàu Cổ',
                'Tủ Rượu Tân Cổ Điển Gỗ Sồi Nga Kính Vát Kim Cương',
                'Đèn Chùm Đồng Cổ Điển 12 Tay Chao Đá Tự Nhiên',
                'Bộ Trường Kỷ Gỗ Gụ Lào Cổ Đồ Đục Tay',
                'Sập Gụ Khảm Ốc Đỏ Singapore Tích Đông Bích',
                'Tủ Chè Gỗ Gụ Cánh Cong Khảm Tam Quốc',
                'Bộ Bàn Ăn 8 Ghế Louis Hoàng Gia Gỗ Hương Đá',
                'Giường Long Sàng Gỗ Gụ Khảm Ốc Xà Cừ',
                'Đồng Hồ Cây Gỗ Hương Đá Máy Cơ Đức Cổ',
                'Tượng Phật Di Lặc Ngũ Phúc Gỗ Hương Ta Nguyên Khối',
                'Bộ Bàn Ghế Minh Quốc Đào Chim Gỗ Hương Lào',
                'Bộ Hoành Phi Câu Đối Gỗ Gụ Sơn Son Thếp Vàng',
                'Bàn Phấn Cổ Điển Gỗ Gõ Đỏ Chạm Hoa Hồng'
            ];
            $allCurrentProducts = $db->getList("SELECT id_sanpham, ten_sanpham, hinh_anh FROM sanpham");
            foreach ($allCurrentProducts as $cp) {
                $imgName = trim($cp['hinh_anh'] ?? '');
                $tenSp = trim($cp['ten_sanpham'] ?? '');
                $imgPath = $dstDir . '/' . $imgName;
                if (
                    $imgName === '' ||
                    in_array($imgName, $placeholderSamples, true) ||
                    in_array($tenSp, $placeholderNames, true) ||
                    !file_exists($imgPath)
                ) {
                    $delId = (int)$cp['id_sanpham'];
                    try {
                        $oldAucs = $db->getListP("SELECT id_daugia FROM phien_daugia WHERE id_sanpham = :id", [':id' => $delId]);
                        foreach ($oldAucs as $oa) {
                            $db->execP("DELETE FROM lichsu_daugia WHERE id_daugia = :id_dg", [':id_dg' => $oa['id_daugia']]);
                        }
                        $db->execP("DELETE FROM phien_daugia WHERE id_sanpham = :id", [':id' => $delId]);
                    } catch (Throwable $e) {}
                    try {
                        $db->execP("DELETE FROM chitiet_hoadon WHERE id_sanpham = :id", [':id' => $delId]);
                    } catch (Throwable $e) {}
                    try {
                        $db->execP("DELETE FROM sanpham WHERE id_sanpham = :id", [':id' => $delId]);
                    } catch (Throwable $e) {}
                }
            }
            // Dọn các phiên đấu giá mồ côi (sản phẩm đã bị xóa)
            try {
                $db->exec("DELETE FROM phien_daugia WHERE id_sanpham NOT IN (SELECT id_sanpham FROM sanpham)");
                $db->exec("DELETE FROM lichsu_daugia WHERE id_daugia NOT IN (SELECT id_daugia FROM phien_daugia)");
            } catch (Throwable $e) {}

            // 3. Danh sách 14 sản phẩm đồ gỗ cổ từ dự án Front-End & Back-End
            $nodeProducts = [
                [
                    'ten_sanpham' => 'Bàn Ghế Trường Kỷ Đại – Tích Cổ Đồ (Gỗ Gụ Ta Quảng Bình Đục Kênh Bong)',
                    'id_loai' => 1,
                    'gia_ban' => 34000000,
                    'gia_khoi_diem' => 35000000,
                    'hinh_anh' => 'truong_ky_co_do_main.jpg',
                    'hinh_anh_phu' => json_encode(['truong_ky_co_do_main.jpg', 'truong_ky_co_do_xuong.jpg', 'truong_ky_co_do_doan.jpg', 'truong_ky_co_do_tua.jpg', 'truong_ky_co_do_ban.jpg', 'truong_ky_co_do_chan.jpg', 'thumb_7.jpg', 'thumb_8.jpg']),
                    'video_url' => '',
                    'video_cover' => 'video_cover_truong_ky.jpg',
                    'chat_lieu' => 'Gỗ Gụ Ta Quảng Bình',
                    'tinh_trang' => 'Nguyên bản trên 50 năm, đục kênh bong 3D sống động',
                    'kich_thuoc' => 'Đoản ghế: 2m – 68cm / Bàn: Rộng 75 cm x Cao 80 cm x Dài 150 cm',
                    'xuat_xu' => 'Cố Đô Huế / Làng nghề Hải Minh',
                    'mo_ta' => 'Bộ trường kỷ đại – tích cổ đồ đục chạm thủ công kinh điển. Kích thước đại to cao, kết hợp hoàn hảo giữa phong cách móc mỏ và con tiện, lô tựa ghế đục tích "cổ đồ" mang ý nghĩa an lạc, thịnh vượng. Gỗ gụ ta Quảng Bình sấy kiệt, chân ghế vuông 12cm đục dắt hoa văn sắc nét.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 894
                ],
                [
                    'ten_sanpham' => 'Bàn Ghế Trường Kỷ Gỗ Gụ Vân – Hàng Đại 2m37',
                    'id_loai' => 1,
                    'gia_ban' => 38000000,
                    'gia_khoi_diem' => 28000000,
                    'hinh_anh' => 'prod_1_ban_ghe_truong_ky_go_gu.jpg',
                    'hinh_anh_phu' => json_encode(['prod_1_ban_ghe_truong_ky_go_gu.jpg', 'gallery_1_2.jpg', 'gallery_1_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Vân Quảng Bình Tuyển Chọn',
                    'tinh_trang' => 'Mới 100% tại xưởng làng nghề Hải Minh, vân gỗ đanh chắc',
                    'kich_thuoc' => 'Đoản ghế: 2m37 x 65cm | Bàn: 1m37 x 65cm | Chân 13 chỉ vai 18cm dày 13cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Bộ bàn ghế trường kỷ gỗ gụ vân hàng đại 2m37 gồm 3 món (2 đoản dài + 1 bàn đại). Sản phẩm là một trong những mẫu trường kỷ to đại bề thế nhất hiện nay, đục chạm hoa văn móc mỏ kết hợp con tiện lối cổ, gỗ sấy khô kiệt không cong vênh nứt nẻ.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 521
                ],
                [
                    'ten_sanpham' => 'Bộ Bàn Ghế Trường Kỷ Ngũ Sơn Khảm Ốc Gỗ Gụ Mật',
                    'id_loai' => 1,
                    'gia_ban' => 52000000,
                    'gia_khoi_diem' => 36000000,
                    'hinh_anh' => 'prod_2_truong_ky_ngu_son_can_oc.jpg',
                    'hinh_anh_phu' => json_encode(['prod_2_truong_ky_ngu_son_can_oc.jpg', 'gallery_2_2.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Mật Liền Khối, Ốc Singapore Cực Phẩm',
                    'tinh_trang' => 'Nghệ nhân Hải Minh cẩn ốc thủ công tinh xảo, mới 100%',
                    'kich_thuoc' => 'Đoản ghế: 2m05 x 62cm | Bàn: 1m35 x 65cm | Đôn kẹp: 50cm x 40cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Trường kỷ ngũ sơn cẩn ốc xà cừ đỏ lửa liên ba tích cổ. Từng đường khảm ốc sắc sảo phát quang ngũ sắc rực rỡ, gỗ gụ mật già đanh chắc chắn bền đẹp hàng trăm năm.',
                    'so_luong_ton' => 1,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 484
                ],
                [
                    'ten_sanpham' => 'Tủ Bày Đồ Dáng Cá Gỗ Gụ Sang Trọng',
                    'id_loai' => 2,
                    'gia_ban' => 24000000,
                    'gia_khoi_diem' => 18000000,
                    'hinh_anh' => 'prod_3_tu_bay_do_ca.jpg',
                    'hinh_anh_phu' => json_encode(['prod_3_tu_bay_do_ca.jpg', 'gallery_3_2.jpg', 'gallery_3_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Ta Quảng Bình & Kính Lọng Hoa Văn',
                    'tinh_trang' => 'Mới 100% tại xưởng, vecni trần bóng mờ tự nhiên',
                    'kich_thuoc' => 'Cao 2m10 x Rộng 1m20 x Sâu 40cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Mẫu tủ bày đồ dáng cá cách điệu uốn lượn sang trọng, thiết kế nhiều ngăn đợt kính lọng hoa văn nghệ thuật, thích hợp để trưng bày bình rượu quý, cổ vật gốm sứ và đồ phong thủy quý giá.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 340
                ],
                [
                    'ten_sanpham' => 'Tủ Chè Cổ Gỗ Gụ Tích Sen Vịt Cánh Khảm Ốc',
                    'id_loai' => 2,
                    'gia_ban' => 28000000,
                    'gia_khoi_diem' => 20000000,
                    'hinh_anh' => 'prod_4_tu_che_sen_vit.jpg',
                    'hinh_anh_phu' => json_encode(['prod_4_tu_che_sen_vit.jpg', 'gallery_4_2.jpg', 'gallery_4_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Mật & Ốc Khảm Xà Cừ Nhập Khẩu',
                    'tinh_trang' => 'Chế tác thủ công làng nghề Hải Minh, hoàn thiện kỹ',
                    'kich_thuoc' => 'Dài 1m85 x Sâu 52cm x Cao 73cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Mẫu tủ chè cổ truyền tích sen vịt với đôi cánh cẩn ốc liên ba, lèo và bệ đục chạm hoa sen chim vịt kênh bong sống động mang lại phong thủy an khang thịnh vượng cho gian thờ và phòng khách.',
                    'so_luong_ton' => 1,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 410
                ],
                [
                    'ten_sanpham' => 'Giường Ba Thành Gỗ Trắc Quý Hiếm Đẳng Cấp',
                    'id_loai' => 4,
                    'gia_ban' => 68000000,
                    'gia_khoi_diem' => 45000000,
                    'hinh_anh' => 'prod_5_giuong_ba_thanh_go_trac.jpg',
                    'hinh_anh_phu' => json_encode(['prod_5_giuong_ba_thanh_go_trac.jpg', 'gallery_5_2.jpg', 'gallery_5_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Trắc Đỏ Đen Tự Nhiên Cực Quý',
                    'tinh_trang' => 'Gỗ trắc nguyên khối tuyển vân, lên ten bóng mịn tự nhiên',
                    'kich_thuoc' => 'Rộng 1m80 x Dài 2m20 x Cao thành 1m15',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Mẫu giường ba thành gỗ trắc siêu chất, đẳng cấp thượng lưu. Từng nan giường và ba thành bao quanh được ghép mộng kín khít, chạm trổ hoa văn chữ vạn và dơi ngậm đồng tiền chiêu tài lộc.',
                    'so_luong_ton' => 1,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 650
                ],
                [
                    'ten_sanpham' => 'Bàn Trang Điểm Tân Cổ Điển Gỗ Gụ Gương Bỉ',
                    'id_loai' => 4,
                    'gia_ban' => 18500000,
                    'gia_khoi_diem' => 0,
                    'hinh_anh' => 'prod_6_ban_trang_diem_go_gu.jpg',
                    'hinh_anh_phu' => json_encode(['prod_6_ban_trang_diem_go_gu.jpg', 'gallery_6_2.jpg', 'gallery_6_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Ta, Gương Bỉ Tráng Bạc Cao Cấp',
                    'tinh_trang' => 'Mới 100%, thiết kế tao nhã thanh lịch',
                    'kich_thuoc' => 'Rộng 1m10 x Sâu 50cm x Cao 1m65 (cả gương)',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Mẫu bàn trang điểm gỗ gụ phong cách cổ điển, tích hợp gương vòm viền hoa hồng chạm tay và hệ thống ngăn kéo trượt êm ái, mang đến vẻ đẹp quý phái cho không gian phòng ngủ.',
                    'so_luong_ton' => 3,
                    'loai_hinh' => 0,
                    'noi_bat' => 1,
                    'luot_xem' => 292
                ],
                [
                    'ten_sanpham' => 'Đồng Hồ Cây Gỗ Gụ DH02 Máy Cơ Nhập Đức',
                    'id_loai' => 5,
                    'gia_ban' => 26000000,
                    'gia_khoi_diem' => 19000000,
                    'hinh_anh' => 'prod_7_dong_ho_cay_go_gu_dh02.jpg',
                    'hinh_anh_phu' => json_encode(['prod_7_dong_ho_cay_go_gu_dh02.jpg', 'gallery_7_2.jpg', 'gallery_7_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Vỏ Gỗ Gụ Điêu Khắc & Bộ Máy Cơ Nhập Đức',
                    'tinh_trang' => 'Máy cơ Đức 3 tạ xích chuẩn xác, chuông ngân vang bính boong',
                    'kich_thuoc' => 'Cao 2m30 x Rộng 85cm x Sâu 45cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Đồng hồ cây dáng quý tộc cổ điển DH02, vỏ gỗ gụ đục chạm hoa lá tây bề thế. Bộ máy cơ nhập khẩu từ Đức chạy tạ kéo bền bỉ, âm thanh bính boong 15 phút một lần trầm hùng sang trọng.',
                    'so_luong_ton' => 1,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 380
                ],
                [
                    'ten_sanpham' => 'Đồng Hồ Cây Gỗ Gụ Cổ Điển Hợp Phong Thủy',
                    'id_loai' => 5,
                    'gia_ban' => 22000000,
                    'gia_khoi_diem' => 0,
                    'hinh_anh' => 'prod_8_dong_ho_cay_go_gu.jpg',
                    'hinh_anh_phu' => json_encode(['prod_8_dong_ho_cay_go_gu.jpg', 'gallery_8_2.jpg', 'gallery_8_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Vân Tự Nhiên & Đồng Thau Mạ Vàng',
                    'tinh_trang' => 'Máy chuẩn xác, quả lắc chạm hoa văn phong thủy đại cát',
                    'kich_thuoc' => 'Cao 2m15 x Rộng 75cm x Sâu 40cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Mẫu đồng hồ cây gỗ gụ được nhiều gia chủ lựa chọn bởi kiểu dáng thanh thoát trang nhã. Phần máy cơ chuẩn xác kết hợp quả lắc đồng hoa văn phong thủy mang lại sinh khí và tài lộc.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 0,
                    'noi_bat' => 1,
                    'luot_xem' => 262
                ],
                [
                    'ten_sanpham' => 'Bộ Bàn Ghế Ăn Nguyên Khối Gỗ Gõ Đỏ 8 Ghế Hoàng Gia',
                    'id_loai' => 3,
                    'gia_ban' => 45000000,
                    'gia_khoi_diem' => 32000000,
                    'hinh_anh' => 'prod_9_ban_ghe_an_nguyen_khoi.jpg',
                    'hinh_anh_phu' => json_encode(['prod_9_ban_ghe_an_nguyen_khoi.jpg', 'gallery_9_2.jpg', 'gallery_9_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gõ Đỏ Pachy Liền Khối Tuyển Chọn',
                    'tinh_trang' => 'Mặt bàn nguyên tấm dày dặn, sơn PU bóng mờ chống trầy',
                    'kich_thuoc' => 'Mặt bàn nguyên tấm dài 2m40 x rộng 90cm x dày 10cm, 8 ghế Louis',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Bộ bàn ghế ăn nguyên khối gỗ gõ đỏ 8 ghế cực kỳ bề thế và đẳng cấp. Mặt bàn nguyên khối phẳng phiu vân gỗ cuộn sóng tự nhiên, kết hợp dàn ghế hoàng gia lưng tựa hoa lá tây tạo nên không gian phòng ăn vương giả.',
                    'so_luong_ton' => 1,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 594
                ],
                [
                    'ten_sanpham' => 'Bộ Bàn Ghế Ăn Louis Kiểu Pháp Tân Cổ Điển Sang Trọng',
                    'id_loai' => 3,
                    'gia_ban' => 32000000,
                    'gia_khoi_diem' => 0,
                    'hinh_anh' => 'prod_10_bo_ban_an_kieu_dang_luois_phap.jpg',
                    'hinh_anh_phu' => json_encode(['prod_10_bo_ban_an_kieu_dang_luois_phap.jpg', 'gallery_10_2.jpg', 'gallery_10_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Tự Nhiên Cao Cấp, Đệm Nỉ Sang Trọng',
                    'tinh_trang' => 'Mới 100%, phong cách quý tộc Pháp sang trọng',
                    'kich_thuoc' => 'Bàn dài 1m80 x rộng 90cm x cao 78cm, 6 ghế tựa uốn lượn',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Mẫu bàn ghế ăn Louis kiểu Pháp với những đường cong mềm mại thanh tao, đệm mút êm ái đàn hồi cao bọc nỉ hoa văn cổ điển, đem đến trải nghiệm ẩm thực đẳng cấp và thư thái.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 0,
                    'noi_bat' => 1,
                    'luot_xem' => 310
                ],
                [
                    'ten_sanpham' => 'Tranh Khảm Ốc Thuận Buồm Xuôi Gió Gỗ Gụ',
                    'id_loai' => 6,
                    'gia_ban' => 18500000,
                    'gia_khoi_diem' => 12000000,
                    'hinh_anh' => 'prod_11_tranh_thuan_buom_xuoi_gio.jpg',
                    'hinh_anh_phu' => json_encode(['prod_11_tranh_thuan_buom_xuoi_gio.jpg', 'gallery_11_2.jpg', 'gallery_11_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Mật, Cẩn Ốc Đỏ Singapore Ngũ Sắc',
                    'tinh_trang' => 'Khảm tay thủ công kênh bong sắc nét, mới 100%',
                    'kich_thuoc' => 'Dài 1m60 x Cao 80cm x Dày khung 5cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Bức tranh khảm ốc Thuận Buồm Xuôi Gió tái hiện hình tượng con thuyền lướt sóng ra khơi chở đầy tài lộc. Chất ốc đỏ lửa Singapore cẩn trên nền gỗ gụ đen bóng lấp lánh sang trọng, mang lại công danh sự nghiệp hanh thông.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 432
                ],
                [
                    'ten_sanpham' => 'Bộ Tranh Tứ Quý Khảm Ốc Xà Cừ Tùng Cúc Trúc Mai (Mã 6712)',
                    'id_loai' => 6,
                    'gia_ban' => 21000000,
                    'gia_khoi_diem' => 0,
                    'hinh_anh' => 'prod_12_tranh_tu_quy_kham.jpg',
                    'hinh_anh_phu' => json_encode(['prod_12_tranh_tu_quy_kham.jpg', 'gallery_12_2.jpg', 'gallery_12_3.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Gụ Mật Liền Khối, Ốc Khảm Nhập Khẩu',
                    'tinh_trang' => 'Khảm xà cừ thủ công tinh xảo, mới 100%',
                    'kich_thuoc' => 'Bộ 4 bức: Mỗi bức Cao 1m20 x Rộng 35cm',
                    'xuat_xu' => 'Làng nghề Hải Minh - Nam Định',
                    'mo_ta' => 'Bộ tranh Tứ Quý Tùng Cúc Trúc Mai đại diện cho bốn mùa Xuân Hạ Thu Đông mưa thuận gió hòa, ấm no hạnh phúc. Từng chi tiết cành hoa, chim chóc được chạm khắc cẩn ốc xà cừ tỉ mỉ từng milimet.',
                    'so_luong_ton' => 2,
                    'loai_hinh' => 0,
                    'noi_bat' => 1,
                    'luot_xem' => 378
                ],
                [
                    'ten_sanpham' => 'Tượng Phật Di Lặc Gỗ Cẩm Lai Tự Nhiên Liền Khối',
                    'id_loai' => 6,
                    'gia_ban' => 15500000,
                    'gia_khoi_diem' => 10000000,
                    'hinh_anh' => 'prod_13_tuong_di_lac_go_cam_lai.jpg',
                    'hinh_anh_phu' => json_encode(['prod_13_tuong_di_lac_go_cam_lai.jpg']),
                    'video_url' => '',
                    'video_cover' => '',
                    'chat_lieu' => 'Gỗ Cẩm Lai Quý Hiếm Liền Khối',
                    'tinh_trang' => 'Gỗ cẩm lai vân chỉ sắc nét, đục tạc thủ công sắc sảo',
                    'kich_thuoc' => 'Cao 75cm x Ngang 55cm x Sâu 40cm',
                    'xuat_xu' => 'TP. Hồ Chí Minh',
                    'mo_ta' => 'Tác phẩm tượng Phật Di Lặc cười tươi hoan hỷ ngồi gốc tùng đại thụ, tay cầm thỏi vàng và bao tiền tài lộc. Chất gỗ Cẩm Lai nguyên khối vân mây tuyệt đẹp, toát lên năng lượng an lành, cát tường như ý cho ngôi nhà.',
                    'so_luong_ton' => 1,
                    'loai_hinh' => 2,
                    'noi_bat' => 1,
                    'luot_xem' => 500
                ]
            ];

            $insertedProductIds = [];
            foreach ($nodeProducts as $p) {
                $exists = $db->getInstanceP(
                    "SELECT id_sanpham, hinh_anh_phu FROM sanpham WHERE hinh_anh = :img OR ten_sanpham = :ten LIMIT 1",
                    [':img' => $p['hinh_anh'], ':ten' => $p['ten_sanpham']]
                );
                if (!$exists) {
                    $db->execP(
                        "INSERT INTO sanpham (ten_sanpham, id_loai, gia_ban, gia_khoi_diem, hinh_anh, hinh_anh_phu, video_url, video_cover, chat_lieu, tinh_trang, kich_thuoc, xuat_xu, mo_ta, so_luong_ton, loai_hinh, noi_bat, luot_xem, ngay_them)
                         VALUES (:ten, :id_loai, :gia_ban, :gia_kd, :img, :img_phu, :v_url, :v_cover, :cl, :tt, :kt, :xx, :mota, :sl, :lh, :nb, :lx, NOW())",
                        [
                            ':ten' => $p['ten_sanpham'],
                            ':id_loai' => $p['id_loai'],
                            ':gia_ban' => $p['gia_ban'],
                            ':gia_kd' => $p['gia_khoi_diem'],
                            ':img' => $p['hinh_anh'],
                            ':img_phu' => $p['hinh_anh_phu'],
                            ':v_url' => $p['video_url'],
                            ':v_cover' => $p['video_cover'],
                            ':cl' => $p['chat_lieu'],
                            ':tt' => $p['tinh_trang'],
                            ':kt' => $p['kich_thuoc'],
                            ':xx' => $p['xuat_xu'],
                            ':mota' => $p['mo_ta'],
                            ':sl' => $p['so_luong_ton'],
                            ':lh' => $p['loai_hinh'],
                            ':nb' => $p['noi_bat'],
                            ':lx' => $p['luot_xem']
                        ]
                    );
                    $insertedProductIds[$p['hinh_anh']] = (int)$db->getLastInsertId();
                } else {
                    $insertedProductIds[$p['hinh_anh']] = (int)$exists['id_sanpham'];
                    if (empty($exists['hinh_anh_phu'])) {
                        $db->execP(
                            "UPDATE sanpham SET hinh_anh_phu = :img_phu WHERE id_sanpham = :id",
                            [':img_phu' => $p['hinh_anh_phu'], ':id' => $exists['id_sanpham']]
                        );
                    }
                }
            }

            // 4. Đồng bộ các phiên đấu giá tương ứng cho các sản phẩm mới (nếu chưa có phiên đấu giá cho sản phẩm đó)
            $nodeAuctions = [
                [
                    'img' => 'truong_ky_co_do_main.jpg',
                    'gia_kd' => 35000000,
                    'buoc_gia' => 1000000,
                    'gia_ht' => 38000000,
                    'gia_mn' => 48000000,
                    'end_days' => 2,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 2, 'gia' => 36000000, 'note' => 'Mở hàng bộ trường kỷ đại tích cổ đồ'],
                        ['id_kh' => 3, 'gia' => 37000000, 'note' => 'Gỗ gụ ta Quảng Bình đục rất đẹp'],
                        ['id_kh' => 4, 'gia' => 38000000, 'note' => 'Theo thêm 1 bước giá']
                    ]
                ],
                [
                    'img' => 'prod_1_ban_ghe_truong_ky_go_gu.jpg',
                    'gia_kd' => 28000000,
                    'buoc_gia' => 1000000,
                    'gia_ht' => 31000000,
                    'gia_mn' => 42000000,
                    'end_days' => 3,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 2, 'gia' => 29000000, 'note' => 'Đấu giá mở màn'],
                        ['id_kh' => 3, 'gia' => 30000000, 'note' => 'Theo 1 bước giá'],
                        ['id_kh' => 4, 'gia' => 31000000, 'note' => 'Sưu tầm bộ trường kỷ đẹp']
                    ]
                ],
                [
                    'img' => 'prod_2_truong_ky_ngu_son_can_oc.jpg',
                    'gia_kd' => 36000000,
                    'buoc_gia' => 1000000,
                    'gia_ht' => 40000000,
                    'gia_mn' => 54000000,
                    'end_days' => -1,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 3, 'gia' => 37000000, 'note' => 'Khảm ốc đỏ lửa rất quý'],
                        ['id_kh' => 4, 'gia' => 39000000, 'note' => 'Theo sát phiên đấu giá'],
                        ['id_kh' => 2, 'gia' => 40000000, 'note' => 'Chốt giá dẫn đầu Top 1']
                    ]
                ],
                [
                    'img' => 'prod_5_giuong_ba_thanh_go_trac.jpg',
                    'gia_kd' => 45000000,
                    'buoc_gia' => 2000000,
                    'gia_ht' => 51000000,
                    'gia_mn' => 72000000,
                    'end_days' => 2,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 4, 'gia' => 47000000, 'note' => 'Đặt giá sớm'],
                        ['id_kh' => 2, 'gia' => 49000000, 'note' => 'Cạnh tranh giường ba thành gỗ trắc'],
                        ['id_kh' => 3, 'gia' => 51000000, 'note' => 'Giá quyết tâm']
                    ]
                ],
                [
                    'img' => 'prod_7_dong_ho_cay_go_gu_dh02.jpg',
                    'gia_kd' => 19000000,
                    'buoc_gia' => 500000,
                    'gia_ht' => 20500000,
                    'gia_mn' => 29000000,
                    'end_days' => 4,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 2, 'gia' => 19500000, 'note' => 'Thích máy cơ Đức'],
                        ['id_kh' => 4, 'gia' => 20000000, 'note' => 'Trả thêm'],
                        ['id_kh' => 3, 'gia' => 20500000, 'note' => 'Treo biệt thự']
                    ]
                ],
                [
                    'img' => 'prod_13_tuong_di_lac_go_cam_lai.jpg',
                    'gia_kd' => 10000000,
                    'buoc_gia' => 500000,
                    'gia_ht' => 11500000,
                    'gia_mn' => 17000000,
                    'end_days' => 5,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 3, 'gia' => 10500000, 'note' => 'Mở giá tượng Di Lặc cẩm lai'],
                        ['id_kh' => 4, 'gia' => 11000000, 'note' => 'Thích vân gỗ cẩm lai'],
                        ['id_kh' => 2, 'gia' => 11500000, 'note' => 'Đặt giá dẫn đầu']
                    ]
                ],
                [
                    'img' => 'prod_11_tranh_thuan_buom_xuoi_gio.jpg',
                    'gia_kd' => 12000000,
                    'buoc_gia' => 500000,
                    'gia_ht' => 13500000,
                    'gia_mn' => 19000000,
                    'end_days' => 2,
                    'trang_thai' => 1,
                    'bids' => [
                        ['id_kh' => 2, 'gia' => 12500000, 'note' => 'Mở sàn tranh Thuận Buồm Xuôi Gió'],
                        ['id_kh' => 3, 'gia' => 13000000, 'note' => 'Cẩn ốc đỏ lửa rất đẹp'],
                        ['id_kh' => 4, 'gia' => 13500000, 'note' => 'Theo tiếp bước giá']
                    ]
                ]
            ];

            foreach ($nodeAuctions as $na) {
                $id_sp = $insertedProductIds[$na['img']] ?? 0;
                if ($id_sp <= 0) continue;

                $aucExists = $db->getInstanceP("SELECT id_daugia FROM phien_daugia WHERE id_sanpham = :id_sp LIMIT 1", [':id_sp' => $id_sp]);
                if (!$aucExists) {
                    $days = (int)$na['end_days'];
                    $db->execP(
                        "INSERT INTO phien_daugia (id_sanpham, gia_khoi_diem, buoc_gia, gia_hien_tai, gia_mua_ngay, thoi_gian_bat_dau, thoi_gian_ket_thuc, trang_thai, ngay_tao)
                         VALUES (:id_sp, :kd, :bg, :ht, :mn, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL $days DAY), :tt, NOW())",
                        [
                            ':id_sp' => $id_sp,
                            ':kd' => $na['gia_kd'],
                            ':bg' => $na['buoc_gia'],
                            ':ht' => $na['gia_ht'],
                            ':mn' => $na['gia_mn'],
                            ':tt' => $na['trang_thai']
                        ]
                    );
                    $newAucId = (int)$db->getLastInsertId();
                    if ($newAucId > 0 && !empty($na['bids'])) {
                        foreach ($na['bids'] as $b) {
                            $db->execP(
                                "INSERT INTO lichsu_daugia (id_daugia, id_khachhang, gia_dat, ghi_chu, thoi_gian_dat)
                                 VALUES (:id_dg, :id_kh, :gia, :note, NOW())",
                                [
                                    ':id_dg' => $newAucId,
                                    ':id_kh' => $b['id_kh'],
                                    ':gia' => $b['gia'],
                                    ':note' => $b['note']
                                ]
                            );
                        }
                    }
                }
            }
        } catch (Exception $e) {
            // Bỏ qua nếu đang khởi tạo DB
        }
    }

    // Lấy tất cả sản phẩm
    public function getHangHoaAll() {
        $db = new connect();
        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   WHERE s.loai_hinh = 0 OR s.loai_hinh = 2
                   ORDER BY s.id_sanpham DESC";
        return $db->getList($select);
    }

    // Lấy sản phẩm mới nhất
    public function getHangHoaNew($limit = 8) {
        $db = new connect();
        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   ORDER BY s.id_sanpham DESC 
                   LIMIT " . intval($limit);
        return $db->getList($select);
    }

    // Lấy sản phẩm nổi bật
    public function getHangHoaNoiBat($limit = 8) {
        $db = new connect();
        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   WHERE s.noi_bat = 1 
                   ORDER BY s.id_sanpham DESC 
                   LIMIT " . intval($limit);
        return $db->getList($select);
    }

    // Lấy danh sách sản phẩm bán trực tiếp (loại hình 0 hoặc 2)
    public function getHangHoaDirect($start = 0, $limit = 9, $id_loai = 0, $sort = '', $price_range = '', $chat_lieu = '') {
        $db = new connect();
        $where = " WHERE (s.loai_hinh = 0 OR s.loai_hinh = 2) ";
        $params = [];

        if ($id_loai > 0) {
            $where .= " AND s.id_loai = :id_loai ";
            $params[':id_loai'] = $id_loai;
        }

        if (!empty($chat_lieu)) {
            $where .= " AND s.chat_lieu LIKE :chat_lieu ";
            $params[':chat_lieu'] = "%$chat_lieu%";
        }

        if (!empty($price_range)) {
            switch ($price_range) {
                case 'under_15m':
                    $where .= " AND s.gia_ban < 15000000 ";
                    break;
                case '15m_30m':
                    $where .= " AND s.gia_ban BETWEEN 15000000 AND 30000000 ";
                    break;
                case 'over_30m':
                    $where .= " AND s.gia_ban > 30000000 ";
                    break;
            }
        }

        $orderBy = " ORDER BY s.id_sanpham DESC ";
        if ($sort === 'price_asc') {
            $orderBy = " ORDER BY s.gia_ban ASC ";
        } elseif ($sort === 'price_desc') {
            $orderBy = " ORDER BY s.gia_ban DESC ";
        } elseif ($sort === 'view_desc') {
            $orderBy = " ORDER BY s.luot_xem DESC ";
        }

        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   $where $orderBy 
                   LIMIT " . intval($start) . ", " . intval($limit);

        return $db->getListP($select, $params);
    }

    // Đếm tổng số sản phẩm bán trực tiếp theo bộ lọc
    public function countHangHoaDirect($id_loai = 0, $price_range = '', $chat_lieu = '') {
        $db = new connect();
        $where = " WHERE (s.loai_hinh = 0 OR s.loai_hinh = 2) ";
        $params = [];

        if ($id_loai > 0) {
            $where .= " AND s.id_loai = :id_loai ";
            $params[':id_loai'] = $id_loai;
        }

        if (!empty($chat_lieu)) {
            $where .= " AND s.chat_lieu LIKE :chat_lieu ";
            $params[':chat_lieu'] = "%$chat_lieu%";
        }

        if (!empty($price_range)) {
            switch ($price_range) {
                case 'under_15m':
                    $where .= " AND s.gia_ban < 15000000 ";
                    break;
                case '15m_30m':
                    $where .= " AND s.gia_ban BETWEEN 15000000 AND 30000000 ";
                    break;
                case 'over_30m':
                    $where .= " AND s.gia_ban > 30000000 ";
                    break;
            }
        }

        $select = "SELECT COUNT(*) as total FROM sanpham s $where";
        $row = $db->getInstanceP($select, $params);
        return $row['total'] ?? 0;
    }

    // Lấy chi tiết 1 sản phẩm
    public function getHangHoaDetail($id) {
        $db = new connect();
        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   WHERE s.id_sanpham = :id";
        return $db->getInstanceP($select, [':id' => $id]);
    }

    // Lấy sản phẩm cùng loại
    public function getHangHoaCungLoai($id_loai, $id_current, $limit = 4) {
        $db = new connect();
        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   WHERE s.id_loai = :id_loai AND s.id_sanpham != :id_current 
                   ORDER BY s.id_sanpham DESC 
                   LIMIT " . intval($limit);
        return $db->getListP($select, [':id_loai' => $id_loai, ':id_current' => $id_current]);
    }

    // Tìm kiếm sản phẩm nâng cao
    public function searchHangHoa($keyword, $id_loai = 0, $start = 0, $limit = 9) {
        $db = new connect();
        $where = " WHERE (s.ten_sanpham LIKE :kw OR s.mo_ta LIKE :kw OR s.chat_lieu LIKE :kw OR s.xuat_xu LIKE :kw) ";
        $params = [':kw' => "%$keyword%"];

        if ($id_loai > 0) {
            $where .= " AND s.id_loai = :id_loai ";
            $params[':id_loai'] = $id_loai;
        }

        $select = "SELECT s.*, l.ten_loai 
                   FROM sanpham s 
                   JOIN loai_sanpham l ON s.id_loai = l.id_loai 
                   $where 
                   ORDER BY s.id_sanpham DESC 
                   LIMIT " . intval($start) . ", " . intval($limit);

        return $db->getListP($select, $params);
    }

    public function countSearchHangHoa($keyword, $id_loai = 0) {
        $db = new connect();
        $where = " WHERE (s.ten_sanpham LIKE :kw OR s.mo_ta LIKE :kw OR s.chat_lieu LIKE :kw OR s.xuat_xu LIKE :kw) ";
        $params = [':kw' => "%$keyword%"];

        if ($id_loai > 0) {
            $where .= " AND s.id_loai = :id_loai ";
            $params[':id_loai'] = $id_loai;
        }

        $select = "SELECT COUNT(*) as total FROM sanpham s $where";
        $row = $db->getInstanceP($select, $params);
        return $row['total'] ?? 0;
    }

    // Tăng lượt xem sản phẩm
    public function tangLuotXem($id) {
        $db = new connect();
        $update = "UPDATE sanpham SET luot_xem = luot_xem + 1 WHERE id_sanpham = :id";
        return $db->execP($update, [':id' => $id]);
    }
}
?>
