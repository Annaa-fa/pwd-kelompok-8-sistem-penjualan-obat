<?php
require_once "koneksi.php";
cek_post();

$id_obat = $_POST['id_obat'];
$jumlah = $_POST['jumlah'];
$bayar = (int) $_POST['bayar'];

$total = 0;

for ($i = 0; $i < count($id_obat); $i++) {
    $id = $id_obat[$i];
    $qty = (int) $jumlah[$i];

    if ($qty > 0) {
        $sql = "SELECT * FROM obat WHERE id_obat = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $obat = $hasil->fetch_assoc();

        if (!$obat) {
            set_pesan('Obat tidak ditemukan.', 'gagal');
            redirect('transaksi.php');
        }

        if ($obat['stok'] < $qty) {
            set_pesan('Stok ' . $obat['nama_obat'] . ' tidak mencukupi. ', 'gagal');
            redirect('transaksi.php');
        }

        $subtotal = $obat['harga'] * $qty;
        $total = $total + $subtotal;
    }
}