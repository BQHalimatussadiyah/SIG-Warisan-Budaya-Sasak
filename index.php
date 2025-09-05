<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>GIS Warisan Budaya Sasak</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      background-image: url('assets/bannerfix.png');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: white;
      text-align: center;
      overflow-x: hidden;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background-color: rgba(0, 0, 0, 0.6);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    .navbar h1 {
      font-size: 20px;
      display: flex;
      align-items: center;
      font-weight: 600;
      letter-spacing: 1px;
    }

    .navbar img {
      height: 35px;
      margin-right: 10px;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: 500;
      font-size: 16px;
      text-transform: uppercase;
      transition: color 0.3s ease;
    }

    .navbar a:hover {
      color: #00d1b2;
    }
    .hero {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
    }

    .hero h2 {
      font-size: 24px;
      font-weight: normal;
      color: #ffffff;
      margin-bottom: 10px;
    }

    .hero h1 {
      font-size: 36px;
      font-weight: bold;
      color: #ffffff;
      margin-bottom: 20px;
    }

    .btn {
      padding: 14px 28px;
      font-size: 16px;
      background-color: #00a8e8;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #0077b6;
    }
  </style>
</head>
<body>

  <!-- NAVIGATION -->
  <div class="navbar">
    <h1>
      <img src="assets/univ.png" alt="Logo">
      GIS WARISAN BUDAYA SASAK 
    </h1>
    <div>
      <a href="#">Home</a>
      <a href="about.php">About</a>
    </div>
  </div>

  <!-- HERO SECTION -->
  <div class="hero">
    <h2>Sistem Informasi Geografi</h2>
    <h1>Pemetaan Dan Pengelolaan Warisan Budaya Sasak 
Di Pulau Lombok</h1>
    <a href="home.php" class="btn">BUKA MAPS</a>
  </div>

</body>
</html>
