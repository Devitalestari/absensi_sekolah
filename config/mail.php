<?php
// config/mail.php
// Isi sesuai SMTP milikmu. Jika belum mau aktifkan, biarkan data kosong.
return [
    'host' => 'smtp.example.com',
    'username' => 'you@example.com',
    'password' => 'secret',
    'port' => 587,
    'from_email' => 'no-reply@sekolah.local',
    'from_name' => 'Absensi Sekolah',
    'smtp_secure' => 'tls' // or 'ssl' or ''
];
