<?php
session_start();
include 'config.php'; // koneksi database

$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;

// Ambil data warisan budaya
$query = "SELECT * FROM warisan_budaya ORDER BY id_warisan DESC";
$result = mysqli_query($conn, $query);

$places = [];
while ($row = mysqli_fetch_assoc($result)) {
    $places[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>SIG Warisan Budaya Sasak</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
<style>
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:linear-gradient(135deg,#74ebd5 0%,#9face6 100%); min-height:100vh; display:flex; flex-direction:column; color:#333; line-height:1.6; }
header { background:#34495e; color:#ecf0f1; padding:20px 40px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 3px 10px rgba(0,0,0,0.2); position:sticky; top:0; z-index:1000; }
header h1 { font-weight:700; font-size:1.9rem; letter-spacing:1.1px; }
nav { display:flex; gap:15px; align-items:center; }
nav span { font-weight:600; font-size:1rem; }
.btn { background:#e67e22; border:none; padding:10px 18px; border-radius:8px; font-weight:600; color:#fff; cursor:pointer; box-shadow:0 5px 15px rgba(230,126,34,0.6); transition:0.3s; }
.btn:hover { background:#d35400; box-shadow:0 7px 20px rgba(211,84,0,0.8); }
main { max-width:1200px; margin:30px auto 50px; padding:0 20px; flex-grow:1; }
#map { width:100%; height:450px; border-radius:18px; box-shadow:0 10px 30px rgba(0,0,0,0.15); border:3px solid #121213ff; margin-bottom:40px; transition:transform 0.3s; }
#map:hover { transform:scale(1.02); }
h2.section-title { text-align:center; font-size:2.2rem; font-weight:700; margin-bottom:35px; color:#2c3e50; text-shadow:1px 1px 3px rgba(0,0,0,0.12); }

/* Card list */
.list {
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
}
.card { background:#fff; border-radius:20px; box-shadow:0 12px 25px rgba(0,0,0,0.12); display:flex; flex-direction:column; overflow:hidden; transition:transform 0.3s ease, box-shadow 0.3s ease; cursor:pointer; }
.card:hover { transform:translateY(-5px); box-shadow:0 15px 30px rgba(0,0,0,0.15); }
.card-img { width:100%; height:140px; object-fit:cover; border-bottom:4px solid #e67e22; transition:filter 0.3s ease; }
.card:hover .card-img { filter:brightness(1.12); }
.card-content { padding:15px 20px 20px; flex-grow:1; display:flex; flex-direction:column; justify-content:space-between; }
.card h6{ font-size:1.5em; color:#34495e; margin-bottom:10px; }
.card p { color:#666; font-size:0.95rem; flex-grow:1; line-height:1.4; margin-bottom:15px; overflow:hidden; text-overflow:ellipsis; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; }
.btn-detail { align-self:flex-start; background:#3498db; border:none; padding:8px 18px; border-radius:12px; font-weight:700; color:#fff; cursor:pointer; box-shadow:0 5px 15px rgba(52,152,219,0.7); transition:0.3s; text-transform:uppercase; letter-spacing:0.7px; font-size:0.85rem; }
.btn-detail:hover { background:#2980b9; box-shadow:0 7px 20px rgba(41,128,185,0.85); }
.btn-link {
  color: white;
  text-decoration: none;
  font-weight: 600;
  cursor: pointer;
  transition: color 0.3s;
}

.btn-link:hover {
  color: #ddd; /* warna putih agak terang saat hover */
}

footer { background:#34495e; color:#ecf0f1; text-align:center; padding:18px 20px; font-size:0.95rem; box-shadow:0 -3px 10px rgba(0,0,0,0.18); user-select:none; }

/* Responsive */
@media(max-width:600px){
  header{flex-direction:column;gap:15px;padding:15px 20px;}
  header h1{font-size:1.5rem;}
  .btn{padding:8px 14px;font-size:0.9rem;}
  .card-img{height:120px;}
  main{margin:20px 15px 40px;}
}
</style>
</head>
<body>

<header>
<h1>SIG Warisan Budaya Sasak</h1>
<nav>
<?php if (!$username): ?>
   <a href="index.php" class="btn-link">Home</a>
<a href="about.php" class="btn-link">About</a>
<a href="data.php" class="btn-link">Data Warisan</a>
    <button class="btn" onclick="window.location.href='login.php'">Login</button>

<?php else: ?>
    <span>Halo, <b><?= htmlspecialchars(ucfirst($username)) ?></b></span>
    <button class="btn" onclick="window.location.href='logout.php'">Logout</button>
<?php endif; ?>
</nav>
</header>

<main>
<div id="map"></div>

<h2 class="section-title">Daftar Warisan Budaya Sasak</h2>
<div class="list">
<?php if (count($places) > 0): ?>
  <?php foreach ($places as $place): ?>
    <div class="card" onclick="window.location.href='detail.php?id=<?= $place['id_warisan'] ?>'">
      <img src="<?= htmlspecialchars($place['foto'] ?: 'images/default.jpg') ?>" alt="<?= htmlspecialchars($place['nama']) ?>" class="card-img" loading="lazy" />
      <div class="card-content">
        <h3><?= htmlspecialchars($place['nama']) ?></h3>
        <p><?= htmlspecialchars($place['deskripsi']) ?></p>
        <button class="btn-detail" 
            onclick="event.stopPropagation(); window.location.href='detail.php?id=<?= $place['id_warisan'] ?>';">
          Selengkapnya
        </button>
      </div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p style="text-align:center; color:#555;">Belum ada data warisan budaya yang ditambahkan.</p>
<?php endif; ?>
</div>
</main>

<footer>
&copy; <?= date('Y') ?> SIG Warisan Budaya Sasak - Pulau Lombok
</footer>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([-8.75, 116.27], 11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

var places = <?= json_encode(array_map(function($p){
  return [
    'id' => $p['id_warisan'],
    'name' => $p['nama'],
    'lat' => (float)$p['latitude'],
    'lng' => (float)$p['longitude'],
    'foto' => $p['foto'],
    'alamat' => isset($p['alamat']) ? $p['alamat'] : ''
  ];
}, $places)); ?>;

places.forEach(function(place){
  var marker = L.marker([place.lat, place.lng]).addTo(map);

  var imgSrc = place.foto ? place.foto : 'https://placehold.co/200x150?text=No+Image';

  function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, "&amp;")
               .replace(/</g, "&lt;")
               .replace(/>/g, "&gt;")
               .replace(/"/g, "&quot;")
               .replace(/'/g, "&#039;");
  }

  var popupContent = `
    <div style="width:220px; text-align:center;">
      <img src="${imgSrc}" 
           onerror="this.onerror=null;this.src='https://placehold.co/200x150?text=No+Image';" 
           alt="${escapeHtml(place.name)}" 
           style="width:100%; height:120px; object-fit:cover; border-radius:8px; margin-bottom:8px;">
      <h2 class"mt-2">${escapeHtml(place.name)}</h2>
      <p class="mb-2 small" style="color:#555;">${escapeHtml(place.alamat)}</p>
      <a href="detail.php?id=${encodeURIComponent(place.id)}" 
         class="btn btn-sm btn-warning rounded-pill" 
         style="text-decoration:none; font-weight:bold;">
         Lihat Detail
      </a>
    </div>
  `;

  marker.bindPopup(popupContent);
});
</script>

</body>
</html>
