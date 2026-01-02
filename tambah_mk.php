<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Mata Kuliah</h2>

    <form method="post">
        Kode MK
        <input type="text" name="kode" required>

        Nama MK
        <input type="text" name="nama" required>

        SKS
        <input type="number" name="sks" required>

        <input type="submit" name="simpan" value="Simpan">
    </form>
</div>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($cnn,"INSERT INTO matakuliah
    VALUES ('$_POST[kode]','$_POST[nama]','$_POST[sks]')");
    header("location:matakuliah.php");
}
?>

</body>
</html>
