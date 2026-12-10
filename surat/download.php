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

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/template.php';

$options = new Dompdf\Options();
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf\Dompdf($options);
$html = '<!doctype html><html><head><meta charset="utf-8"></head><body>'.suratTemplateHtml($letter).'</body></html>';
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();

$safeName = preg_replace('/[^A-Za-z0-9_-]+/', '-', ($letter['nama_surat'].'-'.$letter['nis']));
$dompdf->stream($safeName.'.pdf', ['Attachment' => true]);
