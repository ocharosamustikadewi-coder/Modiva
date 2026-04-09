<?php
session_start();

// hapus semua data session
session_unset();
session_destroy();

// kembali ke halaman login admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas'){
    header("Location: ../login.php");
    exit;
}
exit;
