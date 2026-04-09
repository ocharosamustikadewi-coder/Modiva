<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

// ================== STATISTIK ==================

$totalProduk = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM produk"));

$stokTipis = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM produk WHERE stok <= 5"));

$tambahHariIni = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM produk WHERE DATE(created_at)=CURDATE()"));

$updateHariIni = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM produk WHERE DATE(updated_at)=CURDATE()"));

// ================== FILTER ==================

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$query = "SELECT * FROM produk WHERE 1=1";

if ($cari != '') {
    $query .= " AND nama_produk LIKE '%$cari%'";
}

if ($kategori != '') {
    $query .= " AND kategori='$kategori'";
}

$query .= " ORDER BY id DESC";

$produk = mysqli_query($conn, $query);

// ambil daftar kategori unik
$kategoriList = mysqli_query($conn, "SELECT DISTINCT kategori FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Produk</title>
<style>

body{font-family:Arial;background:#f4f6f9}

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

.container{width:95%;margin:20px auto}

/* STATISTIK */
.statistik{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.box{
    flex:1;
    padding:20px;
    background:white;
    box-shadow:0 0 5px #ccc;
    text-align:center;
    border-radius:6px;
}

.box:nth-child(1){border-left:5px solid #27ae60;}
.box:nth-child(2){border-left:5px solid #2980b9;}
.box:nth-child(3){border-left:5px solid #DE1A58;}
.box:nth-child(4){border-left:5px solid #8e44ad;}

/* FILTER */
.filter{
    margin-bottom:15px;
}

input, select{
    padding:8px;
    margin-right:10px;
}

button{
    padding:8px 12px;
    background:#2c3e50;
    color:white;
    border:none;
    cursor:pointer;
}

/* TABEL */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    font-size:14px;
}

th{
    background:#2f4858;
    color:white;
    padding:12px 8px;
    border:1px solid #ddd;
}

td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

img{
    width:50px;
    height:50px;
    object-fit:cover;
    border-radius:5px;
}

a.btn{
    padding:5px 8px;
    text-decoration:none;
    color:white;
    border-radius:4px;
    font-size:12px;
}

.box.tambah{
    display:flex;
    align-items:center;
    justify-content:center;
    border-left:5px solid #27ae60;
}

.btnTambah{
    background:#27ae60;
    color:white;
    padding:12px 20px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.edit{background:orange}
.delete{background:red}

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

<h2>Kelola Produk</h2>
<p>Manajemen Stok Produk Untuk Seluruh Kategori</p>

<!-- STATISTIK -->
<div class="statistik">
    <div class="box tambah">
    <a href="tambah_produk.php" class="btnTambah">
        + Tambah Produk
    </a>
    </div>

    <div class="box">
        <h3><?= $totalProduk['total']; ?></h3>
        <p>Total Produk</p>
    </div>

    <div class="box">
        <h3><?= $stokTipis['total']; ?></h3>
        <p>Stok Tipis</p>
    </div>

    <div class="box">
        <h3><?= $updateHariIni['total']; ?></h3>
        <p>Update Hari Ini</p>
    </div>
</div>

<!-- FILTER -->
<div class="filter">
<form method="GET">
    <input type="text" name="cari" placeholder="Cari produk..." value="<?= $cari ?>">
    
    <select name="kategori">
        <option value="">Semua Kategori</option>
        <?php while($k = mysqli_fetch_assoc($kategoriList)){ ?>
            <option value="<?= $k['kategori']; ?>" 
            <?= ($kategori==$k['kategori'])?'selected':'' ?>>
                <?= $k['kategori']; ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Filter</button>
</form>
</div>

<!-- TABEL -->
<table>
<tr>
    <th>No</th>
    <th>Produk</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php 
$no=1;
while($p = mysqli_fetch_assoc($produk)){ 
?>
<tr>
    <td><?= $no++; ?></td>
    <td>
        <img src="../uploads/<?= $p['foto']; ?>" width="60">
        <br>
        <?= $p['nama_produk']; ?>
    </td>
    <td><?= $p['kategori']; ?></td>
    <td><?= $p['stok']; ?></td>
    <td>
        <a class="btn edit" href="edit_produk.php?id=<?= $p['id']; ?>">Edit</a>
        <a class="btn delete" href="hapus_produk.php?id=<?= $p['id']; ?>" 
           onclick="return confirm('Yakin hapus produk?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>

</div>

<script>
function toggleMenu(){
    var sidebar = document.getElementById("sidebar");

    if(sidebar.style.right === "0px"){
        sidebar.style.right = "-250px";
    } else {
        sidebar.style.right = "0px";
    }
}
</script>

</body>
</html>
