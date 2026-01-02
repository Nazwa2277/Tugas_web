<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = mysqli_query($cnn,
       "SELECT * FROM user 
        WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($sql) > 0){
    $_SESSION['login'] = $username;
    header("location:matakuliah.php");
}else{
    echo "Login gagal";
}
?>
