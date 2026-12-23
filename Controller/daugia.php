<?php
// CONTROLLER: daugia.php (Sàn đấu giá trực tuyến & API Thông báo toàn cục)
$daugiaModel = new daugia();

// API: Kiểm tra thông báo đấu giá toàn sàn cho người dùng đang đăng nhập (Global Auction Notification)
if (isset($_GET['act']) && $_GET['act'] === 'api_notifications') {
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => true, 'events' => []]);
        exit();
    }

    $uid = (int)$_SESSION['user_id'];
    $sessions = $daugiaModel->getPhienDaThamGiaUser($uid);
    $events = [];

    foreach ($sessions as $s) {
        $id_dg = (int)$s['id_daugia'];
        $stt = (int)$s['trang_thai'];
        $claimant = (int)($s['id_nguoi_duoc_mua'] ?? 0);
        $loai = $s['loai_nguoi_mua'] ?? 'winner';
        $paid = ($s['trang_thai_tt'] ?? 'unpaid') === 'paid';

        if ($stt === 2 && $claimant === $uid && !$paid) {
            $price = (float)($s['gia_duoc_mua'] ?: $s['gia_hien_tai']);
            if ($loai === 'winner') {
                $events[] = [
                    'key' => "win_{$id_dg}_winner",
                    'type' => 'win',
                    'id_daugia' => $id_dg,
                    'title' => '🎉 Chúc mừng! Bạn đã thắng đấu giá (Hạng 1)',
                    'message' => "Bạn đã thắng phiên #DG-{$id_dg} ({$s['ten_sanpham']}) với mức giá " . number_format($price, 0, ',', '.') . " đ. Thời hạn thanh toán: 24 giờ.",
                    'url' => "index.php?action=hoadon&auction_id={$id_dg}"
                ];
            } elseif ($loai === 'runner_up') {
                $events[] = [
                    'key' => "claim_{$id_dg}_runner_up",
                    'type' => 'pass',
                    'id_daugia' => $id_dg,
                    'title' => '🥈 Bạn được chuyển quyền mua Á Quân (Hạng 2 - 12h)!',
                    'message' => "Phiên #DG-{$id_dg} ({$s['ten_sanpham']}) đã chuyển quyền mua cho bạn với GIÁ KHỞI ĐIỂM GỐC " . number_format($price, 0, ',', '.') . " đ trong 12 giờ!",
                    'url' => "index.php?action=hoadon&auction_id={$id_dg}"
                ];
            } elseif ($loai === 'third_place') {
                $events[] = [
                    'key' => "claim_{$id_dg}_third_place",
                    'type' => 'pass',
                    'id_daugia' => $id_dg,
                    'title' => '🥉 Bạn được chuyển quyền mua Hạng 3 (6h - Giá gốc)!',
                    'message' => "Phiên #DG-{$id_dg} ({$s['ten_sanpham']}) đã chuyển quyền mua cho bạn với GIÁ KHỞI ĐIỂM GỐC " . number_format($price, 0, ',', '.') . " đ trong 6 giờ!",
                    'url' => "index.php?action=hoadon&auction_id={$id_dg}"
                ];
            }
        } elseif ($stt === 1 && (int)$s['id_nguoi_dan_dau'] !== $uid) {
            $events[] = [
                'key' => "outbid_{$id_dg}_" . (int)$s['gia_hien_tai'],
                'type' => 'outbid',
                'id_daugia' => $id_dg,
                'title' => '⚠️ Đã có người trả giá cao hơn bạn!',
                'message' => "Phiên #DG-{$id_dg} ({$s['ten_sanpham']}) vừa lên mức " . number_format($s['gia_hien_tai'], 0, ',', '.') . " đ.",
                'url' => "index.php?action=daugiachitiet&id={$id_dg}"
            ];
        }
    }

    echo json_encode(['status' => true, 'events' => $events]);
    exit();
}

$loaiModel = new loaisanpham();
$categories = $loaiModel->getLoai();

$phantrangModel = new phantrang();

$status = isset($_GET['status']) ? trim($_GET['status']) : 'all';
$id_loai = isset($_GET['id_loai']) ? (int)$_GET['id_loai'] : 0;

$limit = 9;
$total_records = $daugiaModel->countPhienDauGia($status, $id_loai);
$total_pages = $phantrangModel->findPage($total_records, $limit);
$start = $phantrangModel->findStart($limit);
$current_page = (int)($_GET['page'] ?? 1);

$danhsach_daugia = $daugiaModel->getPhienDauGiaList($status, $id_loai, $start, $limit);

include 'View/daugia.php';
?>
