<?php
require_once __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json');

try{
    $rows = $pdo->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas")->fetchAll();
    echo json_encode($rows);
}catch(Exception $e){
    echo json_encode([]);
}
