<?php
include "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Tambah data
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lat = mysqli_real_escape_string($conn, $_POST['latitude']);
    $lng = mysqli_real_escape_string($conn, $_POST['longitude']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        $fotoName = basename($_FILES['foto']['name']);
        $fotoPath = $targetDir . time() . '_' . $fotoName;
        $imageFileType = strtolower(pathinfo($fotoPath, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg','jpeg','png','gif'];
        if (in_array($imageFileType, $allowedTypes) && $_FILES['foto']['size'] <= 2097152) {
            move_uploaded_file($_FILES['foto']['tmp_name'], $fotoPath);
            $foto = $fotoPath;
        }
    }

    mysqli_query($conn, "INSERT INTO warisan_budaya (nama, deskripsi, latitude, longitude, kategori, foto) 
                         VALUES ('$nama','$deskripsi','$lat','$lng','$kategori','$foto')");
    header("Location: kelola_warisan.php");
    exit;
}

// Ambil semua data
$data = mysqli_query($conn,"SELECT * FROM warisan_budaya ORDER BY id_warisan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Warisan Budaya</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
/* GENERAL */
body {
    font-family:'Poppins',sans-serif;
    background:#f0f4f8;
    padding:20px;
    color:#333;
    line-height:1.6;
}
h2, h3 { color:#2e7d32; margin-bottom:10px; }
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
a.back-btn:hover { background:#1b5e20; }

/* FORM */
form {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    margin-bottom:30px;
}
form input, form textarea, form select {
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:0.95rem;
}
form textarea { resize: vertical; }
#map { height:300px; margin:10px 0; border-radius:10px; }

/* BUTTONS */
.btn {
    padding:8px 16px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    color:#fff;
    transition:0.3s;
    text-decoration:none;
    display:inline-block;
}
.btn-add { background:#2e7d32; }
.btn-add:hover { background:#1b5e20; }
.btn-edit { background:#0288d1; }
.btn-edit:hover { background:#0277bd; }
.btn-del { background:#c62828; }
.btn-del:hover { background:#b71c1c; }

/* TABLE */
table {
    width:100%;
    border-collapse: collapse;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    background:#fff;
}
th, td { padding:12px 15px; text-align:left; vertical-align:middle; }
th {
    background:#2e7d32;
    color:#fff;
    text-transform:uppercase;
    font-weight:600;
}
tr:nth-child(even){ background:#f7f9fc; }
tr:hover{ background:#e8f5e9; }
.foto-thumb { width:80px; height:60px; object-fit:cover; border-radius:6px; }
td .btn { margin:2px 4px 2px 0; }
</style>
</head>
<body>

<h2>Kelola Warisan Budaya</h2>
<a href="admin_dashboard.php" class="back-btn">⬅ Kembali</a>

<form method="POST" enctype="multipart/form-data">
    <h3>Tambah Warisan Baru</h3>
    <input type="text" name="nama" placeholder="Nama Warisan" required>
    <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>
    <input type="text" id="latitude" name="latitude" placeholder="Latitude" required readonly>
    <input type="text" id="longitude" name="longitude" placeholder="Longitude" required readonly>
    <select name="kategori" required>
        <option value="" disabled selected>Pilih Kategori</option>
        <option value="Benda">Benda</option>
        <option value="Non Benda">Non Benda</option>
    </select>
    <input type="file" name="foto" accept="image/*" required>
    <div id="map"></div>
    <button type="submit" name="tambah" class="btn btn-add">Tambah</button>
</form>

<h3>Daftar Warisan Budaya</h3>
<table>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Deskripsi</th>
    <th>Lokasi</th>
    <th>Kategori</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>
<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['id_warisan'] ?></td>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td><?= htmlspecialchars($row['deskripsi']) ?></td>
    <td><?= $row['latitude'] ?>, <?= $row['longitude'] ?></td>
    <td><?= $row['kategori'] ?></td>
    <td>
        <?php if(!empty($row['foto']) && file_exists($row['foto'])): ?>
        <img src="<?= $row['foto'] ?>" class="foto-thumb">
        <?php else: ?>
        <em>Tidak ada</em>
        <?php endif; ?>
    </td>
    <td style="white-space:nowrap;">
        <a href="edit.php?id=<?= $row['id_warisan'] ?>" class="btn btn-edit">Edit</a>
        <a href="hapus.php?id=<?= $row['id_warisan'] ?>" class="btn btn-del" onclick="return confirm('Hapus data ini?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([-8.65, 116.32], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:'&copy; OpenStreetMap contributors'
}).addTo(map);

var marker;
map.on('click', function(e){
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
