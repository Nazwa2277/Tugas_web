<?php
include "koneksi.php";

$data = mysqli_query($cnn,"SELECT * FROM matakuliah
        WHERE kode_mk='$_GET[kode]'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Edit Mata Kuliah</h2>

    <form method="post">
        Nama Mata Kuliah
        <input type="text" name="nama" value="<?= $d['nama_mk']; ?>" required>

        SKS
        <input type="number" name="sks" value="<?= $d['sks']; ?>" required>

        <input type="submit" name="update" value="Update">
    </form>
</div>

<?php
if(isset($_POST['update'])){
    mysqli_query($cnn,"UPDATE matakuliah SET
        nama_mk='$_POST[nama]',
        sks='$_POST[sks]'
        WHERE kode_mk='$_GET[kode]'");
    header("location:matakuliah.php");
}
?>

</body>
</html>
