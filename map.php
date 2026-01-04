<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SIG UMKM Kota Semarang</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#eef2f7;
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#0f172a,#1e3a8a);
    color:#fff;
    padding:22px 40px;
}

/* LAYOUT */
.container{
    display:flex;
    height:calc(100vh - 86px);
}

/* SIDEBAR */
.sidebar{
    width:380px;
    background:#fff;
    border-right:1px solid #e5e7eb;
    padding:20px;
    overflow-y:auto;
}

/* SEARCH */
.search-box input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    margin-bottom:15px;
}

/* CARD */
.umkm-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:16px;
    margin-bottom:12px;
    cursor:pointer;
    transition:.25s;
}
.umkm-card:hover{
    border-color:#2563eb;
    box-shadow:0 12px 25px rgba(0,0,0,.08);
    transform:translateY(-2px);
}
.umkm-card h4{margin:0}
.umkm-card span{
    font-size:12px;
    background:#e0f2fe;
    color:#0369a1;
    padding:4px 10px;
    border-radius:20px;
    display:inline-block;
    margin-top:6px;
}

/* DETAIL BUTTON */
.detail-btn{
    width:100%;
    margin-top:12px;
    padding:10px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:#fff;
    cursor:pointer;
}
.detail-btn:hover{background:#1e40af}

/* MAP */
#map{flex:1}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.6);
    z-index:999;
    align-items:center;
    justify-content:center;
}
.modal-content{
    width:420px;
    background:#fff;
    border-radius:16px;
    padding:22px;
}
.close{
    float:right;
    cursor:pointer;
    font-size:18px;
}
</style>
</head>

<body>

<div class="header">
    <h2>SIG UMKM Kota Semarang</h2>
</div>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">

<div class="search-box">
<input type="text" id="search" placeholder="🔍 Cari UMKM...">
</div>

<?php
$q=$conn->query("SELECT * FROM umkm ORDER BY nama ASC");
while($d=$q->fetch_assoc()){
?>
<div class="umkm-card"
     data-name="<?= strtolower($d['nama']) ?>"
     onclick="focusUMKM(<?= $d['latitude'] ?>,<?= $d['longitude'] ?>,'<?= htmlspecialchars($d['nama']) ?>')">

    <h4><?= htmlspecialchars($d['nama']) ?></h4>
    <span><?= htmlspecialchars($d['kategori']) ?></span>

    <!-- tombol detail -->
    <button class="detail-btn"
        onclick="event.stopPropagation();openModal(
            '<?= htmlspecialchars($d['nama']) ?>',
            '<?= htmlspecialchars($d['kategori']) ?>',
            '<?= htmlspecialchars($d['pemilik']) ?>',
            '<?= htmlspecialchars($d['kontak']) ?>',
            '<?= htmlspecialchars($d['alamat']) ?>'
        )">
        🔍 Lihat Detail
    </button>

</div>
<?php } ?>

<a href="login.php" class="detail-btn" style="margin-top:20px">🔐 Login Admin</a>

</div>

<!-- MAP -->
<div id="map"></div>

</div>

<!-- MODAL -->
<div class="modal" id="modal">
<div class="modal-content">
<span class="close" onclick="closeModal()">✖</span>
<h3 id="mNama"></h3>
<p><b>Kategori:</b> <span id="mKategori"></span></p>
<p><b>Pemilik:</b> <span id="mPemilik"></span></p>
<p><b>Kontak:</b> <span id="mKontak"></span></p>
<p><b>Alamat:</b> <span id="mAlamat"></span></p>
</div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map=L.map('map').setView([-6.966667,110.416667],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

var markers={};

/* FOKUS MAP SAAT CARD DIKLIK */
function focusUMKM(lat,lng,nama){
    map.setView([lat,lng],16);
    if(markers[nama]) markers[nama].openPopup();
}

/* MODAL DETAIL */
function openModal(n,k,p,c,a){
    modal.style.display='flex';
    mNama.innerText=n;
    mKategori.innerText=k;
    mPemilik.innerText=p;
    mKontak.innerText=c;
    mAlamat.innerText=a;
}
function closeModal(){modal.style.display='none';}

/* MARKERS */
<?php
$q=$conn->query("SELECT * FROM umkm");
while($d=$q->fetch_assoc()){
    echo "
    markers['{$d['nama']}']=L.marker([{$d['latitude']},{$d['longitude']}])
    .addTo(map)
    .bindPopup('<b>{$d['nama']}</b><br>{$d['kategori']}');
    ";
}
?>

/* SEARCH */
search.addEventListener('keyup',()=>{
    let v=search.value.toLowerCase();
    document.querySelectorAll('.umkm-card').forEach(c=>{
        c.style.display=c.dataset.name.includes(v)?'block':'none';
    });
});
</script>

</body>
</html>
