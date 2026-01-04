<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Welcome | SIG UMKM Kota Semarang</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#020617;
    color:#fff;
    overflow:hidden;
}

/* BACKGROUND */
.hero{
    position:relative;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:
        linear-gradient(120deg,rgba(2,6,23,.9),rgba(15,23,42,.85)),
        url('https://upload.wikimedia.org/wikipedia/commons/9/9c/Lawang_Sewu_Semarang.jpg');
    background-size:cover;
    background-position:center;
}

/* OVERLAY EFFECT */
.hero::after{
    content:"";
    position:absolute;
    inset:0;
    background:radial-gradient(circle at top right,rgba(56,189,248,.15),transparent 60%);
    pointer-events:none;
}


/* CONTENT */
.hero-content{
    position:relative;
    max-width:900px;
    padding:60px;
    text-align:left;
    animation:fadeUp 1.2s ease;
}

/* TEXT */
.hero-content h1{
    font-size:42px;
    line-height:1.2;
    margin-bottom:15px;
}
.hero-content h1 span{
    color:#38bdf8;
}
.hero-content p{
    max-width:650px;
    font-size:17px;
    line-height:1.7;
    color:#cbd5f5;
}

/* BUTTON GROUP */
.actions{
    margin-top:35px;
    display:flex;
    gap:15px;
}
.btn{
    padding:14px 32px;
    border-radius:40px;
    text-decoration:none;
    font-weight:600;
    font-size:15px;
    transition:.3s;
}
.btn-primary{
    background:#2563eb;
    color:#fff;
}
.btn-primary:hover{
    background:#1e40af;
    transform:translateY(-3px);
}
.btn-outline{
    border:1px solid rgba(255,255,255,.3);
    color:#fff;
}
.btn-outline:hover{
    background:rgba(255,255,255,.1);
}

/* INFO BAR */
.info{
    display:flex;
    gap:30px;
    margin-top:40px;
}
.info div{
    font-size:14px;
    color:#94a3b8;
}
.info b{
    color:#e5e7eb;
}

/* FOOTER */
.footer{
    position:absolute;
    bottom:25px;
    width:100%;
    text-align:center;
    font-size:13px;
    color:#94a3b8;
}

/* ANIMATION */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* RESPONSIVE */
@media(max-width:768px){
    .hero-content{
        padding:30px;
        text-align:center;
    }
    .actions{
        justify-content:center;
        flex-wrap:wrap;
    }
    .info{
        justify-content:center;
        flex-wrap:wrap;
    }
}
</style>
</head>

<body>

<div class="hero">
    <div class="hero-content">
        <h1>
            Selamat Datang di<br>
            <span>Sistem Informasi Geografis UMKM</span>
        </h1>

        <p>
            Platform digital resmi Pemerintah Kota Semarang untuk mendukung
            pengelolaan, pemetaan, dan pengembangan Usaha Mikro Kecil dan Menengah
            secara transparan, terintegrasi, dan berbasis data spasial.
        </p>

        <div class="actions">
            <a href="map.php" class="btn btn-primary">🗺️ Masuk ke Peta UMKM</a>
            <a href="login.php" class="btn btn-outline">🔐 Login Admin</a>
        </div>

        <div class="info">
            <div><b>📍 Kota</b><br>Semarang</div>
            <div><b>🏢 Program</b><br>Smart City</div>
            <div><b>📊 Fokus</b><br>Pemetaan UMKM</div>
        </div>
    </div>

    <div class="footer">
        © <?= date('Y') ?> Pemerintah Kota Semarang • Sistem Informasi Resmi
    </div>
</div>

</body>
</html>
