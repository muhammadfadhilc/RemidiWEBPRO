<?php
session_start();
require 'koneksi.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

$total = mysqli_query($conn, "SELECT COUNT(id) AS jml FROM monitoring WHERE user_id = '$user_id'")->fetch_assoc()['jml'];
$lancar = mysqli_query($conn, "SELECT COUNT(id) AS jml FROM monitoring WHERE user_id = '$user_id' AND status_kemacetan = 'Lancar'")->fetch_assoc()['jml'];
$padat = mysqli_query($conn, "SELECT COUNT(id) AS jml FROM monitoring WHERE user_id = '$user_id' AND status_kemacetan = 'Padat'")->fetch_assoc()['jml'];
$macet = mysqli_query($conn, "SELECT COUNT(id) AS jml FROM monitoring WHERE user_id = '$user_id' AND status_kemacetan = 'Macet'")->fetch_assoc()['jml'];

$terbaru = mysqli_query($conn, "SELECT * FROM monitoring WHERE user_id = '$user_id' ORDER BY waktu_monitoring DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Selamat Datang, <?= $nama; ?>!</h2>
    <hr>
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body"><h5>Total Data</h5><h3><?= $total; ?></h3></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body"><h5>Lancar</h5><h3><?= $lancar; ?></h3></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark mb-3">
                <div class="card-body"><h5>Padat</h5><h3><?= $padat; ?></h3></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white mb-3">
                <div class="card-body"><h5>Macet</h5><h3><?= $macet; ?></h3></div>
            </div>
        </div>
    </div>

    <h4 class="mt-4">Data Terbaru</h4>
    <table class="table table-bordered table-striped mt-2">
        <thead class="table-dark">
            <tr>
                <th>Lokasi</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($terbaru)): ?>
            <tr>
                <td><?= $row['lokasi_cctv']; ?></td>
                <td><?= $row['waktu_monitoring']; ?></td>
                <td><?= $row['status_kemacetan']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>