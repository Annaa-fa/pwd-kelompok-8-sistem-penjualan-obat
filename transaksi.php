<?php
require_once 'koneksi.php';
$sql = 'SELECT * FROM obat WHERE stok > 0 ORDER BY nama_obat';
$data = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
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

<main>
    <h1>Transaksi Penjualan Apotek</h1>
    <form action='proses_transaksi.php' method='post'>
        <table>
            <tr>
                <th>ID Transaksi<th>
                <th>ID User<th>
                <th>Tanggal<th>
                <th>Total<th>
            </tr>
        </table>
        <button type="button" id="tambah-item">+ Tambah Item</button>
        <button type="submit">Simpan Transaksi</button> 
</main>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
</footer>

</body>
</html>