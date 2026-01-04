<?php include '../config/db.php'; ?>
<?php include '../config/auth.php'; ?>

<h2>Data UMKM</h2>
<a href="tambah.php">Tambah</a>
<table border="1">
<tr><th>Nama</th><th>Kategori</th><th>Aksi</th></tr>
<?php
$q=$conn->query("SELECT * FROM umkm");
while($d=$q->fetch_assoc()){
echo "<tr><td>$d[nama]</td><td>$d[kategori]</td>
<td><a href='hapus.php?id=$d[id]'>Hapus</a></td></tr>";
}
?>
</table>
