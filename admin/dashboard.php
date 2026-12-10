<?php
require_once '../config/database.php';
require_once '../includes/layout.php';
require_role(['tu','admin']);

$stats = $pdo->query("SELECT status,COUNT(*) AS total FROM pengajuan_surat GROUP BY status")->fetchAll();
$counts = [];
foreach ($stats as $stat) {
    $counts[$stat['status']] = (int)$stat['total'];
}
$total = (int)$pdo->query("SELECT COUNT(*) FROM pengajuan_surat")->fetchColumn();

$recent = $pdo->query("SELECT p.id,p.kode_registrasi,p.status,p.tanggal_pengajuan,u.nama,j.nama_surat FROM pengajuan_surat p JOIN users u ON u.id=p.user_id JOIN jenis_surat j ON j.id=p.jenis_surat_id ORDER BY p.tanggal_pengajuan DESC LIMIT 6")->fetchAll();
$monthlyRows = $pdo->query("SELECT DATE_FORMAT(tanggal_pengajuan,'%Y-%m') AS bulan,COUNT(*) AS total FROM pengajuan_surat WHERE tanggal_pengajuan>=DATE_SUB(CURDATE(),INTERVAL 5 MONTH) GROUP BY DATE_FORMAT(tanggal_pengajuan,'%Y-%m')")->fetchAll();
$monthlyCounts = [];
foreach ($monthlyRows as $row) {
    $monthlyCounts[$row['bulan']] = (int)$row['total'];
}
$monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$months = [];
for ($offset = 5; $offset >= 0; $offset--) {
    $month = new DateTimeImmutable('first day of this month -'.$offset.' months');
    $key = $month->format('Y-m');
    $months[] = ['label'=>$monthNames[(int)$month->format('n') - 1], 'total'=>$monthlyCounts[$key] ?? 0];
}
$monthMax = max(1, max(array_column($months, 'total')));

page_header('Dashboard Tata Usaha');
?>
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-blue"><div class="stat-card-top"><span class="stat-label">Total Pengajuan Masuk</span><span class="stat-icon"><i class="bi bi-inbox"></i></span></div><div class="stat-number"><?= $total ?></div></div></div>
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-amber"><div class="stat-card-top"><span class="stat-label">Menunggu Verifikasi</span><span class="stat-icon"><i class="bi bi-hourglass-split"></i></span></div><div class="stat-number"><?= $counts['menunggu_verifikasi_tu'] ?? 0 ?></div></div></div>
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-red"><div class="stat-card-top"><span class="stat-label">Perlu Perbaikan</span><span class="stat-icon"><i class="bi bi-arrow-repeat"></i></span></div><div class="stat-number"><?= $counts['perlu_perbaikan'] ?? 0 ?></div></div></div>
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-green"><div class="stat-card-top"><span class="stat-label">Pengajuan Selesai</span><span class="stat-icon"><i class="bi bi-check2-circle"></i></span></div><div class="stat-number"><?= ($counts['disetujui'] ?? 0) + ($counts['selesai'] ?? 0) ?></div></div></div>
</div>
<div class="row g-4 mb-4">
    <div class="col-xl-5">
        <section class="card chart-panel h-100">
            <div class="section-title">Tren Pengajuan</div>
            <div class="section-description">Pengajuan masuk selama enam bulan terakhir</div>
            <div class="bar-chart" role="img" aria-label="Grafik jumlah pengajuan enam bulan terakhir">
                <?php foreach ($months as $month): ?>
                    <div class="bar-chart-item">
                        <span class="bar-chart-value"><?= $month['total'] ?></span>
                        <div class="bar-chart-bar" style="height:<?= max(4, (int)round($month['total'] / $monthMax * 100)) ?>%"></div>
                        <span><?= h($month['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="col-xl-7">
        <section class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div><div class="section-title">Pengajuan Terbaru</div><div class="section-description">Aktivitas permohonan yang baru masuk</div></div>
                <a class="btn btn-primary btn-sm" href="pengajuan.php">Kelola Pengajuan</a>
            </div>
            <div class="table-responsive">
                <table class="table" data-no-tools="true">
                    <thead><tr><th>Siswa</th><th>Jenis Surat</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recent as $item): ?>
                        <tr>
                            <td><div class="fw-semibold"><?= h($item['nama']) ?></div><small class="text-secondary"><?= h($item['kode_registrasi']) ?></small></td>
                            <td><?= h($item['nama_surat']) ?></td>
                            <td><span class="badge-status status-<?= h($item['status']) ?>"><?= h(ucwords(str_replace('_',' ',$item['status']))) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recent): ?><tr><td colspan="3" class="empty-state">Belum ada pengajuan masuk.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <a class="quick-link" href="pengajuan.php"><span class="quick-link-icon"><i class="bi bi-clipboard-check"></i></span><span><b>Kelola Pengajuan</b><br><small class="text-secondary">Periksa dan verifikasi surat siswa</small></span><i class="bi bi-arrow-right ms-auto"></i></a>
    </div>
    <div class="col-md-6">
        <a class="quick-link" href="siswa.php"><span class="quick-link-icon"><i class="bi bi-person-add"></i></span><span><b>Manajemen Siswa</b><br><small class="text-secondary">Kelola akun siswa sekolah</small></span><i class="bi bi-arrow-right ms-auto"></i></a>
    </div>
</div>
<?php page_footer(); ?>
