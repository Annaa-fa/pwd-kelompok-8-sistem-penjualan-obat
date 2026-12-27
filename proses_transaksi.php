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

if ($bayar < $total || $total == 0) {
    set_pesan('Uang bayar kurang.', 'gagal');
    redirect('transaksi.php');
}
$kembalian = $bayar - $total;
$tanggal = date ('d-m-Y');
$id_users = $_SESSION['id_users'];

$id_transaksi = date('dmY') . rand(1000, 9999);

$sql = "INSERT INTO transaksi
        (id_transaksi, id_users, tanggal, total, bayar, kembalian)
        VALUES (?, ?, ?, ?, ?, ?)";
    
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sisiii", $id_transaksi, $id_users, $tanggal, $total, $bayar, $kembalian);
$stmt->execute();

// simpan detail transaksi & kurngi stok obat
for ($i = 0; $i < count($id_obat); $i++) {
    $id = $id_obat[$i];
    $qty = (int) $jumlah[$i];

    if ($qty > 0) {
        
        // Ambil harga obat
        $sql = "SELECT harga FROM obat WHERE id_obat = ?";
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("s", $id);
            $stmt->execute();

            $hasil = $stmt->get_result();
            $obat = $hasil->fetch_assoc();

            $subtotal = $obat['harga'] * $qty;

            // Buat id detail
            $id_detail = 'D' . date('dmY') . rand(100, 999);

            // simpan detail transaksi
            $sql = "INSERT INTO detail_transaksi
                    (id_detail, id_transaksi, id_obat, jumlah, subtotal)
                    VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("sssii", $id_detail, $id_transaksi, $id, $qty, $subtotal);
            $stmt->execute();

            // kurangi stok obat
            $sql = "UPDATE obat SET stok = stok - ? WHERE id_obat = ?";

            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("is", $qty, $id);
            $stmt->execute();
    }
}

set_pesan('Transaksi berhasil disimpan.');
redirect('detail_transaksi.php?id=' . $id_transaksi);