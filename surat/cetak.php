<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role(['siswa','tu','admin','pejabat']);

$id = (int)($_GET['id'] ?? 0);
$query = $pdo->prepare("SELECT p.*,u.nama,u.nis,u.kelas,j.nama_surat,n.nomor_lengkap,n.tanggal_terbit FROM pengajuan_surat p JOIN users u ON u.id=p.user_id JOIN jenis_surat j ON j.id=p.jenis_surat_id LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id WHERE p.id=? AND p.status IN ('disetujui','selesai')");
$query->execute([$id]);
$letter = $query->fetch();
if (!$letter) {
    http_response_code(404);
    exit('Surat belum tersedia atau tidak ditemukan.');
}
if ($_SESSION['user']['role'] === 'siswa' && (int)$letter['user_id'] !== (int)$_SESSION['user']['id']) {
    http_response_code(403);
    exit('Akses ditolak.');
}

require_once __DIR__.'/template.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= h($letter['nama_surat']) ?></title>
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3 no-print">
        <a href="../index.php" class="btn btn-light">&larr; Kembali</a>
        <div class="d-flex gap-2">
            <a href="download.php?id=<?= $id ?>" class="btn btn-success">Unduh PDF</a>
            <button onclick="window.print()" class="btn btn-primary">Cetak Surat</button>
        </div>
    </div>
    <?= suratTemplateHtml($letter) ?>
</div>
</body>
</html>
