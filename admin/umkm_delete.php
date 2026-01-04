<?php include '../config/auth.php'; ?>

<?php
include '../config/db.php';
$conn->query("DELETE FROM umkm WHERE id=$_GET[id]");
header("Location: umkm_list.php");
