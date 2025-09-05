<?php
session_start();
include 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID tidak valid');
}

$id = (int)$_GET['id'];

// Ambil data warisan budaya berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM warisan_budaya WHERE id_warisan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Data tidak ditemukan');
}

$place = $result->fetch_assoc();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail - <?= htmlspecialchars($place['nama']) ?></title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: #f9fafb;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    header, footer {
      background: #34495e;
      color: #ecf0f1;
      padding: 20px;
      text-align: center;
    }
    main {
      flex-grow: 1;
      max-width: 900px;
      margin: 20px auto;
      padding: 0 20px;
    }
    h2 {
      margin-bottom: 15px;
      color: #2c3e50;
    }
    p {
      line-height: 1.6;
      margin-bottom: 20px;
      color: #333;
    }
    img.place-img {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 15px;
      margin-bottom: 20px;
      border: 3px solid #34495e;
    }
    #map {
      width: 100%;
      height: 450px;
      border-radius: 18px;
      border: 3px solid #34495e;
      margin-bottom: 20px;
    }
    button {
      background: #e67e22;
      color: #fff;
      padding: 10px 18px;
      border: none;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      margin-right: 10px;
    }
    button:hover {
      background: #d35400;
    }
  </style>
</head>
<body>

<header>
  <h1>SIG Warisan Budaya Sasak</h1>
  <?php if ($username): ?>
    <p>Halo, <b><?= htmlspecialchars(ucfirst($username)) ?></b></p>
  <?php endif; ?>
</header>

<main>
  <h2><?= htmlspecialchars($place['nama']) ?></h2>

  <?php if (!empty($place['foto'])): ?>
    <img src="<?= htmlspecialchars($place['foto']) ?>" alt="<?= htmlspecialchars($place['nama']) ?>" class="place-img" />
  <?php else: ?>
    <img src="placeholder.jpg" alt="Tidak ada gambar" class="place-img" />
  <?php endif; ?>

  <p><?= nl2br(htmlspecialchars($place['deskripsi'])) ?></p>

  <div id="map"></div>

  <p><strong>Koordinat:</strong> <?= htmlspecialchars($place['latitude']) ?>, <?= htmlspecialchars($place['longitude']) ?></p>

  <button onclick="window.open('https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($place['latitude']) ?>,<?= urlencode($place['longitude']) ?>','_blank')">
    Lihat Rute Google Maps
  </button>
  <button onclick="window.history.back()">Kembali</button>
</main>

<footer>&copy; <?= date('Y') ?> SIG Warisan Budaya Sasak - Pulau Lombok</footer>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  var map = L.map('map').setView([<?= $place['latitude'] ?>, <?= $place['longitude'] ?>], 15);
  
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  var marker = L.marker([<?= $place['latitude'] ?>, <?= $place['longitude'] ?>]).addTo(map);
  
  marker.bindPopup("<b><?= addslashes($place['nama']) ?></b><br><a href='https://www.google.com/maps/dir/?api=1&destination=<?= $place['latitude'] ?>,<?= $place['longitude'] ?>' target='_blank'>Lihat Rute</a>").openPopup();
</script>

</body>
</html>
