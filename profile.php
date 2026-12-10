<?php
require_once __DIR__.'/includes/layout.php';
require_login();

$user = $_SESSION['user'];
$roleLabels = ['siswa'=>'Siswa','tu'=>'Tata Usaha','admin'=>'Tata Usaha','pejabat'=>'Pejabat'];
page_header('Profil Saya');
?>
<section class="card profile-card p-4 p-md-5">
    <div class="d-flex align-items-center gap-3 pb-4 border-bottom">
        <div class="user-avatar text-white" style="background:var(--blue-700);width:58px;height:58px;font-size:22px"><?= h(strtoupper(substr(trim($user['nama'] ?? 'U'),0,1))) ?></div>
        <div>
            <h2 class="h5 fw-bold mb-1"><?= h($user['nama'] ?? '') ?></h2>
            <span class="badge rounded-pill text-bg-light"><?= h($roleLabels[$user['role'] ?? ''] ?? 'Pengguna') ?></span>
        </div>
    </div>
    <div class="row g-4 pt-4">
        <div class="col-md-6"><div class="text-secondary small mb-1">Username</div><div class="fw-semibold"><?= h($user['username'] ?? '-') ?></div></div>
        <?php if (($user['role'] ?? '') === 'siswa'): ?>
            <div class="col-md-6"><div class="text-secondary small mb-1">NIS</div><div class="fw-semibold"><?= h($user['nis'] ?? '-') ?></div></div>
            <div class="col-md-6"><div class="text-secondary small mb-1">Kelas</div><div class="fw-semibold"><?= h($user['kelas'] ?? '-') ?></div></div>
        <?php endif; ?>
    </div>
    <div class="small text-secondary mt-4"><i class="bi bi-info-circle me-1"></i>Perubahan data profil dilakukan melalui Tata Usaha.</div>
</section>
<?php page_footer(); ?>
