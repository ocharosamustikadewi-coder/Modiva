<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak");
}

$backupDir = __DIR__ . "/backups/";
$file = basename($_GET['file']);

$filePath = $backupDir . $file;

if (file_exists($filePath)) {
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . $file . '"');
    readfile($filePath);
    exit;
} else {
    echo "File tidak ditemukan.";
}
