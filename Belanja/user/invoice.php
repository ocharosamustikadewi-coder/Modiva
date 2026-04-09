<?php
session_start();
include '../config/database.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT t.*, u.nama, u.no_hp, u.alamat
    FROM transaksi t
    JOIN users u ON t.user_id = u.id
    WHERE t.id='$id' AND t.user_id='$user_id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>
<style>
body{
    background:#f4f4f4;
    font-family: 'Segoe UI', sans-serif;
}

.card{
    width:500px;
    margin:40px auto;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}

.check{
    width:80px;
    height:80px;
    background:#0d6efd; /* biru */
    border-radius:50%;
    margin:20px auto;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#ffffff; /* centang putih */
    font-size:40px;
    box-shadow:0 5px 15px rgba(13,110,253,0.4);
}

.total{
    font-size:48px;
    font-weight:bold;
    margin:10px 0;
}

.success{
    color:green;
    font-weight:bold;
    margin-bottom:30px;
}

.detail{
    text-align:left;
    margin-top:20px;
    font-size:15px;
}

.detail p{
    margin:6px 0;
}

.btn{
    margin-top:30px;
    padding:12px 25px;
    border:2px solid #2c3e50;
    border-radius:30px;
    background:white;
    cursor:pointer;
    font-weight:bold;
}

.btn:hover{
    background:#2c3e50;
    color:white;
}
</style>
</head>
<body>

<div class="card">

    <h2>Riwayat Pembayaran</h2>

    <div class="check">✓</div>

    <p>TOTAL BAYAR</p>
    <div class="total">
        Rp <?= number_format($data['total'],0,',','.'); ?>
    </div>

    <p><?= date('d M Y - H:i', strtotime($data['tanggal'])); ?></p>

    <?php
    $statusText = '';
    $statusClass = '';

    if ($data['status'] == 'ditolak') {
    $statusText = 'TRANSAKSI DITOLAK ADMIN';
    $statusClass = 'danger';

} elseif ($data['status'] == 'menunggu') {
    $statusText = 'MENUNGGU VERIFIKASI';
    $statusClass = 'warning';

} elseif ($data['status'] == 'terverifikasi') {
    $statusText = 'PESANAN DIPROSES';
    $statusClass = 'success';

} elseif ($data['status'] == 'dikirim') {
    $statusText = 'SEDANG DIKIRIM';
    $statusClass = 'success';

} elseif ($data['status'] == 'selesai') {
    $statusText = 'PESANAN SELESAI';
    $statusClass = 'success';
}

    ?>

    <div class="<?= $statusClass; ?>">
        <?= $statusText; ?>
    </div>

    <div class="detail">
        <p><strong>No Transaksi :</strong> INV-<?= $data['id']; ?></p>
        <p><strong>Nama Pelanggan :</strong> <?= $data['nama']; ?></p>
        <p><strong>No HP :</strong> <?= $data['no_hp']; ?></p>
        <p><strong>Alamat :</strong> <?= $data['alamat']; ?></p>
        <p><strong>Metode Pembayaran :</strong> 
            <?= ($data['pembayaran']=='tf') ? 'Transfer Bank' : 'COD'; ?>
        </p>
        <p><strong>Status :</strong> <?= ucfirst($data['status']); ?></p>
    </div>

    <!-- 🔵 KHUSUS TRANSFER -->
    <?php if($data['pembayaran']=='tf'): ?>

        <?php
        if($data['status'] == 'menunggu'){
            $statusText = 'MENUNGGU VERIFIKASI ADMIN';
            $statusColor = '#f59e0b';
            $desc1 = 'Bukti pembayaran sedang diperiksa admin.';
            $desc2 = 'Mohon tunggu konfirmasi.';
            $desc3 = 'Jika ada kendala, Silahkan hubungi admin (081234567891).';
            
        }elseif($data['status'] == 'ditolak'){
            $statusText = 'PEMBAYARAN DITOLAK';
            $statusColor = '#dc2626';
            $desc1 = 'Bukti pembayaran ditolak oleh admin.';
            $desc2 = 'Silakan lakukan pemesanan ulang atau hubungi admin.';
            $desc3 = 'Admin Modiva : 081234567891.';
            
        }elseif($data['status'] == 'terverifikasi'){
            $statusText = 'PEMBAYARAN BERHASIL';
            $statusColor = '#16a34a';
            $desc1 = 'Pembayaran sudah dikonfirmasi.';
            $desc2 = 'Pesanan akan segera diproses.';
            $desc3 = 'Jika ada kendala, silakan hubungi admin (081234567891).';
            
        }elseif($data['status'] == 'dikirim'){
            $statusText = 'SEDANG DIKIRIM';
            $statusColor = '#0ea5e9';
            $desc1 = 'Pesanan kamu sedang dalam perjalanan.';
            $desc2 = 'Mohon tunggu sampai barang tiba.';
            $desc3 = 'Jika ada kendala hubungi admin (081234567891).';

        }elseif($data['status'] == 'selesai'){
            $statusText = 'PESANAN SELESAI';
            $statusColor = '#16a34a';
            $desc1 = 'Pesanan sudah selesai.';
            $desc2 = 'Terima kasih telah berbelanja di Modiva.';
            $desc3 = 'Jika ada masalah, hubungi admin (081234567891).';
        }
        ?>

        <div style="margin-top:20px; background:#f0f7ff; padding:15px; border-radius:10px;">

            <p>
                <strong style="color:<?= $statusColor; ?>">
                    <?= $statusText; ?>
                </strong>
            </p>

            <p><?= $desc1; ?></p>
            <p><?= $desc2; ?></p>
            <p><?= $desc3; ?></p>

            <?php if(!empty($data['bukti_pembayaran'])): ?>
                <div style="margin-top:15px;">
                    <p><strong>Bukti Pembayaran:</strong></p>
                    <img src="../uploads/bukti/<?= $data['bukti_pembayaran']; ?>" 
                        width="220" style="border-radius:10px;">
                </div>
            <?php else: ?>
                <p style="color:orange;margin-top:10px;">
                    Bukti pembayaran belum diupload.
                </p>
            <?php endif; ?>

        </div>

    <?php endif; ?>


    <!-- 🟢 KHUSUS COD -->
    <?php if($data['pembayaran']=='cod'): ?>

        <?php
        if($data['status'] == 'menunggu'){
            $statusText = 'MENUNGGU VERIFIKASI ADMIN';
            $statusColor = '#f59e0b';
            $desc1 = 'Pesanan kamu sedang diproses oleh admin.';
            $desc2 = 'Mohon tunggu konfirmasi sebelum pengiriman.';
            $desc3 = 'Jika ada kendala, Silahkan hubungi admin (081234567891).';
            
        }elseif($data['status'] == 'ditolak'){
            $statusText = 'TRANSAKSI DITOLAK ADMIN';
            $statusColor = '#dc2626';
            $desc1 = 'Pesanan kamu ditolak oleh admin.';
            $desc2 = 'Silakan lakukan pemesanan ulang atau hubungi admin.';
            $desc3 = 'Admin Modiva : 081234567891.';
            
        }elseif($data['status'] == 'terverifikasi'){
            $statusText = 'SIAP DIKIRIM';
            $statusColor = '#16a34a';
            $desc1 = 'Pesanan akan segera diproses.';
            $desc2 = 'Mohon tunggu konfirmasi pengiriman dari admin.';
            $desc3 = 'Jika ada kendala, silakan hubungi admin (081234567891).';

        }elseif($data['status'] == 'dikirim'){
            $statusText = 'SEDANG DIKIRIM';
            $statusColor = '#0ea5e9';
            $desc1 = 'Pesanan sedang dikirim ke alamat kamu.';
            $desc2 = 'Siapkan pembayaran saat barang diterima.';
            $desc3 = 'Pastikan nomor HP aktif untuk kurir.';

        }elseif($data['status'] == 'selesai'){
            $statusText = 'PESANAN SELESAI';
            $statusColor = '#16a34a';
            $desc1 = 'Pesanan telah selesai.';
            $desc2 = 'Terima kasih sudah berbelanja.';
            $desc3 = 'Jika ada kendala, hubungi admin (081234567891).';
        }
        ?>

        <div style="margin-top:20px; background:#f0f7ff; padding:15px; border-radius:10px;">
            
            <p>
                <strong style="color:<?= $statusColor; ?>">
                    <?= $statusText; ?>
                </strong>
            </p>

            <p><strong>Metode COD</strong></p>

            <p><?= $desc1; ?></p>
            <p><?= $desc2; ?></p>
            <p><?= $desc3; ?></p>

        </div>

    <?php endif; ?>

    <button class="btn" onclick="window.print()">CETAK INVOICE</button>

</div>

</body>
</html>
