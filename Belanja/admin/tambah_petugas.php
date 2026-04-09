<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $no_hp    = $_POST['no_hp'];
    $password = $_POST['password'];
    $status   = $_POST['status'];

    mysqli_query($conn, "INSERT INTO users
        (nama,email,no_hp,password,role,status)
        VALUES
        ('$nama','$email','$no_hp','$password','petugas','$status')");

    header("Location: user.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Petugas</title>
<style>
body{font-family:Arial;background:#f4f6f9;}
.container{width:60%;margin:40px auto;}
.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
input, select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}
button{
    background:#27ae60;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="container">
<div class="card">

<h2>Tambah Petugas</h2>

<form method="POST">

<input type="text" name="nama" placeholder="Nama Lengkap" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="no_hp" placeholder="Nomor HP" required>
<input type="password" name="password" placeholder="Password" required>

<select name="status">
    <option value="aktif">Aktif</option>
    <option value="nonaktif">Nonaktif</option>
</select>

<button type="submit" name="simpan">Simpan</button>

</form>

</div>
</div>

</body>
</html>
