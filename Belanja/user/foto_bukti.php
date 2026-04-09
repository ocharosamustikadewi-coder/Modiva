<?php
session_start();
require_once "../config/database.php";

if (isset($_POST['upload'])) {

    $id_transaksi = $_POST['id_transaksi'];

    $namaFile = $_FILES['bukti']['name'];
    $tmpFile  = $_FILES['bukti']['tmp_name'];

    if ($namaFile != "") {

        // bikin nama unik (WAJIB biar tidak ketimpa)
        $ext = pathinfo($namaFile, PATHINFO_EXTENSION);
        $namaBaru = time() . '_' . uniqid() . '.' . $ext;

        // pindahkan file
        move_uploaded_file($tmpFile, "../uploads/bukti/" . $namaBaru);

        // 🔥 UPDATE DATABASE (INI YANG SERING KETINGGALAN)
        mysqli_query($conn, "
            UPDATE transaksi 
            SET bukti_pembayaran='$namaBaru'
            WHERE id='$id_transaksi'
        ");

        echo "<script>alert('Upload berhasil');location='profil.php';</script>";
    }
}
