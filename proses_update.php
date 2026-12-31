<?php
require_once "koneksi.php";
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_obat.php");
    exit;
}

$id_obat = trim($_POST["id_obat"]);
$nama_obat = trim($_POST["nama_obat"]);
$harga = trim($_POST["harga"]);
$stok = trim($_POST["stok"]);

$query = "UPDATE obat SET
        nama_obat = ?,
        harga = ?,
        stok = ?
        WHERE id_obat = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "siis", $nama_obat, $harga, $stok, $id_obat);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header("Location: data_obat.php?status=sukses_update");
    exit;
} else {
    die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
}
?>