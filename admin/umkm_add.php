<?php include '../config/auth.php'; ?>

<?php
include '../config/db.php';
if(isset($_POST['simpan'])){
    $conn->query("INSERT INTO umkm VALUES(
        null,
        '$_POST[nama]',
        '$_POST[pemilik]',
        '$_POST[kategori]',
        '$_POST[alamat]',
        '$_POST[latitude]',
        '$_POST[longitude]',
        '$_POST[kontak]'
    )");
    header("Location: umkm_list.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah UMKM</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">Tambah Data UMKM</div>

<div class="container">
    <div class="sidebar">
        <a href="umkm_list.php">⬅ Kembali</a>
    </div>

    <div class="content card">
        <form method="post">
            <input name="nama" placeholder="Nama UMKM" required>
            <input name="pemilik" placeholder="Pemilik" required>
            <input name="kategori" placeholder="Kategori (Kuliner/Jasa)" required>
            <textarea name="alamat" placeholder="Alamat"></textarea>
            <input name="latitude" placeholder="Latitude">
            <input name="longitude" placeholder="Longitude">
            <input name="kontak" placeholder="Kontak">
            <button class="btn btn-primary" name="simpan">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>
