<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn,"
    UPDATE transaksi 
    SET status='selesai'
    WHERE id='$id'
");

header("Location: transaksi.php");
