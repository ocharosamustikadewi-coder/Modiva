<?php
session_start();
require_once "../config/database.php";

if(!isset($_POST['id_produk'])){
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_POST['id_produk'];

// cek produk + stok
$cek = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($cek);

if(!$data){
    header("Location: dashboard.php");
    exit;
}

// ❗ stok habis
if($data['stok'] <= 0){
    echo "<script>alert('Stok produk habis!');window.location='dashboard.php';</script>";
    exit;
}

// buat keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// ❗ cek agar tidak melebihi stok
$qty_sekarang = $_SESSION['keranjang'][$id] ?? 0;

if($qty_sekarang >= $data['stok']){
    echo "<script>alert('Jumlah melebihi stok!');window.location='keranjang.php';</script>";
    exit;
}

// tambah qty
$_SESSION['keranjang'][$id] = $qty_sekarang + 1;

header("Location: keranjang.php");
exit;
