<?php
require_once __DIR__.'/auth.php';

function page_header(string $title): void
{
    $user = $_SESSION['user'] ?? [];
    $roles = [
        'siswa' => 'Siswa',
        'tu' => 'Tata Usaha',
        'admin' => 'Tata Usaha',
        'pejabat' => 'Pejabat',
    ];
    $roleLabel = $roles[$user['role'] ?? ''] ?? 'Pengguna';
    $path = str_replace('\\', '/', parse_url($_SERVER['PHP_SELF'], PHP_URL_PATH) ?? '');
    $root = preg_match('~/(siswa|admin|pejabat)/~', $path) ? '../' : '';
    $navItem = static function (string $href, string $label, string $icon) use ($root, $path): void {
        $target = str_replace('../', '', $href);
        $active = str_ends_with($path, '/'.$target) ? ' active' : '';
        echo '<a class="nav-link'.$active.'" href="'.$root.$href.'"'.($active ? ' aria-current="page"' : '').'><i class="bi '.$icon.'" aria-hidden="true"></i><span>'.h($label).'</span></a>';
    };
    $initial = strtoupper(substr(trim($user['nama'] ?? 'U'), 0, 1));
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> - SuratSiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= $root ?>assets/css/style.css?v=<?= filemtime(__DIR__.'/../assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark topbar">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <button class="btn nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $root ?>index.php">
                <span class="brand-mark"><i class="bi bi-envelope-paper-fill"></i></span>
                <span>SuratSiswa</span>
            </a>
        </div>
        <div class="topbar-user">
            <div class="user-avatar"><?= h($initial) ?></div>
            <div class="user-meta text-white">
                <div class="fw-semibold"><?= h($user['nama'] ?? '') ?></div>
                <small class="opacity-75"><?= h($roleLabel) ?></small>
            </div>
            <a class="btn btn-light btn-sm ms-1" href="<?= $root ?>logout.php"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
        </div>
    </div>
</nav>
<div class="container-fluid">
    <div class="row app-row">
        <aside class="col-lg-2 sidebar collapse" id="appSidebar">
            <div class="sidebar-heading">Menu utama</div>
            <nav class="sidebar-nav" aria-label="Navigasi utama">
            <?php if (($user['role'] ?? '') === 'siswa'): ?>
                <?php $navItem('siswa/dashboard.php', 'Dashboard', 'bi-grid-1x2-fill'); ?>
                <?php $navItem('siswa/pengajuan.php', 'Ajukan Surat', 'bi-file-earmark-plus'); ?>
                <?php $navItem('siswa/riwayat.php', 'Riwayat Pengajuan', 'bi-clock-history'); ?>
            <?php elseif (in_array(($user['role'] ?? ''), ['tu','admin'], true)): ?>
                <?php $navItem('admin/dashboard.php', 'Dashboard', 'bi-grid-1x2-fill'); ?>
                <?php $navItem('admin/pengajuan.php', 'Kelola Pengajuan', 'bi-inbox'); ?>
                <?php $navItem('admin/siswa.php', 'Kelola Siswa', 'bi-people'); ?>
                <?php $navItem('admin/laporan.php', 'Laporan', 'bi-file-earmark-bar-graph'); ?>
            <?php else: ?>
                <?php $navItem('pejabat/dashboard.php', 'Dashboard', 'bi-grid-1x2-fill'); ?>
                <?php $navItem('pejabat/persetujuan.php', 'Persetujuan Surat', 'bi-check2-square'); ?>
            <?php endif; ?>
                <?php $navItem('profile.php', 'Profil Saya', 'bi-person-circle'); ?>
                <a class="nav-link" href="<?= $root ?>logout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Keluar</span></a>
            </nav>
            <div class="sidebar-note mt-4">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Bantuan</strong>
                <div class="small mt-1">Hubungi bagian Tata Usaha jika membutuhkan bantuan.</div>
            </div>
        </aside>
        <main class="col-lg-10 main-content">
            <header class="page-heading">
                <div class="page-eyebrow">SISTEM PENGAJUAN SURAT SISWA</div>
                <h1><?= h($title) ?></h1>
            </header>
<?php
}

function page_footer(): void
{
    $path = str_replace('\\', '/', parse_url($_SERVER['PHP_SELF'], PHP_URL_PATH) ?? '');
    $root = preg_match('~/(siswa|admin|pejabat)/~', $path) ? '../' : '';
?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $root ?>assets/js/script.js?v=<?= filemtime(__DIR__.'/../assets/js/script.js') ?>"></script>
</body>
</html>
<?php
}
