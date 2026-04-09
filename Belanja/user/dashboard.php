<?php
session_start();
require_once "../config/database.php";

// proteksi login user
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$namaUser = $_SESSION['nama'] ?? 'User';

$kategori = $_GET['kategori'] ?? '';

if($kategori){
    $query = mysqli_query($conn,
        "SELECT * FROM produk WHERE kategori='$kategori'");
} else {
    $query = mysqli_query($conn,
        "SELECT * FROM produk");
}

// produk terbaru
$produkTerbaru = mysqli_query($conn,
    "SELECT * FROM produk ORDER BY id DESC LIMIT 4"
);

// produk terlaris
$produkTerlaris = mysqli_query($conn,
    "SELECT * FROM produk ORDER BY terjual DESC LIMIT 4"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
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

        .search-box input{
            padding:7px 12px;
            border-radius:20px;
            border:none;
            outline:none;
            width:200px;
        }

        .cart-icon{
            font-size:20px;
        }

        .user-name{
            background:#1d5fa7;
            padding:6px 12px;
            border-radius:20px;
        }

        /* SECTION */
        .section{
            padding:40px;
        }

        .produk-container{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:20px;
        }

        .card{
            background:white;
            padding:15px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            text-align:center;
        }

        .card img{
            width:100%;
            height:180px;
            object-fit:cover;
            border-radius:8px;
        }

        .btn-cart{
            background:#1d5fa7;
            color:white;
            padding:8px 12px;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        .kategori{
            display:flex;
            gap:15px;
            margin-top:20px;
        }

        .kategori a{
            background:#e3ecf5;
            padding:8px 15px;
            border-radius:20px;
            text-decoration:none;
            color:#0d3b66;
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

        <!-- SEARCH -->
        <form action="../produk.php" method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari produk...">
        </form>

        <!-- KERANJANG -->
        <a href="keranjang.php" class="cart-icon">🛒</a>

        <!-- NAMA USER -->
        <a href="profil.php" class="user-name">
            👤 <?= htmlspecialchars($namaUser); ?>
        </a>

        <!-- LOGOUT -->
        <a href="logout.php">Logout</a>

    </div>
</div>

<!-- KATEGORI -->
<div class="section">
    <h2>Kategori Produk</h2>
    <div class="kategori">
        <a href="?kategori=Tas">Tas</a>
        <a href="?kategori=Sepatu">Sepatu</a>
        <a href="?kategori=Dompet">Dompet</a>
        <a href="?kategori=Jam tangan">Jam Tangan</a>
    </div>
    <?php if($kategori): ?>
    <div class="section">
        <h2>Hasil Kategori: <?= htmlspecialchars($kategori); ?></h2>
        <div class="produk-container">

            <?php while($row = mysqli_fetch_assoc($query)): ?>
            <div class="card">
                <a href="detail_produk.php?id=<?= $row['id']; ?>" style="text-decoration:none; color:black;">
                    <img src="../uploads/<?= $row['foto']; ?>">
                    <h4><?= $row['nama_produk']; ?></h4>
                    <p>Rp <?= number_format($row['harga'] * 1000,0,',','.'); ?></p>
                </a>
            </div>
            <?php endwhile; ?>

        </div>
    </div>
    <?php endif; ?>

</div>

<!-- PRODUK TERLARIS -->
<div class="section">
    <h2>Produk Terlaris</h2>
    <div class="produk-container">
        <?php while($row = mysqli_fetch_assoc($produkTerlaris)): ?>
        <div class="card">
            <a href="detail_produk.php?id=<?= $row['id']; ?>" style="text-decoration:none; color:black;">
                <img src="../uploads/<?php echo $row['foto']; ?>">
                <h4><?= $row['nama_produk']; ?></h4>
                <p>Rp <?= number_format($row['harga'] * 1000,0,',','.'); ?></p>
            </a>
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
            <a href="detail_produk.php?id=<?= $row['id']; ?>" style="text-decoration:none; color:black;">
                <img src="../uploads/<?php echo $row['foto']; ?>">
                <h4><?= $row['nama_produk']; ?></h4>
                <p>Rp <?= number_format($row['harga'] * 1000,0,',','.'); ?></p>
            </a>
        </div>

        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
