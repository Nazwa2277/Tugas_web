<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Daftar Mata Kuliah</h2>

    <div class="nav">
        <a href="tambah_mk.php">Tambah Data</a> |
        <a href="logout.php">Logout</a>
    </div>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($cnn,"SELECT * FROM matakuliah");
        while($d = mysqli_fetch_assoc($data)){
        ?>
        <tr>
            <td><?= $d['kode_mk']; ?></td>
            <td><?= $d['nama_mk']; ?></td>
            <td><?= $d['sks']; ?></td>
            <td>
                <a href="edit_mk.php?kode=<?= $d['kode_mk']; ?>">Edit</a> |
                <a href="hapus_mk.php?kode=<?= $d['kode_mk']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
