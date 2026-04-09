<?php
require_once "config/database.php";

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($conn,"INSERT INTO users 
        (nama, email, password, role)
        VALUES
        ('$nama','$email','$password','user')");

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
body{font-family:Arial;background:#f4f6f9;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:white;padding:40px;border-radius:10px;width:350px;text-align:center;}
input{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;}
button{width:100%;padding:10px;background:#1d5fa7;color:white;border:none;border-radius:5px;}
</style>
</head>
<body>

<div class="box">
<h2>Register</h2>

<form method="POST">
<input type="text" name="nama" placeholder="Nama" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Daftar</button>
</form>

</div>

</body>
</html>
