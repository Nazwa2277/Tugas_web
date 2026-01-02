<?php
include "koneksi.php";

if(isset($_GET['kode'])){
    mysqli_query($cnn,"DELETE FROM matakuliah
    WHERE kode_mk='$_GET[kode]'");
}

header("location:matakuliah.php");
?>
