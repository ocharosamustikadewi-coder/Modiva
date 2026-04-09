<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$data = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT transaksi.*, users.nama, users.no_hp, users.alamat
    FROM transaksi
    JOIN users ON transaksi.user_id = users.id
    WHERE transaksi.id='$id'
"));

if(!$data){
    echo "Data tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Lihat Bukti Pembayaran</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

/* NAVBAR (biar konsisten admin) */
.navbar{
    background:#2c3e50;
    color:white;
    padding:15px 30px;
}

/* CONTAINER */
.container{
    width:500px;
    margin:40px auto;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

/* STATUS */
.badge{
    font-size:12px;
    font-weight:bold;
    margin-bottom:5px;
}

.status-menunggu{color:orange}
.status-berhasil{color:green}
.status-ditolak{color:red}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
}

.order{
    font-size:20px;
    font-weight:bold;
}

.nama{
    color:#666;
    font-size:13px;
}

/* TOTAL */
.total{
    text-align:right;
}

.total b{
    font-size:20px;
}

/* PREVIEW */
.preview{
    margin:20px 0;
    background:#f1f5f9;
    border-radius:8px;
    padding:15px;
    text-align:center;
}

.preview img{
    max-width:100%;
    border-radius:8px;
}

/* BUTTON */
.btn-area{
    display:flex;
    gap:10px;
}

.btn{
    flex:1;
    padding:12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

.tolak{
    background:#e74c3c;
    color:white;
}

.verif{
    background:#27ae60;
    color:white;
}

.info{
    text-align:center;
    color:#777;
    margin-top:10px;
}

.status-box{
    padding:10px;
    border-radius:8px;
    font-weight:bold;
    text-align:center;
    margin-bottom:15px;
}

.success{ background:#dcfce7; color:#166534; }
.warning{ background:#fef9c3; color:#854d0e; }
.danger{ background:#fee2e2; color:#991b1b; }

.total-box{
    text-align:right;
    margin-bottom:15px;
}

.detail p{
    margin:6px 0;
}

.bukti-box{
    text-align:center;
    margin:20px 0;
}

.no-bukti{
    padding:20px;
    background:#f1f5f9;
    border-radius:10px;
    color:#64748b;
}

.aksi{
    display:flex;
    gap:10px;
    justify-content:center;
}

.btn-acc{
    background:#16a34a;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
}

.btn-tolak{
    background:#dc2626;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
}

</style>
</head>

<body>

<div class="navbar">
    <b>Admin Panel</b>
</div>

<div class="container">
<div class="card">

    <h2>Invoice Admin</h2>

    <!-- STATUS BADGE -->
    <?php
    $statusText = '';
    $statusClass = '';

    if ($data['status'] == 'ditolak') {
        $statusText = 'DITOLAK ADMIN';
        $statusClass = 'danger';
    } elseif ($data['status'] == 'menunggu') {
        $statusText = 'MENUNGGU VERIFIKASI';
        $statusClass = 'warning';
    } else {
        $statusText = 'TRANSAKSI BERHASIL';
        $statusClass = 'success';
    }
    ?>

    <div class="<?= $statusClass; ?> status-box">
        <?= $statusText; ?>
    </div>

    <!-- TOTAL -->
    <div class="total-box">
        <h3>Rp <?= number_format($data['total'],0,',','.'); ?></h3>
        <small><?= ($data['pembayaran']=='tf') ? 'Transfer' : 'COD'; ?></small>
    </div>

    <!-- DETAIL -->
    <div class="detail">
        <p><strong>No Transaksi :</strong> INV-<?= $data['id']; ?></p>
        <p><strong>Nama :</strong> <?= $data['nama']; ?></p>
        <p><strong>No HP :</strong> <?= $data['no_hp']; ?></p>
        <p><strong>Alamat :</strong> <?= $data['alamat']; ?></p>
        <p><strong>Tanggal :</strong> <?= date('d M Y H:i', strtotime($data['tanggal'])); ?></p>
        <p><strong>Metode :</strong> <?= ($data['pembayaran']=='tf') ? 'Transfer Bank' : 'COD'; ?></p>
    </div>

    <!-- BUKTI -->
    <div class="bukti-box">

    <?php if($data['pembayaran'] == 'cod'): ?>
        <!-- Jika COD -->
        <div class="no-bukti">Pembayaran COD (Tidak perlu bukti)</div>

    <?php elseif(!empty($data['bukti_pembayaran'])): ?>
        <!-- Jika Transfer dan ada bukti -->
        <img src="../uploads/bukti/<?= $data['bukti_pembayaran']; ?>" width="250">

    <?php else: ?>
        <!-- Jika Transfer tapi belum upload -->
        <div class="no-bukti">User belum upload bukti</div>
    <?php endif; ?>

    </div>

    <!-- AKSI ADMIN -->
    <?php if($data['status'] == 'menunggu'): ?>
        <div class="aksi">
            <a href="verifikasi.php?id=<?= $data['id']; ?>&aksi=terima" class="btn-acc">
                ✔ Verifikasi
            </a>
            <a href="verifikasi.php?id=<?= $data['id']; ?>&aksi=tolak" class="btn-tolak">
                ✖ Tolak
            </a>
        </div>
    <?php endif; ?>

</div>

</div>

</body>
</html>
