<?php
session_start();
require_once "config/database.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM users 
         WHERE email='$email' 
         AND password='$password'");

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['user_id'] = $data['id'];

        if($data['role'] == 'admin'){
            header("Location: admin/dashboard.php");
        }
        elseif($data['role'] == 'petugas'){
            header("Location: petugas/dashboard.php");
        }
        else{
            header("Location: user/dashboard.php");
        }

        exit;

    } else {
        echo "Email atau Password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login User</title>
<style>
body{font-family:Arial;background:#f4f6f9;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:white;padding:40px;border-radius:10px;width:350px;text-align:center;}
input{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;}
button{width:100%;padding:10px;background:#0d3b66;color:white;border:none;border-radius:5px;}
a{text-decoration:none;color:#0d3b66;}
.error{color:red;}
input::placeholder{
    color:#999;
    font-size:13px;
}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">Masuk</button>
</form>

<br>
Belum punya akun? <a href="register.php">Daftar</a>
</div>

</body>
</html>
