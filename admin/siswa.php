<?php
require_once '../config/database.php';
require_once '../includes/layout.php';
require_role(['tu','admin']);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $nis = trim($_POST['nis'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $nis === '' || $kelas === '' || $username === '' || $password === '') {
        $error = 'Semua data siswa wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username=? OR nis=? LIMIT 1");
        $check->execute([$username, $nis]);
        if ($check->fetch()) {
            $error = 'Username atau NIS sudah digunakan.';
        } else {
            $pdo->beginTransaction();
            try {
                $studentCheck = $pdo->prepare("SELECT id FROM siswa WHERE nis=?");
                $studentCheck->execute([$nis]);
                $student = $studentCheck->fetch();
                if ($student) {
                    $studentId = (int)$student['id'];
                    $studentUpdate = $pdo->prepare("UPDATE siswa SET nama=?,kelas=?,status='aktif' WHERE id=?");
                    $studentUpdate->execute([$nama,$kelas,$studentId]);
                } else {
                    $studentInsert = $pdo->prepare("INSERT INTO siswa(nis,nama,kelas,jurusan,status) VALUES(?,?,?, 'Rekayasa Perangkat Lunak','aktif')");
                    $studentInsert->execute([$nis,$nama,$kelas]);
                    $studentId = (int)$pdo->lastInsertId();
                }
                $insert = $pdo->prepare("INSERT INTO users(nama,nis,kelas,username,password,role,siswa_id) VALUES(?,?,?,?,?, 'siswa',?)");
                $insert->execute([$nama,$nis,$kelas,$username,password_hash($password,PASSWORD_DEFAULT),$studentId]);
                $pdo->commit();
                $success = 'Siswa berhasil ditambahkan.';
            } catch (Throwable $e) {
                $pdo->rollBack();
                $error = 'Siswa gagal ditambahkan.';
            }
        }
    }
}

$students = $pdo->query("SELECT id,nama,nis,kelas,username,created_at FROM users WHERE role='siswa' ORDER BY nama")->fetchAll();
page_header('Kelola Siswa');
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Tambah Siswa</h5>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= h($success) ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama Siswa</label>
                    <input class="form-control" id="nama" name="nama" value="<?= h($_POST['nama'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="nis">NIS</label>
                    <input class="form-control" id="nis" name="nis" value="<?= h($_POST['nis'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="kelas">Kelas</label>
                    <input class="form-control" id="kelas" name="kelas" value="<?= h($_POST['kelas'] ?? '') ?>" placeholder="Contoh: XII RPL 2" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="username">Username Login</label>
                    <input class="form-control" id="username" name="username" value="<?= h($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password Login</label>
                    <input class="form-control" type="password" id="password" name="password" minlength="6" required>
                </div>
                <button class="btn btn-primary">Tambah Siswa</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-3">
            <h5 class="fw-bold px-2 pt-2">Daftar Siswa</h5>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Nama</th><th>NIS</th><th>Kelas</th><th>Username</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><b><?= h($student['nama']) ?></b></td>
                            <td><?= h($student['nis']) ?></td>
                            <td><?= h($student['kelas']) ?></td>
                            <td><?= h($student['username']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$students): ?>
                        <tr><td colspan="4" class="empty-state">Belum ada akun siswa.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php page_footer(); ?>
