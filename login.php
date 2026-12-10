<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/auth.php';
if (!empty($_SESSION['user'])) {
    header('Location: '.dashboard_url());
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $query = $pdo->prepare("SELECT u.id,u.nama,u.nis,u.kelas,u.username,u.password,u.role,u.siswa_id FROM users u WHERE u.username=? OR u.nis=? LIMIT 1");
    $query->execute([$username,$username]);
    $user = $query->fetch();
    if ($user && password_verify($password,$user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: '.dashboard_url());
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SuratSiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime(__DIR__.'/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-visual">
        <div class="login-brand d-flex align-items-center gap-2">
            <span class="brand-mark"><i class="bi bi-envelope-paper-fill"></i></span>
            <span>SuratSiswa</span>
        </div>
        <div class="login-school-logo">
            <img src="assets/images/logo-sekolah.jpeg" alt="Logo SMK PGRI 2 Ponorogo">
        </div>
        <div class="login-message">
            <div class="small text-uppercase fw-bold mb-3 opacity-75">SISTEM PENGADUAN SEKOLAH</div>
            <h1>SMK PGRI 2 PONOROGO.</h1>
            <p class="mt-3 mb-0">Ajukan permohonan, pantau proses, dan akses dokumen surat dalam satu tempat.</p>
        </div>
        <div class="login-footer small">Sistem Pengajuan Surat Siswa</div>
    </section>
    <section class="login-form-panel">
        <div class="card login-card">
            <div class="login-mark mb-4"><i class="bi bi-person-lock"></i></div>
            <div class="page-eyebrow">SELAMAT DATANG </div>
            <h2 class="fw-bold mt-2">Masuk ke akun</h2>
            <p class="text-secondary mb-4">Gunakan username dan password Anda.</p>
            <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" id="username" name="username" value="<?= h($_POST['username'] ?? '') ?>" required autofocus autocomplete="username" placeholder="Masukkan username">
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password">
                </div>
                <button class="btn btn-primary w-100 py-3"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
            </form>
            <div class="small text-secondary mt-4"><i class="bi bi-shield-check me-1"></i>Akses aman sesuai peran pengguna.</div>
        </div>
    </section>
</main>
</body>
</html>
