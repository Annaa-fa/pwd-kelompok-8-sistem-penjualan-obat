<?php
require_once "koneksi.php";
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['id'])) {
    header("Location: data_obat.php");
    exit;
}

$id_obat = $_POST['id'];

$query = "DELETE FROM obat WHERE id_obat = ?";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "s", $id_obat);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header("Location: data_obat.php");
    exit;
} else {
    die("Gagal menghapus data : " . mysqli_stmt_error($stmt));
}
?>