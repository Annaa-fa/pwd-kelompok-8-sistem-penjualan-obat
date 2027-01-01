<?php
require_once 'koneksi.php';
require_once 'auth.php';

$sqlTransaksi = "SELECT t.id_transaksi, t.tanggal, t.total, u.nama_lengkap
                 FROM transaksi t
                 JOIN users u ON t.id_users = u.id_users
                 ORDER BY t.tanggal DESC, t.id_transaksi DESC";
$hasilTransaksi = mysqli_query($koneksi, $sqlTransaksi);

$detail = [];
$sqlDetail = "SELECT d.id_transaksi, o.nama_obat, o.harga, d.jumlah, d.subtotal
              FROM detail_transaksi d
              JOIN obat o ON d.id_obat = o.id_obat
              ORDER BY d.id_detail";
$hasilDetail = mysqli_query($koneksi, $sqlDetail);
while ($row = mysqli_fetch_assoc($hasilDetail)) {
    $detail[$row['id_transaksi']][] = $row;
}

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Transaksi - Apotek Sehat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Header -->
<header class="header">
    <h1 class="logo">Apotek Sehat</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="data_obat.php">Obat</a>
        <a href="riwayat.php" class="aktif">Riwayat Transaksi</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<!-- Isi -->
<main class="konten riwayat">
    <h2>Riwayat Transaksi</h2>

    <div class="kotak-cari">
        <input type="text" id="cariRiwayat" class="cari-riwayat" placeholder="Cari ID, tanggal, petugas, atau nama obat...">
        <button type="button" id="tombolCari">Cari</button>
    </div>
    <p id="kosongRiwayat" hidden>Transaksi tidak ditemukan.</p><br><br>

    <?php if (mysqli_num_rows($hasilTransaksi) === 0): ?>
        <p>Belum ada transaksi.</p>
    <?php else: ?>
        <?php while ($t = mysqli_fetch_assoc($hasilTransaksi)): ?>
            <section class="kartu-transaksi">
                <h3>
                    <?= htmlspecialchars($t['id_transaksi']) ?>
                    <a href="detail_transaksi.php?id=<?= urlencode($t['id_transaksi']) ?>">[Lihat Detail]</a>
                </h3>
                <p>
                    Tanggal: <?= date('d-m-Y', strtotime($t['tanggal'])) ?><br>
                    Petugas: <?= htmlspecialchars($t['nama_lengkap']) ?>
                </p>

                <table class="tabel-riwayat">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Obat</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($detail[$t['id_transaksi']] ?? [] as $d):
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($d['nama_obat']) ?></td>
                                <td><?= rupiah($d['harga']) ?></td>
                                <td><?= (int)$d['jumlah'] ?></td>
                                <td><?= rupiah($d['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4">Total</th>
                            <th><?= rupiah($t['total']) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </section>
            <br>
        <?php endwhile; ?>
    <?php endif; ?>
</main>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>