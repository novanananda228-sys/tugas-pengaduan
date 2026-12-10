SISTEM PENGAJUAN SURAT SISWA
=============================

CARA INSTALASI
1. Ekstrak folder sistem-surat ke C:\xampp\htdocs\
2. Buka XAMPP, aktifkan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Periksa config/database.php. Default XAMPP: user root, password kosong.
6. Buka http://localhost/sistem-surat/setup.php untuk membuat akun demo.
7. Setelah akun berhasil dibuat, HAPUS setup.php.
8. Buka http://localhost/sistem-surat/

AKUN DEMO
Siswa     : novan / Siswa123!
Admin TU  : admin / Admin123!
Pejabat   : kepala / Kepala123!

JENIS SURAT
1. Surat Keterangan Kelakuan Baik
2. Surat Izin Kegiatan
3. Surat Pengantar Magang / PKL
4. Surat Keterangan Aktif Siswa

CATATAN PENTING
- Ganti "NAMA SEKOLAH", alamat, nomor, serta identitas kepala sekolah di surat/cetak.php.
- Akun demo dan password wajib diganti sebelum digunakan sungguhan.
- Folder uploads/dokumen dilindungi .htaccess pada Apache. Jangan pindahkan upload ke folder publik lain.
- Aplikasi ini merupakan starter project pembelajaran. Lakukan pengujian dan penguatan keamanan sebelum dipakai untuk data siswa sebenarnya.
- Nomor surat memakai format contoh 421.3/001/SMK-SEKOLAH/XII/2026. Sesuaikan dengan tata naskah dinas sekolah.
- PDF dapat dibuat dengan fitur Print browser (Save as PDF). Dompdf belum dipasang.
