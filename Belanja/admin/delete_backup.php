<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak");
}

$backupDir = __DIR__ . "/backups/";
$file = basename($_GET['file']);
$filePath = $backupDir . $file;

if (file_exists($filePath)) {
    unlink($filePath);
}

header("Location: backup.php");
exit;
