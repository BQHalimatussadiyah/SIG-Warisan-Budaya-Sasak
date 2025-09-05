<?php
include "config.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Hapus user
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM users WHERE id_user=$id");
    header("Location: kelola_users.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Users</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background:#f4f9f4; padding:20px; }
    h2 { color:#2e7d32; }
    table { width:100%; border-collapse: collapse; margin-top:20px; }
    th, td { padding:10px; border:1px solid #ccc; text-align:left; }
    th { background:#66bb6a; color:white; }
    tr:nth-child(even){ background:#f9f9f9; }
    .btn-del { background:#c62828; color:white; padding:6px 12px; border:none; border-radius:5px; text-decoration:none; }
  </style>
</head>
<body>
  <h2>Kelola Users</h2>
  <a href="admin_dashboard.php">⬅ Kembali</a>
  <table>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
      <td><?= $row['id_user'] ?></td>
      <td><?= $row['nama'] ?></td>
      <td><?= $row['username'] ?></td>
      <td><?= $row['role'] ?></td>
      <td>
        <?php if ($row['role'] != 'admin') { ?>
        <a href="kelola_users.php?hapus=<?= $row['id_user'] ?>" 
           onclick="return confirm('Hapus user ini?')" 
           class="btn-del">Hapus</a>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
