<?php
require_once '../config/database.php';require_once '../includes/layout.php';require_role(['tu','admin']);
$q=$pdo->query("SELECT p.*,u.nama,u.nis,u.kelas,j.nama_surat FROM pengajuan_surat p JOIN users u ON u.id=p.user_id JOIN jenis_surat j ON j.id=p.jenis_surat_id ORDER BY p.id DESC");$rows=$q->fetchAll();
page_header('Kelola Pengajuan');?>
<div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Registrasi</th><th>Siswa</th><th>Jenis Surat</th><th>Tanggal</th><th>Status</th><th>Detail</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=h($r['kode_registrasi'])?></td><td><b><?=h($r['nama'])?></b><br><small class="text-secondary"><?=h($r['nis'])?> · <?=h($r['kelas'])?></small></td><td><?=h($r['nama_surat'])?></td><td><?=date('d/m/Y',strtotime($r['tanggal_pengajuan']))?></td><td><span class="badge-status status-<?=h($r['status'])?>"><?=h(ucwords(str_replace('_',' ',$r['status'])))?></span></td><td><a class="btn btn-sm btn-outline-primary" href="verifikasi.php?id=<?=$r['id']?>">Periksa</a></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6" class="empty-state">Belum ada pengajuan.</td></tr><?php endif;?></tbody></table></div></div>
<?php page_footer();?>
