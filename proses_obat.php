<?php
require_once "koneksi.php";
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_obat.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Data Obat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <h1 class="logo">Apotek Sehat</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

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
            echo '<div class="hasil sukses">';
            echo "<h1>Data Obat Berhasil Disimpan</h1>";
            echo "<strong>ID Obat :</strong> " . htmlspecialchars($id_obat) . "<br>";
            echo "<strong>Nama Obat :</strong> " . htmlspecialchars($nama_obat) . "<br>";
            echo "<strong>Harga :</strong> Rp " . htmlspecialchars($harga) . "<br>";
            echo "<strong>Stok :</strong> " . htmlspecialchars($stok) . "<br>";
            echo '<a href="data_obat.php" class="btn-kembali">Lihat Data Obat</a>';
            echo '<a href="form_obat.php" class="btn-kembali">Tambah Lagi</a>';
            echo '</div>';
        } else {
            echo '<div class="hasil gagal">';
            echo "<h3>Gagal Menyimpan ke Database</h3>";
            echo htmlspecialchars(mysqli_error($koneksi)) . "<br>";
            echo '<a href="form_obat.php" class="btn-kembali">Kembali ke Form</a>';
            echo '</div>';
        }

        mysqli_stmt_close($stmt);
    } else {
        echo '<div class="hasil gagal">';
        echo "<h3>Data Gagal Disimpan:</h3>";
        if (!empty($err_id_obat)) echo "- $err_id_obat <br>";
        if (!empty($err_nama_obat)) echo "- $err_nama_obat <br>";
        if (!empty($err_harga)) echo "- $err_harga <br>";
        if (!empty($err_stok)) echo "- $err_stok <br>";
        echo '<a href="form_obat.php" class="btn-kembali">Kembali ke Form</a>';
        echo '</div>';
    }

    mysqli_close($koneksi);
    ?>

    <footer class="footer">
        <p>&copy; 2026 Apotek Sehat - Sistem Penjualan Obat</p>
    </footer>
</body>
</html>