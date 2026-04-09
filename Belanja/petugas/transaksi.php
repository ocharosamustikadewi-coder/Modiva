<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas'){
    header("Location: ../login.php");
    exit;
}

// hitung statistik
$menunggu   = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM transaksi WHERE status='menunggu'"));

$verifikasi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM transaksi WHERE status='terverifikasi'"));

$ditolak    = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM transaksi WHERE status='ditolak'"));

// ambil transaksi terbaru
$transaksi = mysqli_query($conn,
    "SELECT transaksi.*, users.nama 
     FROM transaksi 
     JOIN users ON transaksi.user_id = users.id 
     ORDER BY transaksi.tanggal DESC 
     LIMIT 10");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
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

.logout{
    background:#e74c3c;
    padding:6px 10px;
    border-radius:4px;
}
.container{
    width:90%;
    margin:20px auto;
}
.statistik{
    display:flex;
    gap:20px;
    margin:20px 0;
}

.box{
    flex:1;
    padding:20px;
    background:white;
    box-shadow:0 0 5px #ccc;
    text-align:center;
    border-radius:6px;
}

.box:nth-child(1){border-left:5px solid #EEA727;}
.box:nth-child(2){border-left:5px solid #27ae60;}
.box:nth-child(3){border-left:5px solid #DE1A58;}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    font-size:14px;
}

/* Header */
th{
    background:#2f4858;
    color:white;
    padding:12px 8px;
    text-align:center;
    font-weight:600;
    border:1px solid #ddd; /* tambahkan ini */
}

/* Isi tabel */
td{
    padding:10px 8px;
    text-align:center;
    border:1px solid #ddd; /* tambahkan ini */
}

tr:hover{
    background:#f2f2f2;
}

.status-menunggu{color:orange;font-weight:bold}
.status-terverifikasi{color:green;font-weight:bold}
.status-ditolak{color:red;font-weight:bold}

a.btn{
    padding:6px 10px;
    text-decoration:none;
    color:white;
    border-radius:4px;
    font-size:12px;
}

.verif{background:green}
.tolak{background:red}

.aksi-btn{
    display:flex;
    justify-content:center;
    gap:6px; /* jarak antar tombol */
    flex-wrap:wrap;
}

.btn{
    padding:6px 10px;
    text-decoration:none;
    color:white;
    border-radius:4px;
    font-size:12px;
    display:inline-block;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <b>Petugas Panel</b>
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
<h2>Info Transaksi</h2>
<p>Kelola dan Verifikasi Pembayaran Pesanan Pelanggan</p>

<div class="statistik">
    <div class="box">
        <h3><?= $menunggu['total']; ?></h3>
        <p>Menunggu Verifikasi</p>
    </div>

    <div class="box">
        <h3><?= $verifikasi['total']; ?></h3>
        <p>Total Terverifikasi</p>
    </div>

    <div class="box">
        <h3><?= $ditolak['total']; ?></h3>
        <p>Transaksi Ditolak</p>
    </div>
</div>

<br><br>

<!-- TABEL TRANSAKSI -->
<h3>Transaksi Terbaru</h3>
<table>
<tr>
  <th>ID Transaksi</th>
  <th>Pelanggan</th>
  <th>Tanggal</th>
  <th>Total Pembayaran</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>

<?php while($t = mysqli_fetch_assoc($transaksi)){ ?>
<tr>
  <td><?= $t['id']; ?></td>
  <td><?= $t['nama']; ?></td>
  <td><?= $t['tanggal']; ?></td>
  <td>Rp <?= number_format($t['total']); ?></td>
  <td class="status-<?= $t['status']; ?>">
    <?php
    if($t['status'] == 'menunggu'){
        echo "Menunggu";
    }elseif($t['status'] == 'terverifikasi'){
        echo "Terverifikasi";
    }elseif($t['status'] == 'dikirim'){
        echo "Dikirim";
    }elseif($t['status'] == 'selesai'){
        echo "Selesai";
    }else{
        echo "Ditolak";
    }
    ?>
    </td>


    <td>
    <div class="aksi-btn">
        <a class="btn verif" href="lihat_bukti.php?id=<?= $t['id']; ?>">
            Lihat Bukti
        </a>

        <?php if($t['status'] == 'menunggu'){ ?>
            <a class="btn verif" href="verifikasi.php?id=<?= $t['id']; ?>">
                Verifikasi
            </a>
            <a class="btn tolak" href="tolak.php?id=<?= $t['id']; ?>">
                Tolak
            </a>
        <?php } ?>

        <?php if($t['status'] == 'terverifikasi'){ ?>
            <a class="btn verif" href="kirim.php?id=<?= $t['id']; ?>">
                Kirim
            </a>
        <?php } ?>

        <?php if($t['status'] == 'dikirim'){ ?>
            <a class="btn verif" href="selesai.php?id=<?= $t['id']; ?>">
                Selesai
            </a>
        <?php } ?>
    </div>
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
