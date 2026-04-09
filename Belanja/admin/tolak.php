<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn,
    "UPDATE transaksi SET status='ditolak' WHERE id='$id'"
);

header("Location: transaksi.php");
