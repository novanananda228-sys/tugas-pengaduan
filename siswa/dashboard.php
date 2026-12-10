<?php
require_once '../config/database.php';
require_once '../includes/layout.php';
require_role(['siswa']);

$userId = (int)$_SESSION['user']['id'];
$query = $pdo->prepare("SELECT status,COUNT(*) AS total FROM pengajuan_surat WHERE user_id=? GROUP BY status");
$query->execute([$userId]);
$counts = [];
foreach ($query as $row) {
    $counts[$row['status']] = (int)$row['total'];
}
$total = array_sum($counts);

$repairQuery = $pdo->prepare("SELECT p.id,p.kode_registrasi,p.catatan_admin,j.nama_surat FROM pengajuan_surat p JOIN jenis_surat j ON j.id=p.jenis_surat_id WHERE p.user_id=? AND p.status='perlu_perbaikan' ORDER BY p.updated_at DESC,p.id DESC");
$repairQuery->execute([$userId]);
$repairs = $repairQuery->fetchAll();

$recentQuery = $pdo->prepare("SELECT p.id,p.kode_registrasi,p.status,p.tanggal_pengajuan,j.nama_surat FROM pengajuan_surat p JOIN jenis_surat j ON j.id=p.jenis_surat_id WHERE p.user_id=? ORDER BY p.tanggal_pengajuan DESC LIMIT 5");
$recentQuery->execute([$userId]);
$recent = $recentQuery->fetchAll();

$monthlyQuery = $pdo->prepare("SELECT DATE_FORMAT(tanggal_pengajuan,'%Y-%m') AS bulan,COUNT(*) AS total FROM pengajuan_surat WHERE user_id=? AND tanggal_pengajuan>=DATE_SUB(CURDATE(),INTERVAL 5 MONTH) GROUP BY DATE_FORMAT(tanggal_pengajuan,'%Y-%m')");
$monthlyQuery->execute([$userId]);
$monthlyRows = $monthlyQuery->fetchAll();
$monthlyCounts = [];
foreach ($monthlyRows as $row) {
    $monthlyCounts[$row['bulan']] = (int)$row['total'];
}
$monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$months = [];
for ($offset = 5; $offset >= 0; $offset--) {
    $month = new DateTimeImmutable('first day of this month -'.$offset.' months');
    $key = $month->format('Y-m');
    $months[] = [
        'label' => $monthNames[(int)$month->format('n') - 1],
        'total' => $monthlyCounts[$key] ?? 0,
    ];
}
$monthMax = max(1, max(array_column($months, 'total')));

page_header('Dashboard Siswa');
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold mb-1">Halo, <?= h($_SESSION['user']['nama']) ?> 👋</h2>
        <div class="text-secondary">Pantau pengajuan dan kebutuhan surat sekolahmu.</div>
    </div>
    <a class="btn btn-primary" href="pengajuan.php"><i class="bi bi-plus-lg me-1"></i>Ajukan Surat</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-blue"><div class="stat-card-top"><span class="stat-label">Jumlah Pengajuan</span><span class="stat-icon"><i class="bi bi-files"></i></span></div><div class="stat-number"><?= $total ?></div></div></div>
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-amber"><div class="stat-card-top"><span class="stat-label">Menunggu Verifikasi</span><span class="stat-icon"><i class="bi bi-hourglass-split"></i></span></div><div class="stat-number"><?= $counts['menunggu_verifikasi_tu'] ?? 0 ?></div></div></div>
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-green"><div class="stat-card-top"><span class="stat-label">Surat Disetujui</span><span class="stat-icon"><i class="bi bi-check2-circle"></i></span></div><div class="stat-number"><?= ($counts['disetujui'] ?? 0) + ($counts['selesai'] ?? 0) ?></div></div></div>
    <div class="col-xl-3 col-sm-6"><div class="card stat-card stat-red"><div class="stat-card-top"><span class="stat-label">Surat Ditolak</span><span class="stat-icon"><i class="bi bi-x-circle"></i></span></div><div class="stat-number"><?= $counts['ditolak'] ?? 0 ?></div></div></div>
</div>
<?php if ($repairs): ?>
    <div class="card p-4 mb-4 border-start border-4 border-warning">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h2 class="section-title mb-2"><i class="bi bi-exclamation-circle text-warning me-2"></i>Pengajuan Perlu Diperbaiki</h2>
                <?php foreach ($repairs as $repair): ?>
                    <div class="mb-2">
                        <div class="fw-semibold"><?= h($repair['nama_surat']) ?> <span class="text-secondary fw-normal">· <?= h($repair['kode_registrasi']) ?></span></div>
                        <div class="text-secondary small"><?= h($repair['catatan_admin'] ?: 'Periksa dan lengkapi pengajuan sesuai catatan TU.') ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="btn btn-warning" href="pengajuan.php?repair=<?= (int)$repairs[0]['id'] ?>">Perbaiki Pengajuan</a>
        </div>
    </div>
<?php endif; ?>
<div class="row g-4">
    <div class="col-xl-5">
        <section class="card chart-panel h-100">
            <div class="section-title">Aktivitas Pengajuan</div>
            <div class="section-description">Jumlah pengajuan dalam enam bulan terakhir</div>
            <div class="bar-chart" role="img" aria-label="Grafik pengajuan surat enam bulan terakhir">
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
                <div><div class="section-title">Pengajuan Terbaru</div><div class="section-description">Status permohonan suratmu</div></div>
                <a class="btn btn-light btn-sm" href="riwayat.php">Lihat riwayat</a>
            </div>
            <div class="table-responsive">
                <table class="table" data-no-tools="true">
                    <thead><tr><th>Surat</th><th>Tanggal</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recent as $item): ?>
                        <tr>
                            <td><div class="fw-semibold"><?= h($item['nama_surat']) ?></div><small class="text-secondary"><?= h($item['kode_registrasi']) ?></small></td>
                            <td><?= date('d M Y', strtotime($item['tanggal_pengajuan'])) ?></td>
                            <td><span class="badge-status status-<?= h($item['status']) ?>"><?= h(ucwords(str_replace('_',' ',$item['status']))) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recent): ?><tr><td colspan="3" class="empty-state">Belum ada pengajuan surat.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php page_footer(); ?>
