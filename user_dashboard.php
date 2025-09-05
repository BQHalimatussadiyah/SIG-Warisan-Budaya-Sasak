<?php
include "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$msg = "";

// Proses pengajuan baru
if (isset($_POST['ajukan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lat = mysqli_real_escape_string($conn, $_POST['latitude']);
    $lng = mysqli_real_escape_string($conn, $_POST['longitude']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $foto = '';
    $id_user = $_SESSION['id_user'];

    // Upload foto jika ada
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        $fotoName = basename($_FILES['foto']['name']);
        $fotoPath = $targetDir . time() . '_' . $fotoName;
        $imageFileType = strtolower(pathinfo($fotoPath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg','jpeg','png','gif'];

        if (in_array($imageFileType, $allowedTypes) && $_FILES['foto']['size'] <= 2097152) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $fotoPath)) {
                $foto = $fotoPath;
            }
        }
    }

    $lokasi = $lat . ',' . $lng;
    $stmt = mysqli_prepare($conn, "INSERT INTO pengajuan_warisan (id_user, nama, deskripsi, lokasi, kategori, foto, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "isssss", $id_user, $nama, $deskripsi, $lokasi, $kategori, $foto);
        mysqli_stmt_execute($stmt);
        $msg = "Pengajuan berhasil dikirim, menunggu persetujuan admin.";
    } else {
        $msg = "Gagal mengirim pengajuan: " . mysqli_error($conn);
    }
}

// Ambil semua pengajuan user sendiri
$id_user = $_SESSION['id_user'];
$pengajuan_user = mysqli_query($conn, "SELECT * FROM pengajuan_warisan WHERE id_user = $id_user ORDER BY id DESC");

// Ambil semua warisan resmi
$data = mysqli_query($conn, "SELECT * FROM warisan_budaya ORDER BY id_warisan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>User Dashboard - SIG Warisan Budaya Sasak</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
body { font-family:'Segoe UI',sans-serif; background:#e8f5e9; margin:0; padding:0; }
header { background:#2e7d32; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h2 { margin:0; font-size:20px; }
header a { color:white; text-decoration:none; background:#c62828; padding:6px 12px; border-radius:6px; }
.container { padding:20px; }
h3 { color:#2e7d32; margin-bottom:15px; }
table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px; }
th, td { padding:12px; border-bottom:1px solid #ddd; text-align:left; vertical-align: middle; }
th { background:#66bb6a; color:white; }
tr:nth-child(even){ background:#f9f9f9; }
.foto-thumb { width: 80px; height: 60px; object-fit: cover; border-radius: 5px; }
form { background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px; }
form h3 { margin-top:0; }
input, select, textarea { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:8px; }
button { background:#2e7d32; color:white; border:none; padding:10px 15px; border-radius:8px; cursor:pointer; }
button:hover { background:#1b5e20; }
#map { height:300px; margin-bottom:15px; border-radius:8px; }
.msg { padding:10px; margin-bottom:15px; border-radius:8px; font-size:14px; }
.success { background:#c8e6c9; color:#256029; }
.error { background:#ffcdd2; color:#c62828; }
.status-pending { color:#ff9800; font-weight:bold; }
.status-diterima { color:#2e7d32; font-weight:bold; }
.status-ditolak { color:#c62828; font-weight:bold; }
</style>
</head>
<body>

<header>
<h2>Halo, <?= htmlspecialchars($_SESSION['email']) ?> 👋</h2>
<a href="logout.php">Logout</a>
</header>

<div class="container">

<?php if (!empty($msg)) echo "<div class='msg success'>$msg</div>"; ?>

<h3>Daftar Warisan Budaya</h3>
<table>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Deskripsi</th>
<th>Lokasi</th>
<th>Kategori</th>
<th>Foto</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $row['id_warisan'] ?></td>
<td><?= htmlspecialchars($row['nama']) ?></td>
<td><?= htmlspecialchars($row['deskripsi']) ?></td>
<td><?= htmlspecialchars($row['latitude']) ?>, <?= htmlspecialchars($row['longitude']) ?></td>
<td><?= htmlspecialchars($row['kategori']) ?></td>
<td>
<?php if (!empty($row['foto']) && file_exists($row['foto'])): ?>
<img src="<?= $row['foto'] ?>" class="foto-thumb" alt="Foto">
<?php else: ?>
<em>Tidak ada</em>
<?php endif; ?>
</td>
</tr>
<?php } ?>
</table>

<h3>Ajukan Warisan Budaya Baru</h3>
<form method="POST" enctype="multipart/form-data">
<input type="text" name="nama" placeholder="Nama Warisan Budaya" required>
<textarea name="deskripsi" placeholder="Deskripsi Warisan" required></textarea>
<input type="text" id="latitude" name="latitude" placeholder="Latitude" required readonly>
<input type="text" id="longitude" name="longitude" placeholder="Longitude" required readonly>
<select name="kategori" required>
<option value="">-- Pilih Kategori --</option>
<option value="Benda">Benda</option>
<option value="Non Benda">Non Benda</option>
</select>
<input type="file" name="foto" accept="image/*">
<div id="map"></div>
<button type="submit" name="ajukan">Kirim Pengajuan</button>
</form>

<h3>Daftar Pengajuan Anda</h3>
<?php if($pengajuan_user && mysqli_num_rows($pengajuan_user) > 0): ?>
<table>
<tr>
<th>ID</th>
<th>Nama Warisan</th>
<th>Deskripsi</th>
<th>Lokasi</th>
<th>Kategori</th>
<th>Foto</th>
<th>Status</th>
</tr>
<?php while($row = mysqli_fetch_assoc($pengajuan_user)) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['nama']) ?></td>
<td><?= htmlspecialchars($row['deskripsi']) ?></td>
<td><?= htmlspecialchars($row['lokasi']) ?></td>
<td><?= htmlspecialchars($row['kategori']) ?></td>
<td>
<?php if(!empty($row['foto']) && file_exists($row['foto'])): ?>
<img src="<?= $row['foto'] ?>" class="foto-thumb">
<?php else: ?>
<em>Tidak ada</em>
<?php endif; ?>
</td>
<td>
<?php 
if($row['status']=='pending') echo "<span class='status-pending'>Pending</span>";
elseif($row['status']=='diterima') echo "<span class='status-diterima'>Diterima</span>";
elseif($row['status']=='ditolak') echo "<span class='status-ditolak'>Ditolak</span>";
?>
</td>
</tr>
<?php } ?>
</table>
<?php else: ?>
<p>Belum ada pengajuan yang dilakukan.</p>
<?php endif; ?>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([-8.65, 116.32], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

var marker;
map.on('click', function(e) {
    var lat = e.latlng.lat.toFixed(6);
    var lng = e.latlng.lng.toFixed(6);
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    if(marker) {
        map.removeLayer(marker);
    }
    marker = L.marker([lat, lng]).addTo(map);
});
</script>

</body>
</html>
