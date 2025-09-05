<?php
include "config.php"; // sudah ada session_start()

// Proses login
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']); 
    $password = $_POST['password'];

    // kolom yg dipakai adalah "username" (bukan email)
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$email' LIMIT 1");

    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);

        // login tanpa hashing (sebaiknya pakai password_hash di masa depan)
        if ($password == $row['password']) {
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['email']   = $row['username']; 
            $_SESSION['role']    = $row['role'];

            // arahkan sesuai role
            if ($row['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - SIG Warisan Budaya Sasak</title>
  <style>
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #a8e6cf, #dcedc1);
      font-family: 'Segoe UI', sans-serif;
    }
    .login-container {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0px 10px 30px rgba(0,0,0,0.15);
      width: 350px;
      animation: fadeIn 1s ease-in-out;
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2e7d32;
    }
    .form-group { margin-bottom: 15px; }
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
    .btn:hover { background: #388e3c; }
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
  <div class="login-container">
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" name="login" class="btn">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</body>
</html>
