<?php
session_start();
require 'koneksi.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM monitoring WHERE user_id = '$user_id' ORDER BY waktu_monitoring DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Monitoring CCTV</h2>
        <a href="tambah_monitoring.php" class="btn btn-success">+ Tambah Data</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Lokasi CCTV</th>
                    <th>Waktu</th>
                    <th>Jml Kendaraan</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th>Foto Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['lokasi_cctv']; ?></td>
                    <td><?= $row['waktu_monitoring']; ?></td>
                    <td><?= $row['jumlah_kendaraan']; ?></td>
                    <td>
                        <?php 
                        if($row['status_kemacetan']=='Lancar') echo "<span class='badge bg-success'>Lancar</span>";
                        elseif($row['status_kemacetan']=='Padat') echo "<span class='badge bg-warning text-dark'>Padat</span>";
                        else echo "<span class='badge bg-danger'>Macet</span>";
                        ?>
                    </td>
                    <td><?= $row['deskripsi']; ?></td>
                    <td>
                        <a href="uploads/<?= $row['foto_bukti']; ?>" target="_blank" class="btn btn-sm btn-info text-white">Lihat Foto</a>
                    </td>
                    <td>
                        <a href="edit_monitoring.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="hapus_monitoring.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>