<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$jenis = $_GET['jenis'] ?? 'transaksi';
$mulai = $_GET['mulai'] ?? '';
$hingga = $_GET['hingga'] ?? '';

$where = "";

if($mulai && $hingga){
    $where = "WHERE DATE(tanggal)
              BETWEEN '$mulai' AND '$hingga'";
}

/* ==========================
   QUERY BERDASARKAN JENIS
========================== */

if($jenis == "transaksi"){
    $query = "SELECT t.*, u.nama 
              FROM transaksi t
              JOIN users u ON t.user_id = u.id
              $where
              ORDER BY t.tanggal DESC";
}

elseif($jenis == "penjualan"){
    $query = "SELECT p.nama_produk,
              SUM(d.jumlah) as total_terjual,
              SUM(d.subtotal) as total_pendapatan
              FROM detail_transaksi d
              JOIN produk p ON d.produk_id = p.id
              JOIN transaksi t ON d.transaksi_id = t.id
              ".($where ? "WHERE DATE(t.tanggal) 
              BETWEEN '$mulai' AND '$hingga'" : "")."
              GROUP BY p.id";
}

elseif($jenis == "stok"){
    $query = "SELECT * FROM produk";
}

/* ======================
   SUMMARY DATA
====================== */

// Total Penjualan (status selesai)
$q_penjualan = mysqli_query($conn,"
    SELECT SUM(total) as total
    FROM transaksi
    WHERE status='terverifikasi'
");
$d_penjualan = mysqli_fetch_assoc($q_penjualan);
$total_penjualan = $d_penjualan['total'] ?? 0;

// Total Transaksi
$q_transaksi = mysqli_query($conn,"SELECT COUNT(*) as total FROM transaksi");
$d_transaksi = mysqli_fetch_assoc($q_transaksi);
$total_transaksi = $d_transaksi['total'] ?? 0;

// Produk Stok Tipis (stok < 5)
$q_stok = mysqli_query($conn,"SELECT COUNT(*) as total FROM produk WHERE stok < 5");
$d_stok = mysqli_fetch_assoc($q_stok);
$total_stok_tipis = $d_stok['total'] ?? 0;

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan</title>
<style>
body{font-family:Arial;background:#f4f6f9;}

.navbar{
    background:#2c3e50;
    color:white;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.hamburger{
    font-size:24px;
    cursor:pointer;
}

/* Sidebar */
.sidebar{
    position:fixed;
    top:0;
    right:-250px;
    width:250px;
    height:100%;
    background:#34495e;
    padding-top:60px;
    transition:0.3s;
    z-index:1000;
}

.sidebar a{
    display:block;
    padding:15px;
    color:white;
    text-decoration:none;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.sidebar a:hover{
    background:#2c3e50;
}

.sidebar.active{
    right:0;
}

.container.shift{
    margin-right:250px;
    transition:0.3s;
}

.container{width:95%;margin:auto;}

.summary{
    display:flex;
    gap:20px;
    margin:25px 0;
}

.card{
    flex:1;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
    text-align:center;
    position:relative;
}

.card::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    width:6px;
    height:100%;
    border-radius:10px 0 0 10px;
}

.card.penjualan::before{
    background:#00bcd4;
}

.card.transaksi::before{
    background:#F875AA;
}

.card.stok::before{
    background:#27ae60;
}

.card h1{
    margin:0;
    font-size:28px;
}

.card p{
    margin-top:8px;
    color:#555;
}

.menu{
    display:flex;
    gap:15px;
    margin:20px 0;
}

.menu a{
    padding:10px 15px;
    text-decoration:none;
    background:#3498db;
    color:white;
    border-radius:6px;
}

.filter{
    margin:15px 0;
}

input{
    padding:8px;
    margin-right:10px;
}

button{
    padding:8px 12px;
    background:#27ae60;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-top:20px;
}

th, td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#2c3e50;
    color:white;
}
.badge{
    padding:6px 12px;
    border-radius:20px;
    color:white;
    font-size:12px;
    font-weight:bold;
}

.badge.warning{ background:#f39c12; }
.badge.success{ background:#27ae60; }
.badge.danger{ background:#e74c3c; }

</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <b>Admin Panel</b>
    </div>

    <div class="hamburger" onclick="toggleMenu()">
        ☰
    </div>
</div>

<div class="sidebar" id="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="produk.php">Produk</a>
    <a href="user.php">User & Petugas</a>
    <a href="laporan.php">Laporan</a>
    <a href="restore.php">Restore Data</a>
    <a href="backup.php">Backup Data</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<h2>Halaman Laporan</h2>
<p>Kelola dan Unduh Laporan Transaksi, Penjualan dan Stok Secara Berkala Untuk Analisis Bisnis</p>

<div class="summary">

    <div class="card penjualan">
        <h1>Rp <?= number_format($total_penjualan); ?></h1>
        <p>Total Penjualan</p>
    </div>

    <div class="card transaksi">
        <h1><?= $total_transaksi; ?></h1>
        <p>Total Transaksi</p>
    </div>

    <div class="card stok">
        <h1><?= $total_stok_tipis; ?></h1>
        <p>Produk Stok Tipis</p>
    </div>

</div>

<div class="menu">
    <a href="?jenis=penjualan">Laporan Penjualan</a>
    <a href="?jenis=transaksi">Laporan Transaksi</a>
    <a href="?jenis=stok">Laporan Stok</a>
</div>

<form method="GET" class="filter">
    <input type="hidden" name="jenis" value="<?= $jenis; ?>">
    Mulai:
    <input type="date" name="mulai" value="<?= $mulai; ?>">
    Hingga:
    <input type="date" name="hingga" value="<?= $hingga; ?>">
    <button type="submit">Filter</button>
</form>

<table>

<?php if($jenis=="transaksi"){ ?>
<tr>
<th>ID Transaksi</th>
<th>Pelanggan</th>
<th>Tanggal</th>
<th>Total Pembayaran</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['nama']; ?></td>
<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
<td>Rp <?= number_format($row['total'],0,',','.'); ?></td>
<td><?= ucwords($row['status']); ?></td>
</tr>
<?php } ?>

<?php } elseif($jenis=="penjualan"){ ?>

<tr>
<th>Nama Produk</th>
<th>Total Terjual</th>
<th>Total Pendapatan</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $row['nama_produk']; ?></td>
<td><?= $row['total_terjual']; ?></td>
<td><?= number_format($row['total_pendapatan'] * 1000,0,',','.'); ?></td>
</tr>
<?php } ?>

<?php } elseif($jenis=="stok"){ ?>

<tr>
<th>Nama Produk</th>
<th>Stok</th>
<th>Harga</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $row['nama_produk']; ?></td>
<td><?= $row['stok']; ?></td>
<td>Rp <?= number_format($row['harga'] * 1000,0,',','.'); ?></td>
</tr>
<?php } ?>

<?php } ?>

</table>

</div>

<script>
function toggleMenu(){
    var sidebar = document.getElementById("sidebar");
    var container = document.querySelector(".container");

    sidebar.classList.toggle("active");
    container.classList.toggle("shift");
}
</script>

</body>
</html>
