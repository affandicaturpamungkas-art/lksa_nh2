<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Pegawai') {
    die("Akses ditolak.");
}

$id_lksa = $_SESSION['id_lksa'];

$sql = "SELECT * FROM Sumbangan";
if ($_SESSION['jabatan'] != 'Pimpinan') {
    $sql .= " WHERE ID_LKSA = '$id_lksa'";
}
$result = $conn->query($sql);
?>

<h1>Manajemen Sumbangan</h1>
<p>Lihat dan kelola semua transaksi sumbangan ZIS.</p>
<a href="#" class="btn btn-success">Input Sumbangan Baru</a>

<table>
    <thead>
        <tr>
            <th>ID Kwitansi</th>
            <th>Donatur</th>
            <th>Total ZIS</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['ID_Kwitansi_ZIS']; ?></td>
                <td><?php echo $row['ID_donatur']; ?></td>
                <td>Rp <?php echo number_format($row['Zakat_Profesi'] + $row['Zakat_Maal'] + $row['Infaq'] + $row['Sedekah'] + $row['Fidyah']); ?></td>
                <td><?php echo $row['Tgl']; ?></td>
                <td>
                    <a href="#" class="btn">Detail</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php
include '../includes/footer.php';
$conn->close();
?>