<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header kanan">

    <div class="teks">
        <h1>UNIVERSITAS INDRAPRASTA PGRI</h1>
        <p>Sistem Informasi Data Mahasiswa</p>
    </div>

    <img src="img/logo_unindra_nb.png" class="logo-kanan">

</div>

<div class="container">

    <h2>Data Mahasiswa</h2>

    <a href="tambah.php" class="btn tambah">
        Tambah Data
    </a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>NPM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php

        $no = 1;

        $data = mysqli_query($conn,
        "SELECT * FROM mahasiswa");

        while($d = mysqli_fetch_array($data))
        {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['npm']; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['kelas']; ?></td>
            <td><?= $d['jurusan']; ?></td>

            <td>
                <a href="edit.php?id=<?= $d['id']; ?>">Edit</a>
                |
                <a href="hapus.php?id=<?= $d['id']; ?>">Hapus</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>