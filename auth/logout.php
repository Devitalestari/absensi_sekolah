<?php
// auth/logout.php
session_start();
session_unset();
session_destroy();
header("Location: /absensi_sekolah/auth/login.php");
exit;
