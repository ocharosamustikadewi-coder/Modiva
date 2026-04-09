<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

// ambil data dulu
$data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT foto FROM produk WHERE id='$id'"));

$foto = $data['foto'];

// hapus file foto
if (file_exists("../uploads/".$foto)) {
    unlink("../uploads/".$foto);
}

// hapus data dari database
mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

header("Location: produk.php");
