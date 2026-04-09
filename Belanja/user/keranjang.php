<?php
session_start();
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}
require_once "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

// ambil nama user dari session atau database
$user_id = $_SESSION['user_id'] ?? 0;

$namaUser = "User"; // default

if ($user_id) {
    $qUser = mysqli_query($conn, "SELECT nama FROM users WHERE id='$user_id'");
    $dUser = mysqli_fetch_assoc($qUser);
    if ($dUser) {
        $namaUser = $dUser['nama'];
    }
}

/* TAMBAH PRODUK */
if(isset($_GET['tambah'])){
    $id = $_GET['tambah'];
    $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;
    header("Location: keranjang.php");
    exit;
}

/* KURANGI PRODUK */
if(isset($_GET['kurang'])){
    $id = $_GET['kurang'];
    $_SESSION['keranjang'][$id]--;

    if($_SESSION['keranjang'][$id] <= 0){
        unset($_SESSION['keranjang'][$id]);
    }

    header("Location: keranjang.php");
    exit;
}

/* HAPUS PRODUK */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <style>
    body{
        margin:0;
        font-family:Arial;
        background:#f5f7fa;
    }

    /* NAVBAR (SAMA SEPERTI DASHBOARD) */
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

    /* CONTAINER */
    .container{
        padding:40px;
    }

    /* TABLE */
    table{
        width:100%;
        border-collapse:collapse;
        background:white;
        border-radius:12px;
        overflow:hidden;
        box-shadow:0 5px 15px rgba(0,0,0,0.08);
    }

    th, td{
        padding:14px;
        text-align:center;
    }

    th{
        background:#e3ecf5;
        color:#0d3b66;
    }

    img{
        width:70px;
        border-radius:8px;
    }

    /* BUTTON */
    .btn{
        padding:6px 12px;
        background:#1d5fa7;
        color:white;
        text-decoration:none;
        border-radius:6px;
        font-size:14px;
    }

    .btn:hover{
        background:#174a86;
    }

    .btn-danger{
        background:#d90429;
    }

    .btn-danger:hover{
        background:#b00322;
    }

    /* TOTAL */
    .total-box{
        margin-top:25px;
        text-align:right;
        font-size:20px;
        font-weight:bold;
    }

    /* CHECKOUT */
    .checkout{
        margin-top:15px;
        text-align:right;
    }

    .checkout a{
        background:#28a745;
        padding:12px 18px;
        color:white;
        text-decoration:none;
        border-radius:8px;
        font-weight:bold;
    }

    /* EMPTY */
    .empty{
        text-align:center;
        padding:70px;
        background:white;
        border-radius:12px;
        box-shadow:0 5px 15px rgba(0,0,0,0.08);
    }
    </style>

</head>
<body>

<div class="navbar">

    <div><b>MoDiva</b></div>

    <div class="nav-right">
        <a href="dashboard.php">Dashboard</a>

        <a href="profil.php" class="user-name">
            👤 <?= htmlspecialchars($namaUser); ?>
        </a>

        <a href="../logout.php">Logout</a>
    </div>

</div>

<div class="container">

<?php if(!empty($_SESSION['keranjang'])): ?>

<table>
    <tr>
        <th>Pilih</th>
        <th>Produk</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
        <th>Aksi</th>
    </tr>

<?php
foreach($_SESSION['keranjang'] as $id => $jumlah):

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'"));

if(!$data) continue;

$harga = (int)$data['harga']; // pastikan ini nama kolom yang benar!
$jumlah = (int)$jumlah;
$subtotal = $harga * $jumlah;

?>

<tr>
    <td>
        <input type="checkbox"
       class="pilih-produk"
       data-harga="<?= $harga; ?>"
       data-jumlah="<?= $jumlah; ?>">
    </td>

    <td>
        <img src="../uploads/<?= $data['foto']; ?>">
    </td>

    <td>
        <?= $data['nama_produk']; ?>

        <?php if($data['stok'] <= 0){ ?>
            <br><span style="color:red; font-size:12px;">Stok Habis</span>
        <?php } ?>
    </td>

    <td>
        Rp <?= number_format($data['harga'] *1000, 0, ',', '.'); ?>
    </td>

    <td>
        <a href="?kurang=<?= $id; ?>" class="btn">-</a>
        <?= $jumlah; ?>
        <?php if($data['stok'] > $jumlah){ ?>
        <a href="?tambah=<?= $id; ?>" class="btn">+</a>
        <?php } else { ?>
            <span class="btn" style="background:#ccc; cursor:not-allowed;">+</span>
        <?php } ?>
    </td>

    <td>
        Rp <?= number_format($subtotal *1000, 0, ',', '.'); ?>
    </td>

    <td>
        <a href="?hapus=<?= $id; ?>" class="btn btn-danger">Hapus</a>
    </td>
</tr>

<?php endforeach; ?>

</table>

<div class="total-box">
    <h3>Total Belanja: Rp <span id="total">0</span></h3>
</div>

<div class="checkout">
    <a href="checkout.php">Checkout</a>
</div>

<?php else: ?>

<div class="empty">
    <h2>Keranjang Kosong 🛒</h2>
    <p>Yuk belanja dulu!</p>
    <a href="dashboard.php" class="btn">Belanja Sekarang</a>
</div>

<?php endif; ?>

</div>

<script>
function hitungTotal(){
    let total = 0;

    document.querySelectorAll('.pilih-produk').forEach(function(cb){

        if(cb.checked){

            let harga = parseFloat(cb.getAttribute('data-harga'));
            let jumlah = parseFloat(cb.getAttribute('data-jumlah'));

            if(!isNaN(harga) && !isNaN(jumlah)){
                total += (harga *1000) * jumlah;
            }
        }
    });

    document.getElementById('total').innerText =
        total.toLocaleString('id-ID');
}

document.addEventListener("change", function(e){
    if(e.target.classList.contains('pilih-produk')){
        hitungTotal();
    }

    if(e.target.id === "pilihSemua"){
        document.querySelectorAll('.pilih-produk').forEach(cb=>{
            cb.checked = e.target.checked;
        });
        hitungTotal();
    }
});
</script>

</body>
</html>
