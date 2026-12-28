<?php
require_once "koneksi.php";
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_obat.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proses Data Obat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            color: #1f3864;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        label.pilihan {
            display: inline;
            font-weight: normal;
            margin-right: 16px;
        }

        input[type="text"], select, textarea {
            width: 320px;
            padding: 6px;
        }

        button {
            margin-top: 16px;
            padding: 8px 20px;
        }
    </style>
</head>
<body>
    <?php

    $id_obat = $nama_obat = $harga = $stok = "";
    $err_id_obat = $err_nama_obat = $err_harga = $err_stok = "";
    $valid = false;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_obat = isset($_POST["id_obat"]) ? trim($_POST["id_obat"]) : "";
        $nama_obat = isset($_POST["nama_obat"]) ? trim($_POST["nama_obat"]) : "";
        $harga = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
        $stok = isset($_POST["stok"]) ? trim($_POST["stok"]) : "";

       if (empty($id_obat)) {
            $err_id_obat = "ID obat tidak boleh kosong";
        }

        if (empty($nama_obat)) {
            $err_nama_obat = "Nama obat tidak boleh kosong";
        }

        if (empty($harga)) {
            $err_harga = "Harga tidak boleh kosong";
        } else if (!is_numeric($harga)) {
            $err_harga = "Harga harus berupa angka";
        }

        if (empty($stok)) {
            $err_stok = "Stok tidak boleh kosong";
        } else if (!is_numeric($stok)) {
            $err_stok = "Stok harus berupa angka";
        }
        }

        if (empty($err_id_obat) && empty($err_nama_obat) && empty($err_harga) && empty($err_stok)) {
            $valid = true;
        }

        if ($valid) {
            $sql = "INSERT INTO obat (id_obat, nama_obat, harga, stok) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);

            mysqli_stmt_bind_param($stmt, "ssss", $id_obat, $nama_obat, $harga, $stok);

            if (mysqli_stmt_execute($stmt)) {
                echo "<h1>Data Obat Berhasil Disimpan</h1>";
                echo "ID Obat : " . htmlspecialchars($id_obat) . "<br>";
                echo "Nama Obat : " . htmlspecialchars($nama_obat) . "<br>";
                echo "Harga : " . htmlspecialchars($harga) . "<br>";
                echo "Stok : " . htmlspecialchars($stok) . "<br>";
            } else {
                echo "Gagal menyimpan ke database: " . mysqli_error($koneksi);
            }

            mysqli_stmt_close($stmt);

        } else {
            echo "<h3>Data Gagal Disimpan:</h3>";

            if (!empty($err_id_obat)) echo "- $err_id_obat <br>";
            if (!empty($err_nama_obat)) echo "- $err_nama_obat <br>";
            if (!empty($err_harga)) echo "- $err_harga <br>";
            if (!empty($err_stok)) echo "- $err_stok <br>";
        }

        echo '<br><a href="form_obat.php">Kembali ke form</a>';
?>
</body>
</html>