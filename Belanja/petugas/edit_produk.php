<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM produk WHERE id='$id'"));

if (isset($_POST['update'])) {

    $nama     = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];

    if ($_FILES['foto']['name'] != "") {

        $foto_lama = $data['foto'];

        if (file_exists("../uploads/".$foto_lama)) {
            unlink("../uploads/".$foto_lama);
        }

        $foto      = $_FILES['foto']['name'];
        $tmp       = $_FILES['foto']['tmp_name'];
        $nama_file = time() . "_" . $foto;

        move_uploaded_file($tmp, "../uploads/".$nama_file);

        mysqli_query($conn, "UPDATE produk SET
        nama_produk='$nama',
        kategori='$kategori',
        deskripsi='$deskripsi',
        harga='$harga',
        stok='$stok',
        foto='$nama_file'
        WHERE id='$id'");
    } else {

        mysqli_query($conn, "UPDATE produk SET
        nama_produk='$nama',
        kategori='$kategori',
        deskripsi='$deskripsi',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'");
    }

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>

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
    margin-top:20px;
}

.btn{
    padding:10px 18px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

.btn-update{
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

<h2>Edit Produk</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<div class="form-group">
    <label>Nama Produk</label>
    <input type="text" name="nama" value="<?= $data['nama_produk']; ?>" required>
</div>

<div class="form-group">
    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= $data['kategori']; ?>" required>
</div>

<div class="form-group">
    <label>Deskripsi Produk</label>
    <textarea name="deskripsi" rows="4" style="padding:10px;border:1px solid #ccc;border-radius:6px;"><?= $data['deskripsi']; ?></textarea>
</div>

<div class="form-group">
    <label>Harga</label>
    <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
</div>

<div class="form-group">
    <label>Stok</label>
    <input type="number" name="stok" value="<?= $data['stok']; ?>" required>
</div>

</div>

<br>

<label>Foto Lama</label>
<div class="preview">
    <img src="../uploads/<?= $data['foto']; ?>">
</div>

<br>

<label>Ganti Foto</label>
<input type="file" name="foto" onchange="previewImage(event)">

<div class="preview">
    <img id="previewNew" style="display:none;">
</div>

<div class="button-group">
    <button type="submit" name="update" class="btn btn-update">
        Update Produk
    </button>
    <a href="produk.php" class="btn-back">Kembali</a>
</div>

</form>

</div>
</div>

</body>
</html>
