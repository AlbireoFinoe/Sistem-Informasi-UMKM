<?php include '../config/auth.php'; ?>

<?php
include '../config/db.php';
$data = $conn->query("SELECT * FROM umkm WHERE id=$_GET[id]")->fetch_assoc();

if(isset($_POST['update'])){
    $conn->query("UPDATE umkm SET
        nama='$_POST[nama]',
        pemilik='$_POST[pemilik]',
        kategori='$_POST[kategori]',
        alamat='$_POST[alamat]',
        latitude='$_POST[latitude]',
        longitude='$_POST[longitude]',
        kontak='$_POST[kontak]'
        WHERE id=$_GET[id]
    ");
    header("Location: umkm_list.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit UMKM</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">Edit Data UMKM</div>

<div class="container">
    <div class="sidebar">
        <a href="umkm_list.php">⬅ Kembali</a>
    </div>

    <div class="content card">
        <form method="post">
            <input name="nama" value="<?= $data['nama'] ?>">
            <input name="pemilik" value="<?= $data['pemilik'] ?>">
            <input name="kategori" value="<?= $data['kategori'] ?>">
            <textarea name="alamat"><?= $data['alamat'] ?></textarea>
            <input name="latitude" value="<?= $data['latitude'] ?>">
            <input name="longitude" value="<?= $data['longitude'] ?>">
            <input name="kontak" value="<?= $data['kontak'] ?>">
            <button class="btn btn-warning" name="update">Update</button>
        </form>
    </div>
</div>

</body>
</html>
