<?php
session_start();
require_once "config/database.php";

$cari = $_GET['cari'] ?? '';

if($cari){
    $result = mysqli_query($conn,
        "SELECT * FROM produk 
         WHERE nama_produk LIKE '%$cari%'");
} else {
    $result = mysqli_query($conn,
        "SELECT * FROM produk");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Semua Produk</title>
<style>
body{font-family:Arial;background:#f5f5f5;}
.container{padding:40px;}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.card{background:white;padding:15px;border-radius:8px;text-align:center;}
.card img{width:100%;height:180px;object-fit:cover;}
button{background:#0d3b66;color:white;padding:8px;border:none;border-radius:5px;}
</style>
</head>
<body>

<div class="container">
<h2>Semua Produk</h2>

<div class="grid">
<?php while($row=mysqli_fetch_assoc($result)): ?>
<div class="card">
<img src="uploads/<?= $row['foto']; ?>">
<h4><?= $row['nama_produk']; ?></h4>
<p>Rp <?= number_format($row['harga'] * 1000,0,',','.'); ?></p>

<?php if(isset($_SESSION['user_id'])): ?>
<form action="user/tambah_keranjang.php" method="POST">
    <input type="hidden" name="id_produk" value="<?= $row['id']; ?>">
    <button type="submit">+ Keranjang</button>
</form>
<?php else: ?>
<a href="login.php"><button>Login untuk Belanja</button></a>
<?php endif; ?>

</div>
<?php endwhile; ?>
</div>
</div>

</body>
</html>
