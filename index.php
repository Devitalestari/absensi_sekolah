<?php
// index.php
session_start();
if(isset($_SESSION['user'])){
    header("Location: /absensi_sekolah/pages/dashboard.php");
    exit;
}else{
    header("Location: /absensi_sekolah/auth/login.php");
    exit;
}
