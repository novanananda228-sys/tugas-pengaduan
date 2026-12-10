<?php
require_once '../config/database.php';
require_once '../includes/layout.php';
require_role(['siswa']);

$profile = $pdo->prepare("SELECT u.nama,u.nis,u.kelas,s.nisn,s.jurusan FROM users u LEFT JOIN siswa s ON s.id=u.siswa_id WHERE u.id=?");
$profile->execute([$_SESSION['user']['id']]);
$profile = $profile->fetch();
if ($profile) {
    $_SESSION['user']['nama'] = $profile['nama'];
    $_SESSION['user']['nis'] = $profile['nis'];
    $_SESSION['user']['kelas'] = $profile['kelas'];
}

$jenis = $pdo->query("SELECT * FROM jenis_surat WHERE status='aktif' ORDER BY id")->fetchAll();
$error = '';
$repairId = (int)($_GET['repair'] ?? $_POST['repair_id'] ?? 0);
$repair = null;

if ($repairId) {
    $repairQuery = $pdo->prepare("SELECT p.*,j.nama_surat FROM pengajuan_surat p JOIN jenis_surat j ON j.id=p.jenis_surat_id WHERE p.id=? AND p.user_id=? AND p.status='perlu_perbaikan'");
    $repairQuery->execute([$repairId,$_SESSION['user']['id']]);
    $repair = $repairQuery->fetch();
    if (!$repair) {
        $repairId = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $jenisId = (int)($_POST['jenis_surat_id'] ?? 0);
    $keperluan = trim($_POST['keperluan'] ?? '');
    $lampiran = null;

    $valid = $pdo->prepare("SELECT id FROM jenis_surat WHERE id=? AND status='aktif'");
    $valid->execute([$jenisId]);
    if (!$valid->fetch() || strlen($keperluan) < 5) {
        $error = 'Pilih jenis surat dan isi keperluan minimal 5 karakter.';
    } else {
        if (!empty($_FILES['lampiran']['name'])) {
            $file = $_FILES['lampiran'];
            $allowed = ['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2*1024*1024 || !isset($allowed[$mime])) {
                $error = 'File harus PDF/JPG/PNG dan maksimal 2 MB.';
            } else {
                $directory = __DIR__.'/../uploads/dokumen';
                if (!is_dir($directory)) {
                    mkdir($directory,0750,true);
                }
                $filename = bin2hex(random_bytes(16)).'.'.$allowed[$mime];
                if (move_uploaded_file($file['tmp_name'],$directory.'/'.$filename)) {
                    $lampiran = $filename;
                } else {
                    $error = 'Gagal menyimpan file.';
                }
            }
        }

        if (!$error) {
            $pdo->beginTransaction();
            try {
                if ($repairId) {
                    $lock = $pdo->prepare("SELECT id,lampiran FROM pengajuan_surat WHERE id=? AND user_id=? AND status='perlu_perbaikan' FOR UPDATE");
                    $lock->execute([$repairId,$_SESSION['user']['id']]);
                    $old = $lock->fetch();
                    if (!$old) {
                        throw new Exception('Pengajuan tidak dapat diperbaiki.');
                    }
                    $lampiran = $lampiran ?: $old['lampiran'];
                    $update = $pdo->prepare("UPDATE pengajuan_surat SET jenis_surat_id=?,keperluan=?,lampiran=?,status='menunggu_verifikasi_tu',catatan_admin=NULL,updated_at=NOW() WHERE id=?");
                    $update->execute([$jenisId,$keperluan,$lampiran,$repairId]);
                    $history = $pdo->prepare("INSERT INTO riwayat_pengajuan(pengajuan_id,user_id,status_sebelumnya,status_baru,catatan) VALUES(?,?,?,?,?)");
                    $history->execute([$repairId,$_SESSION['user']['id'],'perlu_perbaikan','menunggu_verifikasi_tu','Pengajuan diperbaiki oleh siswa.']);
                } else {
                    $registration = 'REG-'.date('Y').'-'.strtoupper(bin2hex(random_bytes(3)));
                    $insert = $pdo->prepare("INSERT INTO pengajuan_surat(kode_registrasi,user_id,jenis_surat_id,keperluan,lampiran) VALUES(?,?,?,?,?)");
                    $insert->execute([$registration,$_SESSION['user']['id'],$jenisId,$keperluan,$lampiran]);
                    $id = (int)$pdo->lastInsertId();
                    $history = $pdo->prepare("INSERT INTO riwayat_pengajuan(pengajuan_id,user_id,status_baru,catatan) VALUES(?,?,?,?)");
                    $history->execute([$id,$_SESSION['user']['id'],'menunggu_verifikasi_tu','Pengajuan dibuat oleh siswa.']);
                }
                $pdo->commit();
                header('Location: riwayat.php?success=1'.($repairId ? '&repaired=1' : ''));
                exit;
            } catch (Throwable $e) {
                $pdo->rollBack();
                $error = 'Pengajuan gagal disimpan.';
            }
        }
    }
}

page_header('Ajukan Surat');
?>
<div class="card p-4">
    <div class="mb-3">
        <h5 class="fw-bold">Formulir Pengajuan Surat</h5>
        <p class="text-secondary mb-0">Pastikan data dan dokumen yang dikirim sudah benar.</p>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
        <?php if ($repairId): ?>
            <input type="hidden" name="repair_id" value="<?= $repairId ?>">
            <div class="alert alert-warning">
                <b>Perlu perbaikan:</b> <?= h($repair['catatan_admin'] ?? 'Lengkapi data sesuai catatan TU.') ?>
            </div>
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Siswa</label>
                <input class="form-control" value="<?= h($_SESSION['user']['nama']) ?>" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label">NIS</label>
                <input class="form-control" value="<?= h($_SESSION['user']['nis']) ?>" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kelas</label>
                <input class="form-control" value="<?= h($_SESSION['user']['kelas']) ?>" readonly>
            </div>
            <div class="col-12">
                <label class="form-label">Jenis Surat</label>
                <select class="form-select" name="jenis_surat_id" required>
                    <option value="">-- Pilih jenis surat --</option>
                    <?php foreach ($jenis as $item): ?>
                        <option value="<?= $item['id'] ?>" <?= $repair && (int)$repair['jenis_surat_id'] === (int)$item['id'] ? 'selected' : '' ?>>
                            <?= h($item['nama_surat']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Keperluan Surat</label>
                <textarea class="form-control" name="keperluan" rows="4" required placeholder="Jelaskan tujuan pengajuan surat..."><?= h($repair['keperluan'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="lampiran">Dokumen Persyaratan (opsional)</label>
                <label class="file-drop w-100" for="lampiran">
                    <span>
                        <i class="bi bi-cloud-arrow-up"></i>
                        <strong class="d-block">Pilih atau tarik dokumen ke sini</strong>
                        <span class="small d-block">PDF, JPG, atau PNG · maksimal 2 MB</span>
                        <span class="small d-block fw-semibold mt-1" data-file-name>Belum ada file dipilih</span>
                    </span>
                    <input id="lampiran" type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png">
                </label>
                <div class="form-text">Format PDF/JPG/PNG, maksimal 2 MB.</div>
                <?php if ($repair && $repair['lampiran']): ?>
                    <div class="mt-2">
                        Dokumen lama:
                        <a href="../download.php?id=<?= (int)$repair['id'] ?>" target="_blank">Lihat dokumen saat ini</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary">Kirim Pengajuan</button>
            <a href="dashboard.php" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
<?php page_footer(); ?>
