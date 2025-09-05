<?php
session_start();

// hapus semua session
session_unset();
session_destroy();

// arahkan kembali ke halaman login
header("Location: home.php");
exit;
