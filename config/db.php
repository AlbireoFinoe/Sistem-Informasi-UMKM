<?php
$conn = new mysqli("localhost", "root", "", "umkm_semarang");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>