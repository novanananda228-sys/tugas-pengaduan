<?php
require_once '../config/database.php';require_once '../includes/layout.php';require_role(['siswa']);
$q=$pdo->prepare("SELECT p.*,j.nama_surat FROM pengajuan_surat p JOIN jenis_surat j ON j.id=p.jenis_surat_id WHERE p.user_id=? ORDER BY p.id DESC");$q->execute([$_SESSION['user']['id']]);$rows=$q->fetchAll();
page_header('Riwayat Pengajuan');
if(isset($_GET['success'])){
 echo isset($_GET['repaired'])
  ? '<div class="alert alert-success">Perbaikan berhasil dikirim dan menunggu verifikasi kembali.</div>'
  : '<div class="alert alert-success">Pengajuan berhasil dikirim.</div>';
}
?>
<div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Kode Registrasi</th><th>Jenis Surat</th><th>Tanggal</th><th>Status</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td class="fw-semibold"><?=h($r['kode_registrasi'])?></td><td><?=h($r['nama_surat'])?></td><td><?=date('d/m/Y',strtotime($r['tanggal_pengajuan']))?></td><td><span class="badge-status status-<?=h($r['status'])?>"><?=h(ucwords(str_replace('_',' ',$r['status'])))?></span></td><td><?=h($r['catatan_admin']?:$r['catatan_pejabat']?:'-')?></td><td><?php if($r['status']==='perlu_perbaikan'):?><a class="btn btn-sm btn-warning" href="pengajuan.php?repair=<?=$r['id']?>">Perbaiki</a><?php elseif(in_array($r['status'],['disetujui','selesai'])):?><a class="btn btn-sm btn-outline-primary" href="../surat/cetak.php?id=<?=$r['id']?>">Preview / PDF</a><?php else:?>-<?php endif;?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6" class="empty-state">Belum ada pengajuan surat.</td></tr><?php endif;?></tbody></table></div></div>
<?php page_footer();?>
