
<?php
require_once 'koneksi.php';
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - Apotek Sehat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
 
<!-- Header -->
<header class="header">
    <h1 class="logo">Apotek Sehat</h1>
    <nav>
        <a href="index.php" class="aktif">Beranda</a>
        <a href="data_obat.php">Obat</a>
        <a href="riwayat.php">Riwayat Transaksi</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
 
<!-- Isi -->
<main>
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? '') ?></h2>
</main>
 
<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
</footer>
 
</body>
</html>