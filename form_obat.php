<?php
require_once "koneksi.php";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Obat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1 class="form_obat">Form Obat</h1>
    <a href="data_obat.php">Lihat Daftar Obat</a>
    <form method="POST" action="proses_obat.php">
        <label for="id_obat">ID Obat : </label>
        <input type="text" id="id_obat" name="id_obat">

        <label for="nama_obat">Nama Obat : </label>
        <input type="text" id="nama_obat" name="nama_obat">

        <label for="harga">Harga : </label>
        <input type="text" id="harga" name="harga">

        <label for="stok">Stok : </label>
        <input type="text" id="stok" name="stok">

        <br>
        <button type="submit">Simpan</button>
    </form>

</body>
</html>