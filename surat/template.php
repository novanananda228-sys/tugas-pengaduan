<?php
function suratTemplateHtml(array $letter): string
{
    $name = htmlspecialchars($letter['nama'] ?? '', ENT_QUOTES, 'UTF-8');
    $nis = htmlspecialchars($letter['nis'] ?? '-', ENT_QUOTES, 'UTF-8');
    $class = htmlspecialchars($letter['kelas'] ?? '-', ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars(strtoupper($letter['nama_surat'] ?? 'Surat'), ENT_QUOTES, 'UTF-8');
    $number = htmlspecialchars($letter['nomor_lengkap'] ?? '-', ENT_QUOTES, 'UTF-8');
    $purpose = nl2br(htmlspecialchars($letter['keperluan'] ?? '-', ENT_QUOTES, 'UTF-8'));
    $date = htmlspecialchars(date('d F Y', strtotime($letter['tanggal_terbit'] ?? date('Y-m-d'))), ENT_QUOTES, 'UTF-8');

    return <<<HTML
<style>
.letter { box-sizing:border-box; background:#fff; max-width:800px; min-height:1050px; margin:auto; padding:58px 68px; color:#111; font:12pt/1.65 "Times New Roman",serif; box-shadow:0 5px 25px rgba(0,0,0,.08); }
.letter-head { text-align:center; border-bottom:4px double #111; padding:0 0 13px; margin-bottom:28px; }
.letter-head h2 { margin:0 0 4px; font-size:18pt; font-weight:bold; }
.letter-head div { font-size:10pt; }
.letter-meta { width:100%; margin:0 0 24px; border-collapse:collapse; }
.letter-meta td { padding:1px 0; vertical-align:top; }
.letter-table { border-collapse:collapse; margin:12px 0 20px; }
.letter-table td { padding:2px 9px 2px 0; vertical-align:top; }
.letter-date { width:260px; margin:36px 0 0 auto; text-align:center; }
.letter-sign-space { height:82px; }
.letter-note { border-top:1px solid #bbb; color:#666; font:9pt/1.4 Arial,sans-serif; margin-top:55px; padding-top:8px; }
@media print { body { background:#fff!important; } .letter { max-width:none; min-height:0; margin:0; padding:18mm 20mm; box-shadow:none; } }
</style>
<div class="letter">
    <div class="letter-head">
        <h2>SMK PGRI 2 PONOROGO</h2>
        <div>PONOROGO</div>
    </div>
    <table class="letter-meta">
        <tr><td>Nomor</td><td>:</td><td>{$number}</td></tr>
        <tr><td>Lampiran</td><td>:</td><td>-</td></tr>
        <tr><td>Perihal</td><td>:</td><td>{$title}</td></tr>
    </table>
    <p>Berdasarkan permohonan yang diajukan, berikut data siswa:</p>
    <table class="letter-table">
        <tr><td>Nama</td><td>:</td><td><b>{$name}</b></td></tr>
        <tr><td>NIS</td><td>:</td><td>{$nis}</td></tr>
        <tr><td>Kelas</td><td>:</td><td>{$class}</td></tr>
    </table>
    <p>Surat ini diterbitkan untuk keperluan:</p>
    <p><b>{$purpose}</b></p>
    <p>Demikian surat ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>
    <div class="letter-date">
        Ponorogo, {$date}
        <div class="letter-sign-space"></div>
    </div>
    <div class="letter-note">DRAF — Surat ini belum berlaku sebagai dokumen resmi sebelum diperiksa dan ditandatangani oleh pejabat yang berwenang.</div>
</div>
HTML;
}
