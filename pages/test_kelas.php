<?php
require_once __DIR__ . '/../config/koneksi.php';

echo "<h2>Debug: Cek Data Kelas</h2>";

try {
    $kelas = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas")->fetchAll();
    echo "<p>Jumlah kelas: " . count($kelas) . "</p>";
    
    if(count($kelas) > 0) {
        echo "<ul>";
        foreach($kelas as $k) {
            echo "<li>ID: " . $k['id'] . " - Nama: " . htmlspecialchars($k['nama_kelas']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red;'>Tidak ada data kelas</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
