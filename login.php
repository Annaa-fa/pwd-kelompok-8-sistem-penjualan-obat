<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Apotek Sehat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-box">
        <h1>Login</h1>
        <p class="subjudul">Sistem Informasi Apotek Sehat</p>

        <?php if ($error) { ?>
            <p class="pesan error"><?= htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="pesan sukses">Anda telah berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="pesan info">Silakan login terlebih dahulu.</p>
        <?php } ?>

        <form action="proses_login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50"
                   autocomplete="username" autofocus required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100"
                   autocomplete="current-password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>