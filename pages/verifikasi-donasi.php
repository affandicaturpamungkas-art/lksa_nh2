<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check: Hanya Pimpinan dan Kepala LKSA yang bisa akses
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA') {
    die("Akses ditolak.");
}

$id_lksa = $_SESSION['id_lksa'];

$sql = "SELECT s.*, d.Nama_Donatur FROM Sumbangan s JOIN Donatur d ON s.ID_donatur = d.ID_donatur";
if ($_SESSION['jabatan'] == 'Kepala LKSA') {
    $sql .= " WHERE s.ID_LKSA = '$id_lksa'";
}
// Tambahkan kondisi untuk sumbangan yang belum diverifikasi
// $sql .= " AND s.Status = 'Pending'"; 
$result = $conn->query($sql);

?>

<h1>Verifikasi Donasi</h1>
<p>Daftar sumbangan yang menunggu verifikasi.</p>

<table>
    <thead>
        <tr>
            <th>ID Kwitansi</th>
            <th>Nama Donatur</th>
            <th>Total Sumbangan</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['ID_Kwitansi_ZIS']; ?></td>
                <td><?php echo $row['Nama_Donatur']; ?></td>
                <td>Rp <?php echo number_format($row['Zakat_Profesi'] + $row['Zakat_Maal'] + $row['Infaq'] + $row['Sedekah'] + $row['Fidyah']); ?></td>
                <td><?php echo $row['Tgl']; ?></td>
                <td>
                    <a href="#" class="btn btn-success">Verifikasi</a>
                    <a href="wa-blast-form.php?id_kwitansi=<?php echo $row['ID_Kwitansi_ZIS']; ?>" class="btn">WA Blast</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php
include '../includes/footer.php';
$conn->close();
?>