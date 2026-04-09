<?php
session_start();
require_once "../config/database.php";

// ================= PROTEKSI LOGIN =================
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? 0;

// ================= AMBIL DATA USER =================
$user = null;

if ($user_id) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
}

if (!$user) {
    die("User tidak ditemukan");
}

// ================= UPDATE PROFIL =================
if (isset($_POST['update'])) {

    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp   = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "UPDATE users SET
        email='$email',
        no_hp='$no_hp',
        alamat='$alamat'
        WHERE id='$user_id'
    ");

    echo "<script>alert('Profil berhasil diupdate');location='profil.php';</script>";
    exit;
}

// ================= RIWAYAT PESANAN =================
$riwayat = mysqli_query($conn, "
    SELECT * FROM transaksi
    WHERE user_id='$user_id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Profil Saya</title>
<style>
body{
    font-family:Arial;
    background:#f5f7fa;
    margin:0;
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

.cart-icon{
    font-size:20px;
}

.container{
    padding:40px;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    margin-bottom:30px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

.form-group{
    margin-bottom:12px;
}

input, textarea{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
}

.btn{
    background:#1d5fa7;
    color:white;
    padding:10px 16px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.btn-edit{
    display:inline-block;
    margin-top:10px;
    padding:10px 18px;
    background:#1d5fa7;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
    transition:all .2s ease;
}

.btn-edit:hover{
    background:#174a86;
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

th{
    background:#e3ecf5;
}
.text-center{
    text-align: center;
}

.text-muted{
    color: #999;
}

/* tombol invoice */
.btn-invoice{
    display: inline-block;
    padding: 6px 14px;
    background: #0d6efd;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    transition: 0.2s;
}

.btn-invoice:hover{
    background: #0b5ed7;
}
</style>
</head>
<body>

<div class="navbar">
    <div><b>MoDiva</b></div>

    <div class="nav-right">
        <a href="dashboard.php">Dashboard</a>
        <a href="keranjang.php" class="cart-icon">🛒</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

<!-- ================= PROFIL ================= -->
<div class="card">
<h2>Profil Saya</h2>

<div class="profil-box">
    <p><b>Nama:</b> <?= htmlspecialchars($user['nama']); ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($user['email']); ?></p>
    <p><b>Nomor Telepon:</b> <?= htmlspecialchars($user['no_hp']); ?></p>
    <p><b>Alamat:</b> <?= htmlspecialchars($user['alamat']); ?></p>

    <a href="edit_profil.php" class="btn-edit">
        ✏️ Edit Profil
    </a>
</div>
</div>

<!-- ================= RIWAYAT ================= -->
<div class="card">
<h2>Riwayat Pesanan</h2>

<table>
<tr>
    <th>ID</th>
    <th>Total</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Bukti</th>
</tr>

<?php while($r = mysqli_fetch_assoc($riwayat)): ?>
<tr>
    <td><?= $r['id']; ?></td>
    <td>Rp <?= number_format($r['total'], 0, ',', '.'); ?></td>
    <td><?= $r['status']; ?></td>
    <td><?= $r['tanggal']; ?></td>
    <td class="text-center">
    <?php if($r['pembayaran']=='cod' || !empty($r['bukti_pembayaran'])): ?>
        <a href="invoice.php?id=<?= $r['id']; ?>" class="btn-invoice">
            Lihat Invoice
        </a>
    <?php else: ?>
        <span class="text-muted">-</span>
    <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>

</body>
</html>
