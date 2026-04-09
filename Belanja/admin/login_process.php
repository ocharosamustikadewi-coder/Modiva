<?php
session_start();
include "../config/database.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
 "SELECT * FROM users 
  WHERE email='$email' 
  AND password='$password' 
  AND role='admin'");

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['admin'] = $data;
    header("Location: dashboard.php");
} else {
    echo "Login gagal!";
}
