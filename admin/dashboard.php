<?php
include '../config/db.php';
include '../config/auth.php';

/* STATISTIK */
$total = $conn->query("SELECT COUNT(*) t FROM umkm")->fetch_assoc()['t'];
$kuliner = $conn->query("SELECT COUNT(*) t FROM umkm WHERE kategori='Kuliner'")->fetch_assoc()['t'];
$jasa = $conn->query("SELECT COUNT(*) t FROM umkm WHERE kategori='Jasa'")->fetch_assoc()['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin | SIG UMKM Semarang</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#f1f5f9;
}

/* TOPBAR */
.topbar{
    height:60px;
    background:#0f172a;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
}
.topbar span{
    font-size:14px;
    opacity:.8;
}

/* LAYOUT */
.wrapper{
    display:flex;
    height:calc(100vh - 60px);
}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:#020617;
    color:#fff;
    padding:20px;
}
.sidebar h3{
    font-size:14px;
    opacity:.6;
    margin-bottom:10px;
}
.sidebar a{
    display:block;
    padding:12px;
    color:#e5e7eb;
    text-decoration:none;
    border-radius:6px;
    margin-bottom:6px;
}
.sidebar a:hover{
    background:#1e293b;
}

/* CONTENT */
.content{
    flex:1;
    padding:25px;
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}
.card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
}
.card h4{
    margin:0;
    font-size:14px;
    color:#64748b;
}
.card h2{
    margin:10px 0 0;
    font-size:28px;
    color:#020617;
}
.card small{
    color:#94a3b8;
}

/* WELCOME */
.welcome{
    margin-bottom:20px;
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <b>Admin Dashboard UMKM Kota Semarang</b>
    <span>Smart City System</span>
</div>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>MENU</h3>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="umkm_list.php">📋 Data UMKM</a>
    <a href="umkm_add.php">➕ Tambah UMKM</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="welcome">
        <h2>Selamat Datang, Admin 👋</h2>
        <p style="color:#64748b">
            Sistem pengelolaan data UMKM Kota Semarang berbasis GIS
        </p>
    </div>

    <div class="stats">
        <div class="card">
            <h4>Total UMKM</h4>
            <h2><?= $total ?></h2>
            <small>Seluruh UMKM terdaftar</small>
        </div>

        <div class="card">
            <h4>UMKM Kuliner</h4>
            <h2><?= $kuliner ?></h2>
            <small>Sektor makanan & minuman</small>
        </div>

        <div class="card">
            <h4>UMKM Jasa</h4>
            <h2><?= $jasa ?></h2>
            <small>Sektor jasa</small>
        </div>
    </div>

</div>
</div>

</body>
</html>
