<?php
require_once "koneksi.php";
require_once "auth.php";

$id_obat = $_POST['id'];

$query = "SELECT * FROM obat WHERE id_obat = ?";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "s", $id_obat);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$baris = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat</title>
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

    <h1 class="form_obat">Edit Data Obat</h1>
    <div class="kotak-form">
        <form method="POST" action="proses_update.php">
            <label for="id_obat">ID Obat :</label>
            <input type="text" name="id_obat" value="<?= htmlspecialchars($baris['id_obat']); ?>" required>

            <label for="nama_obat">Nama Obat :</label>
            <input type="text" id="nama_obat" name="nama_obat" value="<?= htmlspecialchars($baris['nama_obat']); ?>" required>

            <label for="harga">Harga :</label>
            <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($baris['harga']); ?>" required>

            <label for="stok">Stok :</label>
            <input type="number" id="stok" name="stok" value="<?= htmlspecialchars($baris['stok']); ?>" required>

            <br>
            <button type="submit">Simpan</button>
            <a href="data_obat.php" class="btn-kembali">Kembali</a>
        </form>
    </div>

    <footer class="footer">
        <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
    </footer>
</body>
</html>