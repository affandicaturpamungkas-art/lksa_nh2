<?php
include 'includes/header.php';
include 'includes/sidebar.php';
include 'config/database.php';

$id_user = $_SESSION['id_user'];
$total_uang_diambil = $conn->query("SELECT SUM(JmlUang) AS total FROM Dana_KotakAmal WHERE ID_user = '$id_user'")->fetch_assoc()['total'];
$total_kotak_amal_dikelola = $conn->query("SELECT COUNT(*) AS total FROM KotakAmal WHERE ID_user = '$id_user'")->fetch_assoc()['total'];
?>
<h1>Selamat Datang, Petugas Kotak Amal</h1>
<p>Anda dapat mengelola data kotak amal dan pengambilan dananya.</p>
<h2>Ringkasan Kotak Amal</h2>
<div style="display: flex; justify-content: space-around; text-align: center;">
    <div><h3>Total Uang Diambil</h3><h1>Rp <?php echo number_format($total_uang_diambil); ?></h1></div>
    <div><h3>Kotak Amal Dikelola</h3><h1><?php echo $total_kotak_amal_dikelola; ?></h1></div>
</div>
<?php
include 'includes/footer.php';
$conn->close();
?>