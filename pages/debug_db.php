<?php
// Test koneksi dan struktur tabel
require_once __DIR__ . '/../config/koneksi.php';

echo "<h2>Debug: Status Database</h2>";

try {
    // Cek tabel apa saja yang ada
    $result = $pdo->query("SHOW TABLES")->fetchAll();
    echo "<p>Tabel yang ada:</p>";
    echo "<ul>";
    foreach($result as $row) {
        $tableName = array_values($row)[0];
        echo "<li>" . htmlspecialchars($tableName) . "</li>";
    }
    echo "</ul>";
    
    // Cek struktur tabel kelas jika ada
    if(in_array('kelas', array_column($result, 'Tables_in_sekolah_absensi'))) {
        echo "<p>Tabel 'kelas' ditemukan</p>";
        $klassStruktur = $pdo->query("DESCRIBE kelas")->fetchAll();
        echo "<pre>";
        print_r($klassStruktur);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>Tabel 'kelas' TIDAK ditemukan</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
