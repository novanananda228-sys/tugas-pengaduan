<?php
require_once '../config/database.php';require_once '../includes/layout.php';require_role(['pejabat']);
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)($_POST['id']??0);$action=$_POST['action']??'';$note=trim($_POST['catatan']??'');
 $pdo->beginTransaction();$lockName=null;$lockAcquired=false;
 try{$q=$pdo->prepare("SELECT * FROM pengajuan_surat WHERE id=? AND status='menunggu_persetujuan' FOR UPDATE");$q->execute([$id]);$p=$q->fetch();if(!$p)throw new Exception('Pengajuan tidak tersedia.');
  if($action==='tolak'){if($note==='')throw new Exception('Alasan penolakan wajib diisi.');$new='ditolak';}
  elseif($action==='setuju'){
   $new='disetujui';
   // Idempotensi: jika proses persetujuan terulang, gunakan nomor yang sudah ada.
   $existing=$pdo->prepare("SELECT nomor_lengkap FROM nomor_surat WHERE pengajuan_id=? LIMIT 1");$existing->execute([$id]);
   if(!$existing->fetchColumn()){
   $year=(int)date('Y');
   $lock=$pdo->prepare("SELECT GET_LOCK(?,10)");
   $lockName='nomor_surat_'.$year;
   $lock->execute([$lockName]);$lockResult=(int)$lock->fetchColumn();
   if(!$lockResult)throw new Exception('Gagal mengunci penomoran surat.');
   $lockAcquired=true;
   $qnum=$pdo->prepare("SELECT COALESCE(MAX(nomor_urut),0)+1 FROM nomor_surat WHERE tahun=?");
   $qnum->execute([$year]);$num=(int)$qnum->fetchColumn();
   $roman=[1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'][ (int)date('n') ];
   $full=sprintf('421.3/%03d/SMK-PGRI2/%s/%d',$num,$roman,$year);
   $ni=$pdo->prepare("INSERT INTO nomor_surat(tahun,nomor_urut,nomor_lengkap,pengajuan_id,tanggal_terbit) VALUES(?,?,?,?,CURDATE())");
   $ni->execute([$year,$num,$full,$id]);
   }
  }
  else throw new Exception('Tindakan tidak valid.');
  $up=$pdo->prepare("UPDATE pengajuan_surat SET status=?,catatan_pejabat=?,updated_at=NOW() WHERE id=?");$up->execute([$new,$note,$id]);$his=$pdo->prepare("INSERT INTO riwayat_pengajuan(pengajuan_id,user_id,status_sebelumnya,status_baru,catatan) VALUES(?,?,?,?,?)");$his->execute([$id,$_SESSION['user']['id'],$p['status'],$new,$note]);$pdo->commit();
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$_SESSION['flash_error']=$e->getMessage();}
 finally{if($lockAcquired&&$lockName!==null)$pdo->prepare("SELECT RELEASE_LOCK(?)")->execute([$lockName]);}
 header('Location: persetujuan.php');exit;
}
$q=$pdo->query("SELECT p.*,u.nama,u.nis,u.kelas,j.nama_surat FROM pengajuan_surat p JOIN users u ON u.id=p.user_id JOIN jenis_surat j ON j.id=p.jenis_surat_id WHERE p.status='menunggu_persetujuan' ORDER BY p.id");$rows=$q->fetchAll();
page_header('Persetujuan Surat');if(!empty($_SESSION['flash_error'])){echo '<div class="alert alert-danger">'.h($_SESSION['flash_error']).'</div>';unset($_SESSION['flash_error']);}?>
<div class="row g-3"><?php foreach($rows as $r):?><div class="col-12"><div class="card p-4"><div class="d-flex justify-content-between flex-wrap"><h5 class="fw-bold"><?=h($r['nama_surat'])?></h5><span class="badge-status status-menunggu_persetujuan">Menunggu Persetujuan</span></div><p class="mb-1"><b><?=h($r['nama'])?></b> · <?=h($r['nis'])?> · <?=h($r['kelas'])?></p><p class="text-secondary"><?=nl2br(h($r['keperluan']))?></p><form method="post" class="row g-2"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="id" value="<?=$r['id']?>"><div class="col-md-8"><input class="form-control" name="catatan" placeholder="Alasan penolakan (wajib jika menolak)"></div><div class="col-md-2"><button class="btn btn-success w-100" name="action" value="setuju">Setujui</button></div><div class="col-md-2"><button class="btn btn-outline-danger w-100" name="action" value="tolak">Tolak</button></div></form></div></div><?php endforeach;?><?php if(!$rows):?><div class="col-12"><div class="card empty-state">Tidak ada pengajuan yang menunggu persetujuan.</div></div><?php endif;?></div>
<?php page_footer();?>
