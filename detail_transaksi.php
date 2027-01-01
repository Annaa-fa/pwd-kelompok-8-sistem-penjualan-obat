<?php
require_once 'koneksi.php';
require_once 'auth.php';

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function tanggalIndo($tgl) {
    $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tgl);
    return $hari[date('w', $t)] . ', ' . date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

$id = $_GET['id'] ?? '';
$sukses = (($_GET['status'] ?? '') === 'sukses');
$transaksi = null;
$items = [];

if ($id !== '') {
    $stmt = mysqli_prepare($koneksi,
        "SELECT t.id_transaksi, t.tanggal, t.total, u.nama_lengkap
         FROM transaksi t
         JOIN users u ON t.id_users = u.id_users
         WHERE t.id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($transaksi) {
        $stmt = mysqli_prepare($koneksi,
            "SELECT d.id_detail, o.id_obat, o.nama_obat, o.harga, d.jumlah, d.subtotal
             FROM detail_transaksi d
             JOIN obat o ON d.id_obat = o.id_obat
             WHERE d.id_transaksi = ?
             ORDER BY d.id_detail");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($hasil)) {
            $items[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Transaksi - Apotek Sehat</title>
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

<main class="konten riwayat">
    <h2>Detail Transaksi</h2>

    <?php if ($sukses && $transaksi): ?>
        <p class="banner-sukses">
            Transaksi berhasil disimpan.
        </p>
    <?php endif; ?>

    <?php if (!$transaksi): ?>
        <p>Transaksi tidak ditemukan.</p>
    <?php else: ?>
        <section class="kartu-transaksi">
        <table class="info-transaksi">
            <tr>
                <td>ID Transaksi</td>
                <td>: <?= htmlspecialchars($transaksi['id_transaksi']) ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: <?= tanggalIndo($transaksi['tanggal']) ?></td>
            </tr>
            <tr>
                <td>Petugas</td>
                <td>: <?= htmlspecialchars($transaksi['nama_lengkap']) ?></td>
            </tr>
            <tr>
                <td>Jenis Obat</td>
                <td>: <?= count($items) ?> jenis</td>
            </tr>
            <tr>
                <td>Total Item</td>
                <td>: <?= array_sum(array_column($items, 'jumlah')) ?> item</td>
            </tr>
        </table>
        <br>

        <table class="tabel-riwayat">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Detail</th>
                    <th>ID Obat</th>
                    <th>Nama Obat</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="7" align="center">Tidak ada rincian obat.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $i => $d): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($d['id_detail']) ?></td>
                            <td><?= htmlspecialchars($d['id_obat']) ?></td>
                            <td><?= htmlspecialchars($d['nama_obat']) ?></td>
                            <td><?= rupiah($d['harga']) ?></td>
                            <td><?= (int)$d['jumlah'] ?></td>
                            <td><?= rupiah($d['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" align="right">Total</th>
                    <th><?= rupiah($transaksi['total']) ?></th>
                </tr>
            </tfoot>
        </table>
        </section>
    <?php endif; ?>
    
    <div class="aksi-detail">
        <a href="riwayat.php" class="tautan-kembali">&laquo; Kembali ke Riwayat Transaksi</a>
        <?php if ($transaksi): ?>
            <button type="button" class="btn-cetak" onclick="window.print()">Cetak Struk</button>
            <?php endif; ?>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>