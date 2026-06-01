<?php

include 'koneksi.php';

$id=$_GET['id'];

$data=mysqli_query($conn,
"SELECT * FROM mahasiswa
WHERE id='$id'");

$d=mysqli_fetch_array($data);

if(isset($_POST['update']))
{
mysqli_query($conn,"
UPDATE mahasiswa SET
npm='$_POST[npm]',
nama='$_POST[nama]',
kelas='$_POST[kelas]',
jurusan='$_POST[jurusan]'
WHERE id='$id'
");

header("Location:index.php");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Edit Data Mahasiswa</h2>

<form method="POST">

NPM
<input type="text" name="npm" value="<?= $d['npm']; ?>">

Nama
<input type="text" name="nama" value="<?= $d['nama']; ?>">

Kelas
<input type="text" name="kelas" value="<?= $d['kelas']; ?>">

Jurusan
<input type="text" name="jurusan" value="<?= $d['jurusan']; ?>">

<button name="update">Update</button>

</form>

</div>

</body>
</html>