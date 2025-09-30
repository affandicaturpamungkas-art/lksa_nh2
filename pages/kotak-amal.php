<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Petugas Kotak Amal') {
    die("Akses ditolak.");
}

$id_lksa = $_SESSION['id_lksa'];

$sql = "SELECT * FROM KotakAmal";
if ($_SESSION['jabatan'] != 'Pimpinan') {
    $sql .= " WHERE ID_LKSA = '$id_lksa'";
}
$result = $conn->query($sql);
?>

<h1>Manajemen Kotak Amal</h1>
<p>Kelola data kotak amal.</p>
<a href="#" class="btn btn-success">Tambah Kotak Amal</a>

<table>
    <thead>
        <tr>
            <th>ID Kotak Amal</th>
            <th>Nama Toko</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['ID_KotakAmal']; ?></td>
                <td><?php echo $row['Nama_Toko']; ?></td>
                <td><?php echo $row['Alamat_Toko']; ?></td>
                <td>
                    <a href="#" class="btn">Edit</a>
                    <a href="#" class="btn btn-danger">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php
include '../includes/footer.php';
$conn->close();
?>