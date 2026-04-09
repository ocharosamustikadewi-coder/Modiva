<?php
include "../config/database.php";

$id = $_GET['id'];

// ubah status dulu
mysqli_query($conn,"
    UPDATE transaksi
    SET status='terverifikasi'
    WHERE id='$id'
");

// 🔥 WAJIB: kurangi stok
$detail = mysqli_query($conn,"
    SELECT * FROM detail_transaksi
    WHERE transaksi_id='$id'
");

while($d = mysqli_fetch_assoc($detail)){
    mysqli_query($conn,"
        UPDATE produk
        SET stok = stok - {$d['jumlah']}
        WHERE id = {$d['produk_id']}
    ");
}

header("Location: transaksi.php");
