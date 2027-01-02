<?php
require_once "koneksi.php";
require_once "auth.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id_obat, nama_obat, harga, stok FROM obat ORDER BY (id_obat) ASC"; 
$hasil = mysqli_query($koneksi, $sql);

$pesan_db = "";
$jumlah= 0;
if ($hasil) {
    $jumlah= mysqli_num_rows($hasil);
}else {
    $pesan_db = mysqli_error($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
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
    <h3 class="data">Data Obat Apotek Sehat</h3>
    <table id="tabel-data">
        <tr>
            <th>No</th><th>ID Obat</th><th>Nama Obat</th><th>Harga</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)){ ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["id_obat"]); ?></td>
                <td><?php echo htmlspecialchars($baris["nama_obat"]); ?></td>
                <td><?php echo htmlspecialchars($baris["harga"]); ?></td>
                <td><?php echo htmlspecialchars($baris["stok"]); ?></td>
                <td class="aksi">
                    <form action="edit_obat.php" method="POST";>
                        <input type="hidden" name="id" value="<?=$baris['id_obat']; ?>">
                        <button type="submit">Edit</button>
                    </form>
                    <form action="hapus_obat.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?=$baris['id_obat']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?>
    <br>
    <form action="form_obat.php" method="GET" style="display:inline;">
        <button type="submit" id="tambah-obat">Tambah Obat</button>
    </form>
    <br><br>
    </main>
    
    <footer class="footer">
        <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
    </footer>
</body>
</html>
<?php mysqli_close($koneksi); ?>