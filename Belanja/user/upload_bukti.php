<?php
session_start();
require_once "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

if(isset($_POST['upload'])){
    $nama_file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    move_uploaded_file($tmp, "../assets/bukti/".$nama_file);

    mysqli_query($conn,"UPDATE transaksi 
        SET bukti='$nama_file',
            status='Menunggu Konfirmasi'
        WHERE id='$id'");

    header("Location: riwayat.php");
    exit;
}
?>

<h2>Upload Bukti Pembayaran</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="bukti" required>
    <br><br>
    <button name="upload">Upload</button>
</form>
