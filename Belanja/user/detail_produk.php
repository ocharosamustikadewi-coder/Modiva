<?php
session_start();
require_once "../config/database.php";

// proteksi login user
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// ambil produk
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$produk = mysqli_fetch_assoc($query);

if(!$produk){
    echo "Produk tidak ditemukan";
    exit;
}

$namaUser = $_SESSION['nama'] ?? 'User';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>
    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f5f7fa;
        }

        /* NAVBAR */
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
            gap:18px;
        }

        .navbar a{
            color:white;
            text-decoration:none;
            font-weight:500;
        }

        .user-name{
            background:#1d5fa7;
            padding:6px 12px;
            border-radius:20px;
        }

        /* DETAIL */
        .container{
            padding:40px;
            display:flex;
            gap:40px;
        }

        .img-box img{
            width:350px;
            border-radius:12px;
        }

        .detail-box{
            max-width:500px;
        }

        .harga{
            font-size:24px;
            color:#0d3b66;
            font-weight:bold;
        }

        .btn{
            display:inline-block;
            margin-top:15px;
            padding:12px 20px;
            border-radius:8px;
            text-decoration:none;
            color:white;
            font-weight:bold;
        }

        .btn-cart{
            background:#1d5fa7;
        }

        .btn-buy{
            background:#28a745;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div><b>MoDiva</b></div>

    <div class="nav-right">
        <a href="keranjang.php">🛒</a>

        <a href="profil.php" class="user-name">
            👤 <?= htmlspecialchars($namaUser); ?>
        </a>

        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="img-box">
        <img src="../uploads/<?= $produk['foto']; ?>">
    </div>

    <div class="detail-box">
        <h2><?= $produk['nama_produk']; ?></h2>

        <p class="harga">
            Rp <?= number_format($produk['harga'] * 1000,0,',','.'); ?>
        </p>

        <p>
            Stok: <b><?= $produk['stok']; ?></b>
        </p>

        <p>
            <?= $produk['deskripsi'] ?? 'Tidak ada deskripsi'; ?>
        </p>

        <?php if($produk['stok'] > 0){ ?>

    <!-- tambah keranjang -->
    <form action="tambah_keranjang.php" method="POST">
        <input type="hidden" name="id_produk" value="<?= $produk['id']; ?>">
        <button type="submit" class="btn btn-cart">
            + Keranjang
        </button>
    </form>

    <!-- beli sekarang -->
    <a href="checkout.php?beli=<?= $produk['id']; ?>" class="btn btn-buy">
        ⚡ Beli Sekarang
    </a>

    <?php } else { ?>

        <p style="color:red;font-weight:bold;">Stok Habis</p>

        <button class="btn btn-cart" style="background:gray;cursor:not-allowed;" disabled>
            + Keranjang
        </button>

        <button class="btn btn-buy" style="background:gray;cursor:not-allowed;" disabled>
            ⚡ Beli Sekarang
        </button>

    <?php } ?>

    </div>

</div>

</body>
</html>
