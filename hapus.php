<?php
session_start();
include "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kelola_warisan.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data foto untuk dihapus
$res = mysqli_query($conn, "SELECT foto FROM warisan_budaya WHERE id_warisan = $id");
$row = mysqli_fetch_assoc($res);
if ($row) {
    if (!empty($row['foto']) && file_exists($row['foto'])) {
        unlink($row['foto']);
    }
}

// Hapus data
mysqli_query($conn, "DELETE FROM warisan_budaya WHERE id_warisan = $id");

header("Location: kelola_warisan.php");
exit;
?>
