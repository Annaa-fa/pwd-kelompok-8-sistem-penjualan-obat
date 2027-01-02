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
    <form action='proses_transaksi.php' method='post' class="form_transaksi">
        <table class="tabel-transaksi" id="daftar-obat">
            <thead>
            <tr>
                <th class="kolom-obat">Obat</th>
                <th class="kolom-jumlah">Jumlah</th>
                <th class="kolom-subtotal">Subtotal</th>
                <th class="kolom-aksi">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <tr class="item-transaksi">
                <td>
                    <select name="id_obat[]" required>
                        <option value="">Pilih Obat</option>
                        <?php
                        mysqli_data_seek($data, 0);
                        while ($obat = mysqli_fetch_assoc($data)) {
                        ?>
                            <option value="<?php echo $obat['id_obat']; ?>"
                                data-harga="<?php echo $obat['harga']; ?>"
                                data-stok="<?php echo $obat['stok']; ?>">
                                <?php echo $obat['nama_obat']; ?>
                                - Rp <?php echo number_format($obat['harga'], 0, ',', '.'); ?>
                                (stok: <?php echo $obat['stok']; ?>)
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
                <td> 
                    <input type="number" name="jumlah[]" class="jumlah" min="1" value="1" required>
                </td>
                <td class="subtotal">
                    Rp 0
                </td>
                <td>
                    <button type="button" class="hapus-item">X</button>
                </td>
            </tr>
        </tbody>
        </table>
        <button type="button" id="tambah-item">+ Tambah Item</button>
        <div class="pembayaran">
            <h3>Total: <span id="total-transaksi">Rp 0</span></h3>
            <br>
            <label>Uang Bayar</label>
                <input type="number" name="bayar" id="bayar" min="0" required>
            <p>Kembalian: <span id="kembalian">Rp 0</span></p>
            <button type="submit">Simpan Transaksi</button> 
        </div>
    </form>
</main>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
</footer>
<script src="js/script.js"></script>
</body>
</html>