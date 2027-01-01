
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
    <header class="header">
        <h1 class="logo">Apotek Sehat</h1>
        <nav>
            <a href="index.php" class="aktif">Beranda</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
 
    <main>
        <h2 id="sapaan">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? '') ?></h2>
        <div class="konten">
            <p>Selamat datang di Apotek Sehat, sistem penjualan obat yang memudahkan Anda dalam mengelola transaksi obat.</p>
            <p>Silahkan pilih menu untuk mengakses fitur-fitur yang tersedia.</p>
        </div>

        <div class="menu">
            <a href="data_obat.php" class="menu-item">Data Obat</a>
            <a href="transaksi.php" class="menu-item">Transaksi Penjualan</a>
            <a href="riwayat.php" class="menu-item">Riwayat Transaksi Penjualan</a>
        </div>
    </main>
 
    <footer class="footer">
        <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
    </footer>
 
</body>
</html>