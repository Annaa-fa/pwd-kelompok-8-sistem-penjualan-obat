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
</body>
</html>