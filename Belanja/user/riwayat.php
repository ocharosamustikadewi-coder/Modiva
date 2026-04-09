<?php
session_start();
require_once "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id'];
$data = mysqli_query($conn,
    "SELECT * FROM transaksi 
     WHERE user_id='$user_id'
     ORDER BY id DESC");
?>

<h2>Riwayat Pesanan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['tanggal']; ?></td>
    <td>Rp <?= number_format($row['total'],0,',','.'); ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <?php if($row['status'] == 'Menunggu Pembayaran') { ?>
            <a href="upload_bukti.php?id=<?= $row['id']; ?>">
                Upload Bukti
            </a>
        <?php } else { ?>
            -
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>
