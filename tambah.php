<?php

include 'koneksi.php';

if(isset($_POST['simpan']))
{
    mysqli_query($conn,"
    INSERT INTO mahasiswa
    VALUES(
    '',
    '$_POST[npm]',
    '$_POST[nama]',
    '$_POST[kelas]',
    '$_POST[jurusan]'
    )
    ");

    header("Location:index.php");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Tambah Data Mahasiswa</h2>

<form method="POST">

<label>NPM</label>
<input type="text" name="npm" required>

<label>Nama</label>
<input type="text" name="nama" required>

<label>Kelas</label>
<input type="text" name="kelas" required>

<label>Jurusan</label>
<input type="text" name="jurusan" required>

<button name="simpan">
Simpan
</button>

</form>

</div>

</body>
</html>