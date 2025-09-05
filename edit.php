<?php
session_start();
include "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kelola_warisan.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data lama
$result = mysqli_query($conn, "SELECT * FROM warisan_budaya WHERE id_warisan = $id");
if (mysqli_num_rows($result) == 0) {
    header("Location: kelola_warisan.php");
    exit;
}
$data = mysqli_fetch_assoc($result);

// Ambil lat lng dengan validasi angka agar JS tidak error
$lat = (isset($data['latitude']) && is_numeric($data['latitude'])) ? $data['latitude'] : -8.65;
$lng = (isset($data['longitude']) && is_numeric($data['longitude'])) ? $data['longitude'] : 116.32;

// Proses update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lat_post = mysqli_real_escape_string($conn, $_POST['latitude']);
    $lng_post = mysqli_real_escape_string($conn, $_POST['longitude']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    // Foto lama
    $foto_lama = $data['foto'];
    $foto = $foto_lama;

    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        $fotoName = basename($_FILES['foto']['name']);
        $fotoPath = $targetDir . time() . '_' . $fotoName;
        $imageFileType = strtolower(pathinfo($fotoPath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg','jpeg','png','gif'];

        if (in_array($imageFileType, $allowedTypes) && $_FILES['foto']['size'] <= 2097152) {
            // Hapus foto lama jika ada
            if (!empty($foto_lama) && file_exists($foto_lama)) unlink($foto_lama);
            move_uploaded_file($_FILES['foto']['tmp_name'], $fotoPath);
            $foto = $fotoPath;
        }
    }

    mysqli_query($conn, "UPDATE warisan_budaya SET 
        nama='$nama', deskripsi='$deskripsi', latitude='$lat_post', longitude='$lng_post', kategori='$kategori', foto='$foto'
        WHERE id_warisan=$id");

    header("Location: kelola_warisan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Warisan Budaya</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
body {
    font-family:'Poppins',sans-serif;
    background:#f0f4f8;
    padding:20px;
    color:#333;
    line-height:1.6;
}
h2 {
    color:#2e7d32; 
    margin-bottom:10px;
}
a.back-btn {
    display:inline-block;
    margin-bottom:20px;
    padding:8px 16px;
    background:#2e7d32;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    transition:0.3s;
}
a.back-btn:hover {
    background:#1b5e20;
}
form {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    max-width:600px;
    margin:auto;
}
form input, form textarea, form select {
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:0.95rem;
}
form textarea {
    resize: vertical;
}
#map {
    height: 300px;
    margin: 10px 0;
    border-radius: 10px;
}
.btn-update {
    padding:8px 16px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    color:#fff;
    background:#0288d1;
    transition:0.3s;
}
.btn-update:hover {
    background:#0277bd;
}
.foto-thumb {
    width:150px;
    height:100px;
    object-fit:cover;
    border-radius:6px;
    margin-bottom:10px;
}
</style>
</head>
<body>

<h2>Edit Warisan Budaya</h2>
<a href="kelola_warisan.php" class="back-btn">⬅ Kembali</a>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="Nama Warisan" value="<?= htmlspecialchars($data['nama']) ?>" required />
    <textarea name="deskripsi" placeholder="Deskripsi" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
    <input type="text" id="latitude" name="latitude" placeholder="Latitude" value="<?= $lat ?>" required readonly />
    <input type="text" id="longitude" name="longitude" placeholder="Longitude" value="<?= $lng ?>" required readonly />
    <select name="kategori" required>
        <option value="" disabled <?= empty($data['kategori']) ? 'selected' : '' ?>>Pilih Kategori</option>
        <option value="Benda" <?= $data['kategori']=='Benda' ? 'selected' : '' ?>>Benda</option>
        <option value="Non Benda" <?= $data['kategori']=='Non Benda' ? 'selected' : '' ?>>Non Benda</option>
    </select>

    <?php if (!empty($data['foto']) && file_exists($data['foto'])): ?>
        <img src="<?= htmlspecialchars($data['foto']) ?>" alt="Foto Lama" class="foto-thumb" />
    <?php else: ?>
        <em>Tidak ada foto</em>
    <?php endif; ?>

    <input type="file" name="foto" accept="image/*" />
    <div id="map"></div>
    <button type="submit" name="update" class="btn-update">Update</button>
</form>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var lat = <?= $lat ?>;
var lng = <?= $lng ?>;

var map = L.map('map').setView([lat, lng], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:'&copy; OpenStreetMap contributors'
}).addTo(map);

var marker = L.marker([lat, lng]).addTo(map);

map.on('click', function(e) {
    var lat = e.latlng.lat;
    var lng = e.latlng.lng;

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    if(marker) map.removeLayer(marker);
    marker = L.marker([lat, lng]).addTo(map);
});
</script>

</body>
</html>
