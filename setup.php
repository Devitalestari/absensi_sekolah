<?php
// Setup database
require_once __DIR__ . '/config/koneksi.php';

echo "<h2>Setup Database</h2>";

$sqlStatements = [
    "CREATE DATABASE IF NOT EXISTS sekolah_absensi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
    "USE sekolah_absensi",
    "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nama VARCHAR(100) NOT NULL,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100),
        password VARCHAR(255) NOT NULL,
        role ENUM('guru', 'admin') DEFAULT 'guru',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS kelas (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nama_kelas VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS siswa (
        id INT PRIMARY KEY AUTO_INCREMENT,
        kelas_id INT NOT NULL,
        nis VARCHAR(20),
        nama VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS absensi (
        id INT PRIMARY KEY AUTO_INCREMENT,
        kelas_id INT NOT NULL,
        siswa_id INT NOT NULL,
        mapel VARCHAR(100),
        tanggal DATE NOT NULL,
        status ENUM('Hadir', 'Sakit', 'Izin', 'Alfa') DEFAULT 'Hadir',
        keterangan TEXT,
        dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
        FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS jurnal (
        id INT PRIMARY KEY AUTO_INCREMENT,
        kelas_id INT NOT NULL,
        guru_id INT,
        tanggal DATE NOT NULL,
        mapel VARCHAR(100),
        topik VARCHAR(255),
        tujuan TEXT,
        kegiatan TEXT,
        evaluasi TEXT,
        lampiran VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
        FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
    )",
    "CREATE TABLE IF NOT EXISTS riwayat (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT,
        aksi VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )"
];

try {
    // Jalankan DDL statements
    foreach ($sqlStatements as $statement) {
        if (!empty(trim($statement))) {
            $pdo->exec($statement);
            echo "<p style='color:green;'>✓ Query berhasil dijalankan</p>";
        }
    }
    
    // Cek apakah kelas sudah ada
    $result = $pdo->query("SELECT COUNT(*) as cnt FROM kelas")->fetch();
    if ($result['cnt'] == 0) {
        // Insert data dummy
        $pdo->exec("INSERT INTO kelas (nama_kelas) VALUES 
            ('10 IPA 1'), ('10 IPA 2'), ('10 IPS 1'), ('11 IPA 1'), ('11 IPS 1')");
        echo "<p style='color:green;'>✓ Data kelas berhasil ditambahkan</p>";
    }
    
    // Verifikasi
    $kelas = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas")->fetchAll();
    echo "<p style='color:green;'><strong>Total Kelas: " . count($kelas) . "</strong></p>";
    echo "<ul>";
    foreach($kelas as $k) {
        echo "<li>" . htmlspecialchars($k['nama_kelas']) . "</li>";
    }
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
