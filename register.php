<?php
include "config.php"; // koneksi database

if (isset($_POST['register'])) {
    // Ambil data dari form
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = "user"; // otomatis role user

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (nama, username, password, role) 
                  VALUES ('$nama', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            header("Location: login.php?success=1");
            exit;
        } else {
            $error = "Pendaftaran gagal, coba lagi!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - SIG Warisan Budaya Sasak</title>
  <style>
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #a8e6cf, #dcedc1);
      font-family: 'Segoe UI', sans-serif;
    }

    .register-container {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0px 10px 30px rgba(0,0,0,0.15);
      width: 350px;
      animation: fadeIn 1s ease-in-out;
    }

    .register-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2e7d32;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #333;
      font-weight: bold;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #ccc;
      outline: none;
      transition: all 0.3s ease;
    }

    .form-group input:focus {
      border-color: #66bb6a;
      box-shadow: 0px 0px 6px #a5d6a7;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #66bb6a;
      border: none;
      border-radius: 10px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background: #388e3c;
    }

    .error {
      background: #ffcdd2;
      color: #c62828;
      padding: 8px;
      border-radius: 10px;
      margin-bottom: 15px;
      text-align: center;
      font-size: 14px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Register</h2>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" name="register" class="btn">Daftar</button>
    </form>
  </div>
</body>
</html>
