<?php include '../config/auth.php'; ?>

<?php include '../config/db.php';
if(isset($_POST['simpan'])){
$conn->query("INSERT INTO umkm VALUES(null,
'$_POST[nama]','$_POST[pemilik]','$_POST[kategori]',
'$_POST[alamat]','$_POST[lat]','$_POST[lng]','$_POST[kontak]')");
header("Location: list.php");
}
?>
<form method="post">
<h3>Tambah UMKM</h3>
<input name="nama" placeholder="Nama UMKM"><br>
<input name="pemilik" placeholder="Pemilik"><br>
<input name="kategori" placeholder="Kategori"><br>
<textarea name="alamat" placeholder="Alamat"></textarea><br>
<input name="lat" placeholder="Latitude"><br>
<input name="lng" placeholder="Longitude"><br>
<input name="kontak" placeholder="Kontak"><br>
<button name="simpan">Simpan</button>
</form>
