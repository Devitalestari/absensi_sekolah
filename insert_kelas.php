<?php
require_once __DIR__ . '/config/koneksi.php';

echo "<h3>Insert Data Kelas Contoh</h3>";

try {
    // Data kelas contoh
    $kelasData = [
        ['nama_kelas' => '10 IPA 1'],
        ['nama_kelas' => '10 IPA 2'],
        ['nama_kelas' => '10 IPS 1'],
        ['nama_kelas' => '11 IPA 1'],
        ['nama_kelas' => '11 IPS 1'],
        ['nama_kelas' => '12 IPA 1'],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO kelas (nama_kelas) VALUES (?)");
    
    $count = 0;
    foreach($kelasData as $k) {
        $stmt->execute([$k['nama_kelas']]);
        $count++;
        echo "<p>✓ Ditambahkan: " . htmlspecialchars($k['nama_kelas']) . "</p>";
    }
    
    echo "<hr>";
    echo "<p style='color:green; font-weight:bold;'>Berhasil menambahkan $count kelas!</p>";
    echo "<p><a href='/absensi_sekolah/pages/setup_kelas.php' class='btn btn-primary'>Lihat Daftar Kelas</a></p>";
    
} catch(Exception $e) {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
