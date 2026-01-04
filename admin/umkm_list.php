<?php
include '../config/auth.php';
include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data UMKM | Admin SIG Semarang</title>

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
    padding:0 30px;
    font-weight:600;
}

/* LAYOUT */
.wrapper{
    display:flex;
    min-height:calc(100vh - 60px);
}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:#020617;
    padding:20px;
}
.sidebar a{
    display:block;
    color:#e5e7eb;
    text-decoration:none;
    padding:12px;
    border-radius:6px;
    margin-bottom:6px;
}
.sidebar a:hover{
    background:#1e293b;
}

/* CONTENT */
.content{
    flex:1;
    padding:30px;
}

/* CARD */
.card{
    background:#ffffff;
    border-radius:14px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.header h2{
    margin:0;
}

/* BUTTON */
.btn{
    padding:9px 16px;
    border-radius:8px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    display:inline-block;
}
.btn-primary{
    background:#2563eb;
    color:#fff;
}
.btn-danger{
    background:#dc2626;
    color:#fff;
}
.btn:hover{
    opacity:.9;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
table th{
    background:#f8fafc;
    padding:14px;
    text-align:left;
    font-size:13px;
    color:#475569;
}
table td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
    font-size:14px;
}
table tr:hover{
    background:#f1f5f9;
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    Admin Panel – Data UMKM Kota Semarang
</div>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="umkm_list.php">📋 Data UMKM</a>
    <a href="umkm_add.php">➕ Tambah UMKM</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="card">

        <div class="header">
            <h2>Daftar UMKM</h2>
            <a href="umkm_add.php" class="btn btn-primary">+ Tambah UMKM</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama UMKM</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $q = $conn->query("SELECT * FROM umkm ORDER BY nama ASC");
            while($d = $q->fetch_assoc()){
            ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td><?= htmlspecialchars($d['kategori']) ?></td>
                    <td>
                        <a href="umkm_edit.php?id=<?= $d['id'] ?>" class="btn btn-primary">Edit</a>
                        <a href="umkm_delete.php?id=<?= $d['id'] ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Yakin ingin menghapus UMKM ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

</div>

</body>
</html>
