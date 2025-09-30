<?php
session_start();
include '../config/database.php';

// Verifikasi sesi donatur
if (!isset($_SESSION['id_donatur'])) {
    header("Location: ../login/login_donatur.php");
    exit;
}

$id_donatur = $_SESSION['id_donatur'];

// Query untuk mendapatkan total donasi
$sql_total = "SELECT SUM(Zakat_Profesi + Zakat_Maal + Infaq + Sedekah + Fidyah) AS total_donasi FROM Sumbangan WHERE ID_donatur = ?";
$stmt_total = $conn->prepare($sql_total);
$stmt_total->bind_param("s", $id_donatur);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_donasi = $result_total->fetch_assoc()['total_donasi'] ?? 0;
$stmt_total->close();

// Query untuk mendapatkan riwayat donasi dan nama user yang menginput
$sql_history = "SELECT s.*, u.Nama_User 
                FROM Sumbangan s 
                LEFT JOIN User u ON s.ID_User = u.Id_user 
                WHERE s.ID_donatur = ?
                ORDER BY s.Tgl_Trans desc";
$stmt_history = $conn->prepare($sql_history);
$stmt_history->bind_param("s", $id_donatur);
$stmt_history->execute();
$result_history = $stmt_history->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Donatur</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="user-profile-header" style="text-align: right; padding: 20px;">
        <span>Halo, <?php echo htmlspecialchars($_SESSION['nama_donatur']); ?>!</span>
        <a href="../login/logout.php">Logout</a>
    </div>

    <h1>Ringkasan Donasi Anda</h1>
    <p>Selamat datang di dashboard donasi Anda. Di sini Anda bisa melihat riwayat sumbangan Anda.</p>
    
    <div style="text-align: center;">
        <h3>Total Donasi Anda</h3>
        <h1>Rp <?php echo number_format($total_donasi); ?></h1>
    </div>

    <h2>Riwayat Sumbangan</h2>
    <table>
        <thead>
            <tr>
                <th>No. Kwitansi</th>
                <th>Tanggal</th>
                <th>Zakat Profesi</th>
                <th>Zakat Maal</th>
                <th>Infaq</th>
                <th>Sedekah</th>
                <th>Fidyah</th>
                <th>Dibuat Oleh</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result_history->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['ID_Kwitansi_ZIS']; ?></td>
                    <td><?php echo $row['Tgl_Trans']; ?></td>
                    <td>Rp <?php echo number_format($row['Zakat_Profesi']); ?></td>
                    <td>Rp <?php echo number_format($row['Zakat_Maal']); ?></td>
                    <td>Rp <?php echo number_format($row['Infaq']); ?></td>
                    <td>Rp <?php echo number_format($row['Sedekah']); ?></td>
                    <td>Rp <?php echo number_format($row['Fidyah']); ?></td>
                    <td><?php echo htmlspecialchars($row['Nama_User'] ?? 'Admin'); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
<?php
$conn->close();
?>