<?php
// pages/export_jurnal_pdf.php
require_once __DIR__ . '/../config/koneksi.php';
use Dompdf\Dompdf;
// optional PDF export using Dompdf (via Composer). If autoload not found, show printable HTML fallback.

$rows = $pdo->query("SELECT j.*, k.nama_kelas, u.nama as guru FROM jurnal j LEFT JOIN kelas k ON j.kelas_id=k.id LEFT JOIN users u ON j.guru_id=u.id ORDER BY j.created_at DESC")->fetchAll();

$html = '<h3>Daftar Jurnal</h3><table border="1" cellpadding="6" cellspacing="0" width="100%">';
$html .= '<tr><th>#</th><th>Kelas</th><th>Tanggal</th><th>Mapel</th><th>Topik</th><th>Guru</th></tr>';
foreach($rows as $r){
  $html .= '<tr><td>'.$r['id'].'</td><td>'.htmlspecialchars($r['nama_kelas']).'</td><td>'.$r['tanggal'].'</td><td>'.htmlspecialchars($r['mapel']).'</td><td>'.htmlspecialchars($r['topik']).'</td><td>'.htmlspecialchars($r['guru']).'</td></tr>';
}
$html .= '</table>';

$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
if(file_exists($vendorAutoload)){
    require_once $vendorAutoload;
    $dompdf = new Dompdf();
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();
    $dompdf->stream('jurnal.pdf', ['Attachment'=>0]);
    exit;
} else {
    // Fallback: show page with message and printable table
    ?>
    <!doctype html>
    <html>
    <head>
      <meta charset="utf-8">
      <title>Export Jurnal — Printable</title>
      <link href="/absensi_sekolah/assets/style.css" rel="stylesheet">
      <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:20px}
        .notice{background:#fff3cd;border:1px solid #ffeeba;padding:12px;margin-bottom:12px}
        table{border-collapse:collapse;width:100%}
        table th, table td{border:1px solid #ddd;padding:6px}
        .btn{display:inline-block;padding:6px 10px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px}
      </style>
    </head>
    <body>
      <div class="notice">
        <strong>PDF library belum terpasang.</strong>
        <p>Untuk mengekspor langsung sebagai PDF, jalankan di folder project Anda:</p>
        <pre>composer require dompdf/dompdf</pre>
        <p>Atau jalankan <code>composer install</code> jika sudah ada <code>composer.json</code>.</p>
        <p>Sebagai alternatif, Anda dapat mencetak halaman ini (Ctrl+P) atau menyimpannya sebagai PDF dari browser.</p>
      </div>

      <div>
        <?= $html ?>
      </div>

      <div style="margin-top:12px">
        <a class="btn" href="#" onclick="window.print(); return false;">Cetak / Simpan sebagai PDF</a>
        <a class="btn" href="/absensi_sekolah/pages/riwayat.php" style="background:#6c757d;margin-left:8px">Kembali</a>
      </div>
    </body>
    </html>
    <?php
    exit;
}
