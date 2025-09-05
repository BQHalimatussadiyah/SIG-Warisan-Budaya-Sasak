<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "config.php";

// Hitung jumlah warisan
$warisan_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM warisan_budaya");
$warisan_count = mysqli_fetch_assoc($warisan_query)['total'];

// Hitung jumlah user
$user_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'");
$user_count = mysqli_fetch_assoc($user_query)['total'];

// Hitung jumlah pengajuan
$pengajuan_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan_warisan WHERE status='pending'");
$pengajuan_count = mysqli_fetch_assoc($pengajuan_query)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan - SIG Warisan Budaya Sasak</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f4f9f4;
    }
    .navbar {
      background: #2e7d32;
      padding: 15px 30px;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    .navbar h1 {
      margin: 0;
      font-size: 20px;
    }
    .navbar a {
      color: #fff;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
      transition: 0.3s;
    }
    .navbar a:hover {
      color: #c8e6c9;
    }
    .container {
      padding: 30px;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
    .card h3 {
      margin: 0 0 10px;
      color: #2e7d32;
    }
    .card p {
      font-size: 24px;
      font-weight: bold;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <h1>Laporan Sistem</h1>
    <div>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="kelola_warisan.php">Kelola Warisan</a>
      <a href="kelola_users.php">Kelola User</a>
      <a href="persetujuan_warisan.php">Persetujuan</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>

  <div class="container">
    <h2>Ringkasan Data 📊</h2>
    <p>Berikut adalah laporan singkat dari sistem:</p>

    <div class="cards">
      <div class="card">
        <h3>Total Warisan</h3>
        <p><?php echo $warisan_count; ?></p>
      </div>
      <div class="card">
        <h3>Total User</h3>
        <p><?php echo $user_count; ?></p>
      </div>
      <div class="card">
        <h3>Pengajuan Pending</h3>
        <p><?php echo $pengajuan_count; ?></p>
      </div>
    </div>
  </div>
</body>
</html>
