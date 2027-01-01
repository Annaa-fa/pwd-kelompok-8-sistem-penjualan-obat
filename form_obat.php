<?php
require_once "koneksi.php";
require_once "auth.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Obat</title>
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

    <h1 class="form_obat">Form Obat</h1>
    <div class="kotak-form">
        <a href="data_obat.php">Lihat Daftar Obat</a>
    
        <form method="POST" action="proses_obat.php">
            <label for="id_obat">ID Obat :</label>
            <input type="text" id="id_obat" name="id_obat" required>

            <label for="nama_obat">Nama Obat :</label>
            <input type="text" id="nama_obat" name="nama_obat" required>

            <label for="harga">Harga :</label>
            <input type="number" id="harga" name="harga" required>

            <label for="stok">Stok :</label>
            <input type="number" id="stok" name="stok" required>

            <br>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <footer class="footer">
        <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
    </footer>
</body>
</html>