<?php
include "config.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fungsi helper untuk prepared statement
function execute_prepared_query($conn, $query, $types, ...$params) {
    $stmt = mysqli_prepare($conn, $query);
    if ($stmt === false) {
        die("Prepare failed: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Proses terima/tolak pengajuan
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if (!in_array($action, ['setuju', 'tolak'])) {
        header("Location: admin_dashboard.php");
        exit;
    }

    if ($action === 'setuju') {
        $stmt = execute_prepared_query($conn, "SELECT * FROM pengajuan_warisan WHERE id = ?", "i", $id);
        $result = mysqli_stmt_get_result($stmt);
        $pengajuan = mysqli_fetch_assoc($result);

        if ($pengajuan) {
            $nama = $pengajuan['nama'];
            $deskripsi = $pengajuan['deskripsi'];
            $lokasi = $pengajuan['lokasi'];
            $kategori = $pengajuan['kategori'];
            $foto = $pengajuan['foto'];

            // Ambil latitude dan longitude
            $lat = $lng = '';
            if (!empty($lokasi) && strpos($lokasi, ',') !== false) {
                list($lat, $lng) = explode(',', $lokasi);
            }

            // Masukkan ke tabel warisan_budaya
            execute_prepared_query($conn, 
                "INSERT INTO warisan_budaya (nama, deskripsi, latitude, longitude, kategori, foto) VALUES (?, ?, ?, ?, ?, ?)", 
                "ssssss", $nama, $deskripsi, $lat, $lng, $kategori, $foto);

            // Update status pengajuan
            execute_prepared_query($conn, "UPDATE pengajuan_warisan SET status='diterima' WHERE id = ?", "i", $id);
        }
    } elseif ($action === 'tolak') {
        execute_prepared_query($conn, "UPDATE pengajuan_warisan SET status='ditolak' WHERE id = ?", "i", $id);
    }

    header("Location: admin_dashboard.php");
    exit;
}

// Ambil semua pengajuan pending
$pengajuan = mysqli_query($conn, "SELECT p.id, p.nama, p.deskripsi, p.lokasi, p.kategori, p.foto, u.nama AS nama_user 
                                  FROM pengajuan_warisan p 
                                  JOIN users u ON p.id_user = u.id_user 
                                  WHERE p.status='pending'");

// Cek query berhasil
if ($pengajuan === false) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - SIG Warisan Budaya Sasak</title>
<style>
body { margin:0; font-family:'Segoe UI',sans-serif; background:#f4f9f4; }
.navbar { background:#2e7d32; padding:15px 30px; color:#fff; display:flex; justify-content:space-between; align-items:center; box-shadow:0px 4px 10px rgba(0,0,0,0.1); }
.navbar h1 { margin:0; font-size:20px; }
.navbar a { color:#fff; text-decoration:none; margin-left:20px; font-weight:bold; transition:0.3s; }
.navbar a:hover { color:#c8e6c9; }
.container { padding:30px; }
.cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; margin-top:20px; }
.card { background:#fff; padding:20px; border-radius:15px; box-shadow:0px 6px 20px rgba(0,0,0,0.1); transition:transform 0.3s ease; }
.card:hover { transform:translateY(-5px); }
.card h3 { margin:0 0 10px; color:#2e7d32; }
.card p { color:#555; font-size:14px; }
.logout-btn { background:#c62828; padding:10px 18px; border-radius:8px; color:white; text-decoration:none; font-size:14px; transition:0.3s; }
.logout-btn:hover { background:#b71c1c; }
table {
  width: 100%;
  border-collapse: collapse;
  table-layout: auto; /* agar lebar kolom otomatis */
}

th, td {
  padding: 12px;
  border: 1px solid #ddd;
  vertical-align: top;
  text-align: left;
}

td.deskripsi {
  white-space: pre-line;      /* tampilkan enter */
  word-wrap: break-word;      /* biar teks panjang turun ke bawah */
  max-width: 400px;           /* batas lebar kolom deskripsi */
}

td.aksi {
  white-space: nowrap;        /* biar tombol tidak turun ke bawah */
  width: 150px;               /* lebar tetap untuk kolom aksi */
}

.btn {
  display: inline-block;
  padding: 6px 12px;
  margin: 4px 2px;
  background-color: #3498db;
  color: white;
  border: none;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.85rem;
  cursor: pointer;
}

.btn-setuju {
  background-color: #2ecc71;
}

.btn-tolak {
  background-color: #e74c3c;
}


th, td { padding:12px; border-bottom:1px solid #ddd; text-align:left; vertical-align:middle; }
th { background:#66bb6a; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
.btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; font-size:13px; }
.btn-setuju { background:#2e7d32; color:white; }
.btn-tolak { background:#c62828; color:white; }
.btn:hover { opacity:0.9; }
.btn-action { display:inline-block; padding:8px 14px; margin-top:10px; background:#2e7d32; color:white; border-radius:8px; text-decoration:none; font-weight:600; transition:0.3s; }
.btn-action:hover { background:#1b5e20; }
</style>
</head>
<body>
<div class="navbar">
<h1>Admin Dashboard</h1>
<div>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>
</div>

<div class="container">
<h2>Selamat datang, Admin 👋</h2>
<p>Anda sedang berada di halaman dashboard administrator.</p>

<div class="cards">
    <div class="card">
        <h3>📜 Kelola Warisan</h3>
        <p>Tambah, ubah, atau hapus data warisan budaya Sasak di sistem.</p>
        <a href="kelola_warisan.php" class="btn-action">Kelola Sekarang</a>
    </div>
    <div class="card">
        <h3>👥 Kelola User</h3>
        <p>Kelola akun pengguna yang terdaftar dalam sistem.</p>
        <a href="kelola_users.php" class="btn-action">Kelola Sekarang</a>
    </div>
</div>

<h2>Pengajuan Warisan Budaya Pending</h2>
<?php if ($pengajuan && mysqli_num_rows($pengajuan) > 0): ?>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nama Warisan</th>
<th>Deskripsi</th>
<th>Lokasi</th>
<th>Kategori</th>
<th>Diajukan oleh</th>
<th>Foto</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($row = mysqli_fetch_assoc($pengajuan)) { ?>
<tr>
<td><?= htmlspecialchars($row['id']) ?></td>
<td><?= htmlspecialchars($row['nama']) ?></td>
<td><?= htmlspecialchars($row['deskripsi']) ?></td>
<td><?= htmlspecialchars($row['lokasi']) ?></td>
<td><?= htmlspecialchars($row['kategori']) ?></td>
<td><?= htmlspecialchars($row['nama_user']) ?></td>
<td>
<?php if(!empty($row['foto']) && file_exists($row['foto'])): ?>
<img src="<?= $row['foto'] ?>" style="width:80px; height:60px; object-fit:cover; border-radius:5px;">
<?php else: ?>
<em>Tidak ada</em>
<?php endif; ?>
</td>
<td>
<a href="?action=setuju&id=<?= urlencode($row['id']) ?>" class="btn btn-setuju" onclick="return confirm('Setujui pengajuan ini?')">Terima</a>
<a href="?action=tolak&id=<?= urlencode($row['id']) ?>" class="btn btn-tolak" onclick="return confirm('Tolak pengajuan ini?')">Tolak</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
<?php else: ?>
<p>Tidak ada pengajuan yang sedang menunggu persetujuan.</p>
<?php endif; ?>

</div>
</body>
</html>
