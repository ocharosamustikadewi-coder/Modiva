<?php
session_start();
require_once "config/database.php";

// Ambil produk terbaru
$produkTerbaru = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 4");

// Ambil produk terlaris
$produkTerlaris = mysqli_query($conn, "SELECT * FROM produk ORDER BY terjual DESC LIMIT 4");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Belanja Online</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f5f7fa;
        }

        /* NAVBAR */
        .navbar {
            background: #0d3b66;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .search-box input {
            padding: 7px;
            border-radius: 5px;
            border: none;
        }

        .navbar{
            background:#0d3b66;
            color:white;
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .search-box input{
            padding:7px 12px;
            border-radius:20px;
            border:none;
            outline:none;
            width:200px;
        }

        .cart-icon{
            font-size:20px;
            text-decoration:none;
            color:white;
        }

        .cart-icon:hover{
            transform:scale(1.1);
        }

        .disabled{
            opacity:0.7;
            cursor:not-allowed;
        }


        /* HERO */
        .hero {
            background: linear-gradient(135deg,#1d5fa7,#0d3b66);
            color: white;
            padding: 80px 40px;
            text-align: center;
        }

        .hero h1 {
            font-size: 40px;
        }

        .btn-login {
            padding: 10px 20px;
            background: white;
            color: #0d3b66;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        /* PRODUK SECTION */
        .section {
            padding: 40px;
        }

        .produk-container {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card h4 {
            margin: 10px 0;
        }

        .btn-cart {
            background: #1d5fa7;
            color: white;
            padding: 8px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .kategori {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .kategori a {
            background: #e3ecf5;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            color: #0d3b66;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <b>MoDiva</b>
    </div>

    <div class="nav-right">

        <!-- SEARCH BOX -->
        <form action="produk.php" method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari produk...">
        </form>

        <!-- ICON TROLI -->
            <a href="login.php" class="cart-icon disabled" 
               onclick="alert('Silakan login terlebih dahulu!')">
                🛒
            </a>

        <!-- LOGIN / USER -->
        <a href="login.php">Masuk</a>
    </div>
</div>


<!-- HERO -->
<div class="hero">
    <h1>Belanja Fashion Terbaik Untuk Kamu</h1>
    <p>Dapatkan produk terbaru dan terlaris dengan harga terbaik</p>
    <br>
    <a href="login.php" class="btn-login">Mulai Belanja</a>
</div>

<!-- KATEGORI -->
<div class="section">
    <h2>Kategori Produk</h2>
    <div class="kategori">
        <a href="#">Tas</a>
        <a href="#">Sepatu</a>
        <a href="#">Dompet</a>
        <a href="#">Jam Tangan</a>
    </div>
</div>

<!-- PRODUK TERLARIS -->
<div class="section">
    <h2>Produk Terlaris</h2>
    <div class="produk-container">
        <?php while($row = mysqli_fetch_assoc($produkTerlaris)): ?>
        <div class="card">
            <img src="uploads/<?php echo $row['foto']; ?>" alt="">
            <h4><?= $row['nama_produk']; ?></h4>
            <p>Rp <?= number_format($row['harga'] * 1000, 0, ',', '.'); ?></p>

            <form action="login.php">
                <button class="btn-cart">Tambah ke Keranjang</button>
            </form>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- PRODUK TERBARU -->
<div class="section">
    <h2>Produk Terbaru</h2>
    <div class="produk-container">
        <?php while($row = mysqli_fetch_assoc($produkTerbaru)): ?>
        <div class="card">
            <img src="uploads/<?php echo $row['foto']; ?>" alt="">
            <h4><?= $row['nama_produk']; ?></h4>
            <p>Rp <?= number_format($row['harga'] * 1000, 0, ',', '.'); ?></p>

            <form action="login.php">
                <button class="btn-cart">Tambah ke Keranjang</button>
            </form>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
