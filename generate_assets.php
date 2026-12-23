<?php
// Script tạo ảnh đồ nội thất cổ sang trọng bằng GD Library
$target_dirs = [
    __DIR__ . '/Content/imagetourdien',
    __DIR__ . '/Admin2/Content/imagetourdien'
];

foreach ($target_dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$images = [
    'danhmuc_banghe.jpg' => ['title' => 'BAN GHE PHONG KHACH', 'sub' => 'Truong Ky - Moc Mo Xua', 'bg1' => [74, 38, 20], 'bg2' => [36, 18, 10], 'badge' => 'DANH MUC'],
    'danhmuc_tu.jpg' => ['title' => 'TU & KE GO CO', 'sub' => 'Tu Che Kham Oc - Bup Phe', 'bg1' => [88, 44, 25], 'bg2' => [44, 22, 12], 'badge' => 'DANH MUC'],
    'danhmuc_banan.jpg' => ['title' => 'BAN AN & BEP GO QUY', 'sub' => 'Go Huong - Go Do', 'bg1' => [100, 50, 30], 'bg2' => [50, 25, 15], 'badge' => 'DANH MUC'],
    'danhmuc_giuong.jpg' => ['title' => 'GIUONG NGU & SAP GU', 'sub' => 'Sap Mai Dieu - Ba Thanh', 'bg1' => [65, 30, 15], 'bg2' => [30, 15, 8], 'badge' => 'DANH MUC'],
    'danhmuc_dongho.jpg' => ['title' => 'DONG HO CO & DEN', 'sub' => 'ODO Phap - Den Dong Thau', 'bg1' => [55, 40, 25], 'bg2' => [25, 18, 10], 'badge' => 'DANH MUC'],
    'danhmuc_tuong.jpg' => ['title' => 'TUONG & TRANH PHONG THUY', 'sub' => 'Go Trac Do Den - Huong Xua', 'bg1' => [90, 35, 20], 'bg2' => [45, 18, 10], 'badge' => 'DANH MUC'],

    'truong_ky_kham_oc.jpg' => ['title' => 'TRUONG KY NGU SON CO', 'sub' => 'Go Gu Ta Kham Oc Singapore', 'bg1' => [50, 22, 10], 'bg2' => [20, 8, 4], 'badge' => 'DAU GIA LIVE'],
    'sap_gu_mai_dieu.jpg' => ['title' => 'SAP GU TU CHE MAI DIEU', 'sub' => 'Go Gu Mat Duc Kenh Bong', 'bg1' => [60, 28, 14], 'bg2' => [25, 10, 5], 'badge' => 'DAU GIA LIVE'],
    'dong_ho_odo.jpg' => ['title' => 'DONG HO CAY ODO PHAP', 'sub' => 'Vo Mun Soc - Chuong Ngan', 'bg1' => [40, 30, 20], 'bg2' => [18, 14, 10], 'badge' => 'DAU GIA LIVE'],
    'tuong_dilac_gotrac.jpg' => ['title' => 'TUONG DI LAC NGU PHUC', 'sub' => 'Go Trac Do Den Lien Khoi', 'bg1' => [75, 25, 15], 'bg2' => [35, 10, 5], 'badge' => 'DA CHOT THANG'],

    'ban_an_go_huong.jpg' => ['title' => 'BO BAN AN HOANG GIA', 'sub' => 'Go Huong Da 8 Ghe Tan Co Dien', 'bg1' => [85, 42, 22], 'bg2' => [40, 20, 10], 'badge' => 'MUA NGAY'],
    'tu_buffet_retro.jpg' => ['title' => 'TU BUP PHE RETRO 1970', 'sub' => 'Go Cam Lai Sai Gon Xua', 'bg1' => [70, 35, 18], 'bg2' => [32, 16, 8], 'badge' => 'MUA NGAY'],
    'giuong_hoang_gia.jpg' => ['title' => 'GIUONG HOANG GIA Y', 'sub' => 'Go Go Do Boc Da Bo Nhap', 'bg1' => [80, 45, 25], 'bg2' => [38, 20, 12], 'badge' => 'MUA NGAY'],
    'bo_moc_mo_gogu.jpg' => ['title' => 'BO GHE MOC MO CO', 'sub' => 'Go Gu Loi Tau 6 Mon', 'bg1' => [60, 30, 15], 'bg2' => [28, 14, 7], 'badge' => 'MUA NGAY'],
    'tu_ruou_tan_co_dien.jpg' => ['title' => 'TU RUOU TAN CO DIEN', 'sub' => 'Go Soi Kinh Vat Kim Cuong', 'bg1' => [95, 55, 30], 'bg2' => [45, 25, 12], 'badge' => 'MUA NGAY'],
    'den_chum_dong_co.jpg' => ['title' => 'DEN CHUM DONG 12 TAY', 'sub' => 'Dong Thau Chao Ngoc Cam Thach', 'bg1' => [65, 50, 20], 'bg2' => [30, 22, 10], 'badge' => 'MUA NGAY'],

    'banner_hero.jpg' => ['title' => 'SAN DAU GIA & BAN NOI THAT CO', 'sub' => 'Tinh Hoa Do Go Quy - Minh Bach - Gia Tri Vuot Thoi Gian', 'bg1' => [45, 20, 10], 'bg2' => [15, 6, 3], 'badge' => 'MOC CO VIET NAM'],
    'banner_daugia.jpg' => ['title' => 'PHIEN DAU GIA NOI THAT DAC BIET', 'sub' => 'Dat gia truc tiep realtime - Co hoi so huu ky vat', 'bg1' => [70, 25, 15], 'bg2' => [28, 10, 5], 'badge' => 'LIVE AUCTION'],
    'logo.png' => ['title' => 'MOC CO XUA', 'sub' => 'Antiques & Auctions', 'bg1' => [60, 25, 12], 'bg2' => [30, 12, 6], 'badge' => 'EST. 1986'],
    'default_avatar.jpg' => ['title' => 'NOI THAT GO XUA', 'sub' => 'Moc Co & Dau Gia', 'bg1' => [60, 30, 15], 'bg2' => [25, 12, 6], 'badge' => 'MOC CO']
];

foreach ($images as $filename => $info) {
    $width = ($filename === 'banner_hero.jpg' || $filename === 'banner_daugia.jpg') ? 1200 : (($filename === 'logo.png') ? 320 : 600);
    $height = ($filename === 'banner_hero.jpg' || $filename === 'banner_daugia.jpg') ? 450 : (($filename === 'logo.png') ? 100 : 450);

    $im = imagecreatetruecolor($width, $height);
    
    // Gradient nền gỗ
    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / $height;
        $r = (int)($info['bg1'][0] * (1 - $ratio) + $info['bg2'][0] * $ratio);
        $g = (int)($info['bg1'][1] * (1 - $ratio) + $info['bg2'][1] * $ratio);
        $b = (int)($info['bg1'][2] * (1 - $ratio) + $info['bg2'][2] * $ratio);
        $col = imagecolorallocate($im, $r, $g, $b);
        imageline($im, 0, $y, $width, $y, $col);
    }

    // Viền kim loại mạ vàng sang trọng
    $gold = imagecolorallocate($im, 212, 175, 55);
    $lightGold = imagecolorallocate($im, 255, 223, 128);
    $white = imagecolorallocate($im, 255, 255, 255);
    $goldSub = imagecolorallocate($im, 230, 195, 120);
    $badgeBg = imagecolorallocate($im, 180, 40, 30);
    $badgeText = imagecolorallocate($im, 255, 255, 255);

    // Khung họa tiết viền đôi cổ điển
    imagerectangle($im, 10, 10, $width - 11, $height - 11, $gold);
    imagerectangle($im, 14, 14, $width - 15, $height - 15, $lightGold);

    // Góc trang trí
    $cornerSize = 25;
    imagefilledrectangle($im, 8, 8, 8 + $cornerSize, 12, $lightGold);
    imagefilledrectangle($im, 8, 8, 12, 8 + $cornerSize, $lightGold);
    imagefilledrectangle($im, $width - 8 - $cornerSize, 8, $width - 8, 12, $lightGold);
    imagefilledrectangle($im, $width - 12, 8, $width - 8, 8 + $cornerSize, $lightGold);
    imagefilledrectangle($im, 8, $height - 12, 8 + $cornerSize, $height - 8, $lightGold);
    imagefilledrectangle($im, 8, $height - 8 - $cornerSize, 12, $height - 8, $lightGold);
    imagefilledrectangle($im, $width - 8 - $cornerSize, $height - 12, $width - 8, $height - 8, $lightGold);
    imagefilledrectangle($im, $width - 12, $height - 8 - $cornerSize, $width - 8, $height - 8, $lightGold);

    // Badge tag
    if (!empty($info['badge'])) {
        $badgeW = strlen($info['badge']) * 9 + 20;
        imagefilledrectangle($im, 25, 25, 25 + $badgeW, 52, $badgeBg);
        imagerectangle($im, 25, 25, 25 + $badgeW, 52, $lightGold);
        imagestring($im, 3, 35, 32, $info['badge'], $badgeText);
    }

    // Text Tiêu đề
    $title = $info['title'];
    $sub = $info['sub'];
    
    $titleLen = strlen($title);
    $titleX = max(30, (int)(($width - $titleLen * 9) / 2));
    $titleY = (int)($height / 2 - 25);
    imagestring($im, 5, $titleX, $titleY, $title, $lightGold);

    // Đường kẻ phân cách
    $lineW = min(300, $width - 100);
    $lineX1 = (int)(($width - $lineW) / 2);
    $lineX2 = $lineX1 + $lineW;
    imageline($im, $lineX1, $titleY + 25, $lineX2, $titleY + 25, $gold);

    // Text Phụ
    $subLen = strlen($sub);
    $subX = max(30, (int)(($width - $subLen * 7.5) / 2));
    imagestring($im, 4, $subX, $titleY + 35, $sub, $goldSub);

    // Lưu file vào cả 2 thư mục
    foreach ($target_dirs as $dir) {
        $filePath = $dir . '/' . $filename;
        if (str_ends_with($filename, '.png')) {
            imagepng($im, $filePath);
        } else {
            imagejpeg($im, $filePath, 90);
        }
    }

    imagedestroy($im);
}

echo "Ảnh đồ gỗ đã được làm mới sạch sẽ, không lỗi font!\n";
