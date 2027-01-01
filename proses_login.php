<?php
session_start();
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login'])) {
    header("Location: login.php");
    exit;
}

$username = isset($_POST["username"]) ? trim($_POST["username"]) : ""; 
$password = isset($_POST["password"]) ? $_POST["password"] : "";    

if ($username === "" || $password === "") {
    $_SESSION['login_error'] = "Username dan password harus diisi.";
    header("Location: login.php");
    exit;
}

$query = "SELECT id_users, username, password, nama_lengkap FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query error: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);

    $_SESSION['user_id']      = $user['id_users'];
    $_SESSION['username']     = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: index.php");
    exit;
}

$_SESSION['login_error'] = "Username atau password salah.";
header("Location: login.php");
exit;
?>