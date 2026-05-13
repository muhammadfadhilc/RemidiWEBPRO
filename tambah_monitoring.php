<?php
session_start();
require 'koneksi.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi_cctv']);
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = (int) $_POST['jumlah_kendaraan'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Logika status kemacetan
    if($jumlah >= 0 && $jumlah <= 20) {
        $status = "Lancar";
    } elseif($jumlah >= 21 && $jumlah <= 50) {
        $status = "Padat";
    } else {
        $status = "Macet";
    }

    // Upload file
    $nama_file = $_FILES['foto_bukti']['name'];
    $tmp_file = $_FILES['foto_bukti']['tmp_name'];
    $ukuran_file = $_FILES['foto_bukti']['size'];
    $error_file = $_FILES['foto_bukti']['error'];

    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $x = explode('.', $nama_file);
    $ekstensi = strtolower(end($x));

    if(in_array($ekstensi, $ekstensi_valid) === true) {
        $nama_file_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_file, 'uploads/' . $nama_file_baru);

        $query = "INSERT INTO monitoring (user_id, lokasi_cctv, waktu_monitoring, jumlah_kendaraan, status_kemacetan, deskripsi, foto_bukti) 
                  VALUES ('$user_id', '$lokasi', '$waktu', '$jumlah', '$status', '$deskripsi', '$nama_file_baru')";
        
        if(mysqli_query($conn, $query)) {
            header("Location: monitoring.php");
            exit;
        } else {
            $error = "Gagal menyimpan data!";
        }
    } else {
        $error = "Ekstensi file harus jpg, jpeg, atau png!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white"><h4>Tambah Data Monitoring</h4></div>
        <div class="card-body">
            <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Lokasi CCTV (Titik Pantau)</label>
                    <input type="text" name="lokasi_cctv" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Waktu Pemantauan</label>
                    <input type="datetime-local" name="waktu_monitoring" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Kendaraan (Angka)</label>
                    <input type="number" name="jumlah_kendaraan" class="form-control" required min="0">
                </div>
                <div class="mb-3">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Foto Bukti (JPG, JPEG, PNG)</label>
                    <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="monitoring.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>