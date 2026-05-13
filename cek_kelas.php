<?php
require_once __DIR__ . '/config/koneksi.php';

echo "<h3>Debug: Cek Tabel Kelas</h3>";

try {
    // Cek apakah tabel kelas ada
    $tables = $pdo->query("SHOW TABLES")->fetchAll();
    echo "<p>Tabel-tabel di database:</p>";
    echo "<ul>";
    foreach($tables as $t) {
        echo "<li>" . reset($t) . "</li>";
    }
    echo "</ul>";
    
    // Cek struktur tabel kelas
    echo "<p><strong>Struktur tabel kelas:</strong></p>";
    $cols = $pdo->query("DESCRIBE kelas")->fetchAll();
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach($cols as $c) {
        echo "<tr><td>{$c[0]}</td><td>{$c[1]}</td><td>{$c[2]}</td><td>{$c[3]}</td></tr>";
    }
    echo "</table>";
    
    // Cek jumlah data kelas
    $count = $pdo->query("SELECT COUNT(*) as cnt FROM kelas")->fetch();
    echo "<p><strong>Jumlah data kelas: " . $count['cnt'] . "</strong></p>";
    
    // Tampilkan data kelas
    $kelas = $pdo->query("SELECT * FROM kelas")->fetchAll();
    if(count($kelas) > 0) {
        echo "<p><strong>Data kelas:</strong></p>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Nama Kelas</th></tr>";
        foreach($kelas as $k) {
            echo "<tr><td>{$k['id']}</td><td>{$k['nama_kelas']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red;'><strong>BELUM ADA DATA KELAS!</strong></p>";
        echo "<p>Silakan masukkan kelas baru di <a href='/absensi_sekolah/pages/setup_kelas.php'>halaman setup kelas</a></p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
