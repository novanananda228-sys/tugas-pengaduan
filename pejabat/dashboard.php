<?php
require_once '../config/database.php';
require_once '../includes/layout.php';
require_role(['pejabat']);

$pending = (int)$pdo->query("SELECT COUNT(*) FROM pengajuan_surat WHERE status='menunggu_persetujuan'")->fetchColumn();
$approved = (int)$pdo->query("SELECT COUNT(*) FROM pengajuan_surat WHERE status IN ('disetujui','selesai')")->fetchColumn();
$recent = $pdo->query("SELECT p.id,p.kode_registrasi,p.status,p.tanggal_pengajuan,u.nama,j.nama_surat FROM pengajuan_surat p JOIN users u ON u.id=p.user_id JOIN jenis_surat j ON j.id=p.jenis_surat_id WHERE p.status IN ('menunggu_persetujuan','disetujui','selesai') ORDER BY p.tanggal_pengajuan DESC LIMIT 6")->fetchAll();

page_header('Dashboard Pejabat');
?>
<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card stat-card stat-violet"><div class="stat-card-top"><span class="stat-label">Menunggu Persetujuan</span><span class="stat-icon"><i class="bi bi-hourglass-split"></i></span></div><div class="stat-number"><?= $pending ?></div></div></div>
    <div class="col-md-6"><div class="card stat-card stat-green"><div class="stat-card-top"><span class="stat-label">Pengajuan Disetujui</span><span class="stat-icon"><i class="bi bi-check2-circle"></i></span></div><div class="stat-number"><?= $approved ?></div></div></div>
</div>
<section class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div><div class="section-title">Aktivitas Persetujuan</div><div class="section-description">Pengajuan yang perlu ditinjau atau sudah disetujui</div></div>
        <a class="btn btn-primary btn-sm" href="persetujuan.php">Buka Persetujuan</a>
    </div>
    <div class="table-responsive">
        <table class="table" data-no-tools="true">
            <thead><tr><th>Siswa</th><th>Surat</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $item): ?>
                <tr>
                    <td><div class="fw-semibold"><?= h($item['nama']) ?></div><small class="text-secondary"><?= h($item['kode_registrasi']) ?></small></td>
                    <td><?= h($item['nama_surat']) ?></td>
                    <td><?= date('d M Y',strtotime($item['tanggal_pengajuan'])) ?></td>
                    <td><span class="badge-status status-<?= h($item['status']) ?>"><?= h(ucwords(str_replace('_',' ',$item['status']))) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$recent): ?><tr><td colspan="4" class="empty-state">Belum ada aktivitas.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php page_footer(); ?>
