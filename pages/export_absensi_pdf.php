<?php
// pages/export_absensi_pdf.php
require_once __DIR__ . '/../config/koneksi.php';
// Export absensi per tanggal (dengan fallback jika Dompdf tidak terpasang)

$kelas_id = intval($_GET['kelas_id'] ?? 0);
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

$sql = "SELECT a.*, s.nama as siswa, k.nama_kelas FROM absensi a JOIN siswa s ON a.siswa_id=s.id JOIN kelas k ON a.kelas_id=k.id WHERE a.tanggal = ?";
$params = [$tanggal];
if($kelas_id) { $sql .= " AND a.kelas_id = ?"; $params[] = $kelas_id; }
$sql .= " ORDER BY k.nama_kelas, s.nama";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$html = '<h3>Laporan Absensi - ' . htmlspecialchars($tanggal) . '</h3><table border="1" cellpadding="6" cellspacing="0" width="100%">';
$html .= '<tr><th>#</th><th>Kelas</th><th>Nama</th><th>Mapel</th><th>Jam</th><th>Status</th><th>Keterangan</th></tr>';
foreach($rows as $r){
  $html .= '<tr><td>'.$r['id'].'</td><td>'.htmlspecialchars($r['nama_kelas']).'</td><td>'.htmlspecialchars($r['siswa']).'</td><td>'.htmlspecialchars($r['mapel']).'</td><td>'.$r['jam_ke'].'</td><td>'.$r['status'].'</td><td>'.htmlspecialchars($r['keterangan']).'</td></tr>';
}
$html .= '</table>';

$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
if(file_exists($vendorAutoload)){
    require_once $vendorAutoload;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();
    $dompdf->stream('absensi_'.$tanggal.'.pdf', ['Attachment'=>0]);
    exit;
} else {
    // fallback: show printable HTML with back link to riwayat
    ?>
    <!doctype html>
    <html>
    <head>
      <meta charset="utf-8">
      <title>Export Absensi — Printable</title>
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
        <p>Jalankan <code>composer require dompdf/dompdf</code> di folder project untuk mengaktifkan ekspor PDF.</p>
      </div>

      <div>
        <?= $html ?>
      </div>

      <div style="margin-top:12px">
        <a class="btn" href="#" onclick="window.print(); return false;">Cetak / Simpan sebagai PDF</a>
        <a class="btn" href="/absensi_sekolah/pages/riwayat.php" style="background:#6c757d;margin-left:8px">Kembali ke Riwayat</a>
      </div>
    </body>
    </html>
    <?php
    exit;
}
