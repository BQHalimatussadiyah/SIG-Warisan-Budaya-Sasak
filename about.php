<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>About - GIS Warisan Budaya Sasak</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.8)), url('assets/bannerfix.png') center/cover fixed;
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* NAVBAR */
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

    /* ABOUT SECTION */
    .about-content {
      margin: auto;
      background-color: rgba(0, 0, 0, 0.7);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
      max-width: 700px;
      animation: slideIn 1s ease-out;
    }

    .about-content h2 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #ffffff;
      font-weight: 600;
      letter-spacing: 1px;
      text-align: center;
    }

    .about-content p {
      font-size: 15px;
      color: #d3d3d3;
      line-height: 1.7;
      margin-bottom: 15px;
      text-align: justify;
    }

    .btn {
      display: inline-block;
      padding: 12px 24px;
      font-size: 14px;
      background-color: #00a8e8;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      margin-top: 20px;
      transition: 0.3s ease;
    }

    .btn:hover {
      background-color: #0077b6;
      transform: translateY(-2px);
    }

    @keyframes slideIn {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .about-content {
        width: 95%;
        padding: 20px;
      }

      .navbar h1 {
        font-size: 18px;
      }

      .navbar a {
        font-size: 14px;
        margin-left: 15px;
      }

      .btn {
        width: 100%;
        padding: 10px 0;
        font-size: 13px;
        text-align: center;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <div class="navbar">
    <h1>
      <img src="assets/univ.png" alt="Logo">
      GIS WARISAN BUDAYA SASAK
    </h1>
    <div>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
    </div>
  </div>

  <!-- ABOUT SECTION -->
  <div class="about-content">
    <h2>Tentang GIS Warisan Budaya Sasak</h2>
    <p>
      GIS Warisan Budaya Sasak adalah sistem informasi geografis yang dirancang untuk memetakan dan mengelola warisan budaya Sasak di Pulau Lombok. Sistem ini bertujuan memperkenalkan, melestarikan, dan mengelola budaya Sasak secara digital agar mudah diakses masyarakat dan pengunjung.
    </p>
    <p>
      Dengan GIS, data geografis mengenai bangunan, situs sejarah, dan tradisi lokal dapat dipetakan secara akurat dan terorganisir. Hal ini mendukung pelestarian budaya sekaligus pengembangan pariwisata berkelanjutan.
    </p>
    <a href="index.php" class="btn">Kembali ke Home</a>
  </div>

</body>
</html>
