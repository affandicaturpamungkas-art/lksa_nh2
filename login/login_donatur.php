<?php
session_start();
// Jika donatur sudah login, arahkan ke dashboard
if (isset($_SESSION['id_donatur'])) {
    header("Location: ../pages/dashboard_donatur.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Donatur</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="left-content">
        <h1>LKSA YAYASAN NURHIDAYAH</h1>
    </div>
    <div class="right-content">
        <div class="login-container">
            <h2>Login Donatur</h2>
            <form method="post" action="proses_login_donatur.php">
                <div class="form-group">
                    <label for="nama_donatur">Nama Donatur:</label>
                    <input type="text" id="nama_donatur" name="nama_donatur" required>
                </div>
                <div class="form-group">
                    <label for="no_wa">Nomor WhatsApp:</label>
                    <input type="text" id="no_wa" name="no_wa" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
        </div>
    </div>
</body>
</html>