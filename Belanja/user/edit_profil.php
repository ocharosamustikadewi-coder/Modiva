<?php
session_start();
include '../config/database.php';

// cek login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login dulu'); location='../login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// ambil data user
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

// jika user tidak ada
if (!$user) {
    echo "User tidak ditemukan";
    exit;
}
if (isset($_POST['simpan'])) {

    $nama     = $_POST['nama'];
    $no_hp  = $_POST['no_hp'];
    $alamat   = $_POST['alamat'];

    mysqli_query($conn, "
        UPDATE users SET
            nama='$nama',
            no_hp='$no_hp',
            alamat='$alamat'
        WHERE id='$user_id'
    ");

    echo "<script>alert('Profil berhasil diupdate'); location='profil.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
    <style>
    body{
        margin:0;
        font-family:Arial;
        background:#f5f7fa;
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

    /* CONTAINER */
    .container{
        max-width:600px;
        margin:50px auto;
        background:white;
        padding:35px;
        border-radius:14px;
        box-shadow:0 8px 25px rgba(0,0,0,0.08);
    }

    h2{
        margin-top:0;
        color:#0d3b66;
    }

    label{
        font-weight:600;
        display:block;
        margin-top:15px;
        margin-bottom:6px;
    }

    input, textarea{
        width:100%;
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
        transition:.2s;
    }

    input:focus, textarea:focus{
        border-color:#1d5fa7;
        outline:none;
        box-shadow:0 0 0 2px rgba(29,95,167,0.15);
    }

    textarea{
        resize:vertical;
        min-height:90px;
    }

    /* BUTTON */
    .btn-group{
        margin-top:25px;
        display:flex;
        gap:10px;
    }

    .btn{
        padding:10px 18px;
        border:none;
        border-radius:8px;
        font-weight:600;
        cursor:pointer;
        text-decoration:none;
        display:inline-block;
    }

    .btn-save{
        background:#28a745;
        color:white;
    }

    .btn-save:hover{
        background:#218838;
    }

    .btn-cancel{
        background:#6c757d;
        color:white;
    }

    .btn-cancel:hover{
        background:#5a6268;
    }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">

    <div><b>MoDiva</b></div>

    <div class="nav-right">
        <a href="profil.php">← Kembali ke Profil</a>
    </div>

</div>


<div class="container">

    <h2>✏️ Edit Profil</h2>

    <form method="POST">

        <label>Nama</label>
        <input type="text" name="nama"
            value="<?= htmlspecialchars($user['nama']); ?>" required>

        <label>Email</label>
        <input type="email"
            value="<?= htmlspecialchars($user['email']); ?>" readonly>

        <label>Nomor Telepon</label>
        <input type="text" name="no_hp"
            value="<?= htmlspecialchars($user['no_hp']); ?>">

        <label>Alamat</label>
        <textarea name="alamat"><?= htmlspecialchars($user['alamat']); ?></textarea>

        <div class="btn-group">
            <button type="submit" name="simpan" class="btn btn-save">
                💾 Simpan
            </button>

            <a href="profil.php" class="btn btn-cancel">
                Batal
            </a>
        </div>

    </form>

</div>

</body>
</html>
