<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM users WHERE id='$id'"));

if(isset($_POST['update'])){

    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $no_hp  = $_POST['no_hp'];
    $role   = $_POST['role'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE users SET
        nama='$nama',
        email='$email',
        no_hp='$no_hp',
        role='$role',
        status='$status'
        WHERE id='$id'");

    header("Location: user.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<style>
body{font-family:Arial;background:#f4f6f9;}
.container{width:60%;margin:40px auto;}
.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
input, select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}
button{
    background:#3498db;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="container">
<div class="card">

<h2>Edit User</h2>

<form method="POST">

<input type="text" name="nama" value="<?= $data['nama']; ?>" required>
<input type="email" name="email" value="<?= $data['email']; ?>" required>
<input type="text" name="no_hp" value="<?= $data['no_hp']; ?>" required>

<select name="role">
    <option value="admin" <?= $data['role']=='admin'?'selected':''; ?>>Admin</option>
    <option value="petugas" <?= $data['role']=='petugas'?'selected':''; ?>>Petugas</option>
    <option value="user" <?= $data['role']=='user'?'selected':''; ?>>User</option>
</select>

<select name="status">
    <option value="aktif" <?= $data['status']=='aktif'?'selected':''; ?>>Aktif</option>
    <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':''; ?>>Nonaktif</option>
</select>

<button type="submit" name="update">Update</button>

</form>

</div>
</div>

</body>
</html>
