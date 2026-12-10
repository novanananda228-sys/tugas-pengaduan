<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_login();
$id=(int)($_GET['id']??0);$q=$pdo->prepare("SELECT user_id,lampiran FROM pengajuan_surat WHERE id=?");$q->execute([$id]);$r=$q->fetch();if(!$r||!$r['lampiran']){http_response_code(404);exit('File tidak ditemukan.');}
if($_SESSION['user']['role']==='siswa' && $r['user_id']!=$_SESSION['user']['id']){http_response_code(403);exit('Akses ditolak.');}
$path=__DIR__.'/uploads/dokumen/'.basename($r['lampiran']);if(!is_file($path)){http_response_code(404);exit('File tidak tersedia.');}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);if(!in_array($mime,['application/pdf','image/jpeg','image/png'],true)){http_response_code(403);exit('Tipe file tidak diizinkan.');}
header('Content-Type: '.$mime);header('Content-Disposition: inline; filename="dokumen-pengajuan"');header('X-Content-Type-Options: nosniff');readfile($path);
