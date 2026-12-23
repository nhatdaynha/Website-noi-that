<?php
// CONTROLLER ADMIN: daugia_detail.php (Chi tiết lượt bid của phiên)
$daugiaModel = new daugia();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?action=daugia');
    exit();
}

$phien = $daugiaModel->getPhienById($id);
if (!$phien) {
    echo '<div class="alert alert-danger">Phiên đấu giá không tồn tại! <a href="index.php?action=daugia">Quay lại</a></div>';
    return;
}

$lichsu = $daugiaModel->getLichSuPhien($id);

include __DIR__ . '/../View/daugia_detail.php';
?>
