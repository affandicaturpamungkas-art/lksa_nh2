<?php
session_start();
include '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_donatur = $_POST['nama_donatur'] ?? '';
    $no_wa = $_POST['no_wa'] ?? '';

    $sql = "SELECT * FROM Donatur WHERE Nama_Donatur = ? AND NO_WA = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nama_donatur, $no_wa);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $donatur = $result->fetch_assoc();
        $_SESSION['id_donatur'] = $donatur['ID_donatur'];
        $_SESSION['nama_donatur'] = $donatur['Nama_Donatur'];
        header("Location: ../pages/dashboard_donatur.php");
    } else {
        echo "Login gagal. Nama atau Nomor WhatsApp tidak ditemukan.";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: login_donatur.php");
}
?>