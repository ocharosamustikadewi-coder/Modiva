<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

/* =====================
   STATISTIK
===================== */

$totalUser = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users"));

$userAktif = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users WHERE status='aktif'"));

$updateHariIni = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users 
     WHERE DATE(created_at)=CURDATE()"));

/* =====================
   DATA USERS
===================== */

$dataUsers = mysqli_query($conn,
    "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola User</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}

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

.container{
    width:95%;
    margin:auto;
}

h2{
    margin-top:20px;
}

/* Container Statistik */
.stats-container{
    display:grid;
    grid-template-columns: repeat(4, 1fr);
    gap:20px;
    margin:20px 0;
}

/* Card */
.stat-card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
    border-left:6px solid transparent;
}

/* Warna kiri */
.blue{
    border-left:6px solid #3498db;
}

.green{
    border-left:6px solid #27ae60;
}

.purple{
    border-left:6px solid #8e44ad;
}

.orange{
    border-left:6px solid #e67e22;
}


.stat-card:hover{
    transform:translateY(-3px);
}

/* Judul Angka */
.stat-card h3{
    margin:0;
    font-size:26px;
    color:#2c3e50;
}

/* Text bawah */
.stat-card p{
    margin-top:8px;
    color:#7f8c8d;
    font-size:14px;
}

/* Tombol */
.action-card{
    display:flex;
    align-items:center;
    justify-content:center;
}

.btn-add{
    background:#27ae60;
    color:white;
    padding:12px 18px;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

/* Responsive */
@media(max-width:992px){
    .stats-container{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:600px){
    .stats-container{
        grid-template-columns:1fr;
    }
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
}

th, td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#2c3e50;
    color:white;
}

.role-admin{color:red;font-weight:bold;}
.role-petugas{color:blue;font-weight:bold;}
.role-user{color:green;font-weight:bold;}

.status-aktif{color:green;font-weight:bold;}
.status-nonaktif{color:red;font-weight:bold;}

.btn{
    padding:6px 10px;
    text-decoration:none;
    border-radius:4px;
    color:white;
}

.btn-edit{background:#3498db;}
.btn-delete{background:#e74c3c;}
</style>
</head>

<body>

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

<h2>Kelola Data User & Petugas</h2>

<div class="stats-container">

    <div class="stat-card blue">
        <h3><?= $totalUser['total']; ?></h3>
        <p>Total Pengguna</p>
    </div>

    <div class="stat-card purple">
        <h3><?= $userAktif['total']; ?></h3>
        <p>Pengguna Aktif</p>
    </div>

    <div class="stat-card orange">
        <h3><?= $updateHariIni['total']; ?></h3>
        <p>Update Hari Ini</p>
    </div>

    <div class="stat-card green action-card">
        <a href="tambah_petugas.php" class="btn-add">
            + Tambah Petugas
        </a>
    </div>

</div>

<!-- Tabel -->
<table>
<tr>
    <th>Nama Lengkap</th>
    <th>Informasi Kontak</th>
    <th>Role</th>
    <th>Status</th>
    <th>Tanggal Daftar</th>
    <th>Aksi</th>
</tr>

<?php while($u = mysqli_fetch_assoc($dataUsers)){ ?>
<tr>
    <td><?= $u['nama']; ?></td>
    <td>
        <?= $u['no_hp']; ?><br>
        <?= $u['email']; ?>
    </td>
    <td class="role-<?= $u['role']; ?>">
        <?= ucfirst($u['role']); ?>
    </td>
    <td class="status-<?= $u['status']; ?>">
        <?= ucfirst($u['status']); ?>
    </td>
    <td><?= date('d-m-Y', strtotime($u['created_at'])); ?></td>
    <td>
        <a href="edit_user.php?id=<?= $u['id']; ?>" class="btn btn-edit">Edit</a>
        <a href="hapus_user.php?id=<?= $u['id']; ?>"
           onclick="return confirm('Yakin hapus user?')"
           class="btn btn-delete">Delete</a>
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
