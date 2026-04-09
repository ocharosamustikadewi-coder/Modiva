<?php
session_start();
require_once "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* =========================
   AMBIL DATA USER
========================= */
$userQ = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$userData = mysqli_fetch_assoc($userQ);

$default_nama   = $userData['nama'] ?? '';
$default_telp   = $userData['no_hp'] ?? '';
$default_alamat = $userData['alamat'] ?? '';

/* =========================
   MODE BELI LANGSUNG
========================= */
$mode_beli_langsung = false;
$produk_langsung = [];

if(isset($_GET['beli'])){
    $id_beli = (int)$_GET['beli'];

    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id_beli'");
    $data = mysqli_fetch_assoc($q);

    if($data){
        $mode_beli_langsung = true;
        $produk_langsung[$id_beli] = 1;
    }
}

/* =========================
   CEK KERANJANG
========================= */
if(!$mode_beli_langsung && empty($_SESSION['keranjang'])){
    header("Location: keranjang.php");
    exit;
}

/* =========================
   HITUNG TOTAL
========================= */
$total = 0;
$items = [];

$keranjang_dipakai = $mode_beli_langsung
    ? $produk_langsung
    : ($_SESSION['keranjang'] ?? []);

foreach($keranjang_dipakai as $id => $jumlah){

    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
    $p = mysqli_fetch_assoc($q);

    if(!$p) continue;

    // ❗ CEK STOK HABIS
    if($p['stok'] <= 0){
        echo "<script>alert('Produk {$p['nama_produk']} stok habis!');location='keranjang.php';</script>";
        exit;
    }

    // ❗ CEK MELEBIHI STOK
    if($jumlah > $p['stok']){
        echo "<script>alert('Jumlah {$p['nama_produk']} melebihi stok!');location='keranjang.php';</script>";
        exit;
    }

    $subtotal = ($p['harga'] * 1000) * $jumlah;
    $total += $subtotal;

    $items[] = [
        'nama' => $p['nama_produk'],
        'qty' => $jumlah,
        'subtotal' => $subtotal
    ];
}

/* =========================
   GENERATE KODE BILLING
========================= */
$kode_unik = 'TRX' . date('YmdHis') . rand(1000,9999); // panjang
$kode_random_angka = rand(111,999); // untuk total unik

/* =========================
   PROSES CHECKOUT
========================= */
if(isset($_POST['checkout'])){
    // VALIDASI ULANG SEBELUM SIMPAN TRANSAKSI
foreach($keranjang_dipakai as $id => $jumlah){

    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
    $p = mysqli_fetch_assoc($q);

    if(!$p || $p['stok'] <= 0){
        echo "<script>alert('Ada produk yang stoknya habis!');location='keranjang.php';</script>";
        exit;
    }

    if($jumlah > $p['stok']){
        echo "<script>alert('Jumlah produk melebihi stok!');location='keranjang.php';</script>";
        exit;
    }
    }

    $pakai_alamat = $_POST['pakai_alamat'];

    if($pakai_alamat == 'akun'){
        $nama_penerima = $default_nama;
        $telepon       = $default_telp;
        $alamat        = $default_alamat;
    } else {
        $nama_penerima = $_POST['nama_penerima'];
        $telepon       = $_POST['telepon'];
        $alamat        = $_POST['alamat'];
    }

    $pengiriman = $_POST['pengiriman'];
    $pembayaran = $_POST['pembayaran'];

    $ongkir = ($pengiriman == 'express') ? 25000 : 10000;

    if($pembayaran == 'tf'){
        $kode_unik = $_POST['kode_unik'];
    } else {
        $kode_unik = null;
    }

    $total_bayar = $total + $ongkir;


    $bukti = null;

    if($pembayaran == 'tf' && !empty($_FILES['bukti']['name'])){
        $namaFile = time().'_'.$_FILES['bukti']['name'];
        move_uploaded_file($_FILES['bukti']['tmp_name'], "../uploads/bukti/".$namaFile);
        $bukti = $namaFile;
    }

    mysqli_query($conn, "INSERT INTO transaksi
    (user_id,nama_penerima,telepon,alamat,pengiriman,pembayaran,kode_unik,total,status,bukti_pembayaran)
    VALUES
    ('$user_id','$nama_penerima','$telepon','$alamat',
    '$pengiriman','$pembayaran','$kode_unik','$total_bayar','menunggu','$bukti')");

    // ambil id transaksi terakhir
    $id_transaksi = mysqli_insert_id($conn);

    // 🔥 simpan ke detail_transaksi
    foreach($keranjang_dipakai as $id_produk => $jumlah){

        $q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id_produk'");
        $p = mysqli_fetch_assoc($q);

        $harga = $p['harga'] * 1000;

        mysqli_query($conn, "
            INSERT INTO detail_transaksi (transaksi_id, produk_id, jumlah, harga)
            VALUES ('$id_transaksi', '$id_produk', '$jumlah', '$harga')
        ");
    }

    if(!$mode_beli_langsung){
        unset($_SESSION['keranjang']);
    }

    echo "<script>alert('Pesanan berhasil!');location='dashboard.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<style>
body{font-family:Arial;background:#f5f7fa;margin:0}
.container{display:flex;gap:30px;padding:40px}
.form-box,.summary{background:white;padding:25px;border-radius:12px}
.form-box{flex:2}
.summary{flex:1;height:fit-content}
.form-group{margin-bottom:15px}
input,textarea,select{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc}
label{font-weight:bold}
.btn{background:#1d5fa7;color:white;padding:12px;border:none;border-radius:8px;cursor:pointer;font-weight:bold}
.item{display:flex;justify-content:space-between;margin-bottom:8px}
.total{font-size:20px;font-weight:bold;margin-top:15px}
.section-spacing{margin-top:20px}
</style>
</head>
<body>

<div class="container">

<div class="form-box">
<h2>Data Pengiriman</h2>

<form method="POST" enctype="multipart/form-data">

<!-- ALAMAT -->
<div style="margin-bottom:20px">
📍 <b><?= htmlspecialchars($default_nama) ?></b>
<span style="color:#888">|</span>
<?= htmlspecialchars($default_telp) ?><br>
<?= nl2br(htmlspecialchars($default_alamat)) ?>
</div>

<input type="hidden" name="pakai_alamat" value="akun">

<!-- METODE PENGIRIMAN -->
<div class="form-group section-spacing">
<label>Metode Pengiriman</label>
<select name="pengiriman" id="pengiriman">
<option value="reguler">Reguler (Rp 10.000)</option>
<option value="express">Express (Rp 25.000)</option>
</select>
</div>

<!-- METODE PEMBAYARAN -->
<div class="form-group">
<label>Metode Pembayaran</label>
<select name="pembayaran" id="pembayaran">
<option value="cod">COD</option>
<option value="tf">Transfer</option>
</select>
</div>

<!-- BILLING -->
<div id="billingBox" style="display:none;margin-top:15px;background:#fff3cd;padding:15px;border-radius:10px;border:1px solid #ffe69c;">
<b>Kode Billing Transfer</b><br><br>

<div style="font-size:22px;font-weight:bold;color:#d63384" id="kodeBilling">
<?= $kode_unik ?>
</div>

<input type="hidden" name="kode_unik" value="<?= $kode_unik ?>">
<input type="hidden" name="kode_random_angka" value="<?= $kode_random_angka ?>">

<br>

<button type="button" onclick="copyBilling()" 
style="padding:8px 14px;border:none;border-radius:6px;background:#0d6efd;color:white;cursor:pointer;">
Salin Kode
</button>
</div>

<div class="form-group" id="buktiBox" style="display:none; margin-top:18px;">
<label>Upload Bukti Transfer</label>
<input type="file" name="bukti">
</div>

<button type="submit" name="checkout" class="btn">Buat Pesanan</button>

</form>
</div>

<!-- SUMMARY -->
<div class="summary">
<h3>Ringkasan Pesanan</h3>

<?php foreach($items as $it): ?>
<div class="item">
<span><?= $it['nama']; ?> x<?= $it['qty']; ?></span>
<span>Rp <?= number_format($it['subtotal'],0,',','.'); ?></span>
</div>
<?php endforeach; ?>

<hr>

<div class="item">
<span>Ongkir</span>
<span id="ongkirText">Rp 10.000</span>
</div>

<div class="total">
Total: Rp <span id="totalText"><?= number_format($total + 10000,0,',','.'); ?></span>
</div>
</div>

</div>

<script>
const subtotal = <?= $total ?>;
const kodeUnikAngka = <?= $kode_random_angka ?>;

function updateTotal(){
    let pengiriman = document.getElementById('pengiriman').value;
    let pembayaran = document.getElementById('pembayaran').value;

    let ongkir = pengiriman === 'express' ? 25000 : 10000;
    let total = subtotal + ongkir;

    if(pembayaran === 'tf'){
        document.getElementById('billingBox').style.display = 'block';
        document.getElementById('buktiBox').style.display = 'block';
    }else{
        document.getElementById('billingBox').style.display = 'none';
        document.getElementById('buktiBox').style.display = 'none';
    }

    document.getElementById('ongkirText').innerText =
        'Rp ' + ongkir.toLocaleString('id-ID');

    document.getElementById('totalText').innerText =
        total.toLocaleString('id-ID');
}

document.getElementById('pengiriman').addEventListener('change', updateTotal);
document.getElementById('pembayaran').addEventListener('change', updateTotal);

// 🔥 WAJIB: auto jalan saat load
updateTotal();

function copyBilling(){
    const kode = document.getElementById('kodeBilling').innerText;
    navigator.clipboard.writeText(kode);
    alert('Kode billing berhasil disalin!');
}
</script>

</body>
</html>
