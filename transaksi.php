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
                <th>Obat</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Jumlah</th>
            </tr>
            <tr>
                <td>
                    <select name="id_obat[]" required>
                        <option value="">Pilih Obat</option>
                        <?php
                        while ($obat = mysqli_fetch_assoc($data)) {
                        ?>
                            <option value="<?php echo $obat['id_obat']; ?>">
                                <?php echo $obat['harga']; ?>
                                <?php echo $obat['nama_obat']; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <input type="number" name="harga[]" readonly>
                </td>
                <td> 
                    <input type="number" name="jumlah[]" min="1" value="1" required>
                </td>
                <td>
                    Rp 0
                </td>
            </tr>
        </table>
        <label>Total</label>
        <input type="number" name="total" readonly>
        <br><br>
        <label>Uang Bayar</label>
        <input type="number" name="bayar" min="0" required>
        <br><br>
        <label>Kembalian</label>
        <input type="number" name="kembalian" readonly>
        <br><br>
        <button type="button" id="tambah-item">+ Tambah Item</button>
        <button type="submit">Simpan Transaksi</button> 
</main>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
</footer>

</body>
</html>