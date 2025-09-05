<?php
include "config.php";

// Jumlah data per halaman
$limit = 5;

// Ambil halaman saat ini dari URL, default = 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung offset
$offset = ($page - 1) * $limit;

// Ambil total jumlah data
$total_query = "SELECT COUNT(*) AS total FROM warisan_budaya";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];

// Hitung jumlah halaman
$total_pages = ceil($total_data / $limit);

// Ambil data sesuai halaman
$query = "SELECT * FROM warisan_budaya ORDER BY id_warisan DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Warisan Budaya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f8f9fa;
      padding: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 12px 15px;
      text-align: left;
    }
    th {
      background: #3498db;
      color: white;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    img.thumb {
      width: 90px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
    }
    .back-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 16px;
      background: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: 0.3s;
    }
    .back-btn:hover {
      background: #2980b9;
    }
    .pagination {
      margin-top: 20px;
      text-align: center;
    }
    .pagination a {
      margin: 0 5px;
      padding: 8px 12px;
      background: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      transition: 0.3s;
    }
    .pagination a:hover {
      background: #2980b9;
    }
    .pagination .disabled {
      background: #ccc;
      pointer-events: none;
    }
  </style>
</head>
<body>

<h2>Data Warisan Budaya Sasak</h2>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Deskripsi</th>
      <th>Latitude</th>
      <th>Longitude</th>
      <th>Kategori</th>
      <th>Foto</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = $offset + 1;
    while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($row['nama']) ?></td>
      <td><?= htmlspecialchars($row['deskripsi']) ?></td>
      <td><?= $row['latitude'] ?></td>
      <td><?= $row['longitude'] ?></td>
      <td><?= $row['kategori'] ?></td>
      <td>
        <?php if (!empty($row['foto']) && file_exists($row['foto'])): ?>
          <img src="<?= $row['foto'] ?>" class="thumb" alt="Foto <?= htmlspecialchars($row['nama']) ?>">
        <?php else: ?>
          <em>Tidak ada foto</em>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<!-- Pagination -->
<div class="pagination">
  <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>">⬅ Previous</a>
  <?php else: ?>
    <span class="disabled">⬅ Previous</span>
  <?php endif; ?>

  <?php if ($page < $total_pages): ?>
    <a href="?page=<?= $page + 1 ?>">Next ➡</a>
  <?php else: ?>
    <span class="disabled">Next ➡</span>
  <?php endif; ?>
</div>

<a href="home.php" class="back-btn">⬅ Kembali ke Beranda</a>

</body>
</html>
