<?php
$cnn = mysqli_connect("localhost","root","");

if(!$cnn){
    die("Koneksi MySQL gagal");
}

/* Buat Database */
mysqli_query($cnn,"CREATE DATABASE IF NOT EXISTS db_kampus");
mysqli_select_db($cnn,"db_kampus");

/* Tabel User */
mysqli_query($cnn,"CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
)");

/* Tabel Mata Kuliah */
mysqli_query($cnn,"CREATE TABLE IF NOT EXISTS matakuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100),
    sks INT
)");

/* User Default */
mysqli_query($cnn,"INSERT IGNORE INTO user (id,username,password)
VALUES (1,'admin','123')");

echo "SETUP BERHASIL";
?>
