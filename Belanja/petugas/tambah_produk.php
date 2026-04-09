<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas'){
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

    $foto      = $_FILES['foto']['name'];
    $tmp       = $_FILES['foto']['tmp_name'];
    $nama_file = time() . "_" . $foto;

    move_uploaded_file($tmp, "../uploads/".$nama_file);

    mysqli_query($conn, "INSERT INTO produk
        (nama_produk, kategori, harga, stok, foto)
        VALUES
        ('$nama','$kategori','$harga','$stok','$nama_file')");

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:80%;
    margin:40px auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:20px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

input[type=text],
input[type=number],
input[type=file]{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

label{
    font-weight:bold;
}

.preview{
    margin-top:10px;
}

.preview img{
    width:120px;
    border-radius:8px;
    border:1px solid #ddd;
}

.button-group{
    margin-top:25px;
}

.btn{
    padding:10px 18px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

.btn-save{
    background:#27ae60;
    color:white;
}

.btn-back{
    background:#7f8c8d;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:6px;
}

@media(max-width:768px){
    .form-grid{
        grid-template-columns:1fr;
    }
}
</style>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('previewNew');
        output.src = reader.result;
        output.style.display = "block";
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</head>
<body>

<div class="container">
<div class="card">

<h2>Tambah Produk</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<div class="form-group">
    <label>Nama Produk</label>
    <input type="text" name="nama" required>
</div>

<div class="form-group">
    <label>Kategori</label>
    <input type="text" name="kategori" required>
</div>

<div calss="form-group">
    <label>Deskripsi Produk</label>
    <textarea name="deskripsi" rows="4" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;"></textarea>
</div>

<div class="form-group">
    <label>Harga</label>
    <input type="number" name="harga" required>
</div>

<div class="form-group">
    <label>Stok</label>
    <input type="number" name="stok" required>
</div>

</div>

<br>

<label>Upload Foto Produk</label>
<input type="file" name="foto" required onchange="previewImage(event)">

<div class="preview">
    <img id="previewNew" style="display:none;">
</div>

<div class="button-group">
    <button type="submit" name="simpan" class="btn btn-save">
        Simpan Produk
    </button>
    <a href="produk.php" class="btn-back">Kembali</a>
</div>

</form>

</div>
</div>

</body>
</html>
