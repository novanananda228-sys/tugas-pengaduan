<?php
require_once __DIR__.'/config/database.php';
try{
 $pdo->exec("CREATE TABLE IF NOT EXISTS siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(30) NOT NULL UNIQUE,
  nisn VARCHAR(20) NULL,
  nama VARCHAR(100) NOT NULL,
  jenis_kelamin ENUM('L','P') NULL,
  tempat_lahir VARCHAR(100) NULL,
  tanggal_lahir DATE NULL,
  kelas VARCHAR(30) NULL,
  jurusan VARCHAR(100) NULL,
  alamat TEXT NULL,
  no_hp VARCHAR(20) NULL,
  status ENUM('aktif','lulus','pindah') NOT NULL DEFAULT 'aktif',
  INDEX idx_siswa_kelas(kelas)
 ) ENGINE=InnoDB");
 $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS siswa_id INT NULL");
 $pdo->exec("UPDATE users SET role='tu' WHERE role='admin'");
 $pdo->exec("ALTER TABLE users MODIFY role ENUM('siswa','tu','pejabat') NOT NULL");
}catch(Throwable $e){}
$accounts = [
 ['Administrator TU','', '', 'tu','admin','admin123'],
 ['Pejabat','', '', 'pejabat','pejabat','pejabat123'],
 ['Siswa Novan','123456','XII RPL 2','siswa','novan','novan123']
];
foreach($accounts as $a){
 $q=$pdo->prepare("SELECT id FROM users WHERE username=?");
 $q->execute([$a[4]]);
 if(!$q->fetch()){
  $ins=$pdo->prepare("INSERT INTO users(nama,nis,kelas,username,password,role) VALUES(?,?,?,?,?,?)");
  $ins->execute([$a[0],$a[1]?:null,$a[2]?:null,$a[4],password_hash($a[5],PASSWORD_DEFAULT),$a[3]]);
 }else{
  $upd=$pdo->prepare("UPDATE users SET nama=?,nis=?,kelas=?,password=?,role=? WHERE username=?");
  $upd->execute([$a[0],$a[1]?:null,$a[2]?:null,password_hash($a[5],PASSWORD_DEFAULT),$a[3],$a[4]]);
 }
}
 try{
  $pdo->exec("INSERT INTO siswa(nis,nama,kelas,jurusan,status) VALUES('123456','Siswa Novan','XII RPL 2','Rekayasa Perangkat Lunak','aktif') ON DUPLICATE KEY UPDATE nama=VALUES(nama),kelas=VALUES(kelas),jurusan=VALUES(jurusan)");
  $pdo->exec("UPDATE users u JOIN siswa s ON s.nis=u.nis SET u.siswa_id=s.id WHERE u.role='siswa'");
 }catch(Throwable $e){}
echo '<h2>Setup akun demo berhasil.</h2><p>Siswa: novan / novan123</p><p>Admin TU: admin / admin123</p><p>Pejabat: pejabat / pejabat123</p><p><b>Hapus file setup.php setelah selesai.</b></p><a href="login.php">Ke halaman login</a>';
