<?php
session_start();
require 'koneksi.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$query_data = mysqli_query($conn, "SELECT * FROM monitoring WHERE id='$id' AND user_id='$user_id'");
$data = mysqli_fetch_assoc($query_data);

if(!$data) {
    header("Location: monitoring.php");
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi_cctv']);
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = (int) $_POST['jumlah_kendaraan'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Logika ulang status kemacetan
    if($jumlah >= 0 && $jumlah <= 20) $status = "Lancar";
    elseif($jumlah >= 21 && $jumlah <= 50) $status = "Padat";
    else $status = "Macet";

    $nama_file_baru = $data['foto_bukti']; // default pakai foto lama

    // Jika upload foto baru
    if($_FILES['foto_bukti']['error'] === 0) {
        $nama_file = $_FILES['foto_bukti']['name'];
        $tmp_file = $_FILES['foto_bukti']['tmp_name'];
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $x = explode('.', $nama_file);
        $ekstensi = strtolower(end($x));

        if(in_array($ekstensi, $ekstensi_valid)) {
            $nama_file_baru = time() . '_' . $nama_file;
            move_uploaded_file($tmp_file, 'uploads/' . $nama_file_baru);
            // Hapus file lama (Opsional)
            if(file_exists("uploads/".$data['foto_bukti'])) {
                unlink("uploads/".$data['foto_bukti']);
            }
        } else {
            $error = "Ekstensi file harus jpg, jpeg, atau png!";
        }
    }

    if(empty($error)) {
        $query = "UPDATE monitoring SET 
                    lokasi_cctv = '$lokasi', 
                    waktu_monitoring = '$waktu', 
                    jumlah_kendaraan = '$jumlah', 
                    status_kemacetan = '$status', 
                    deskripsi = '$deskripsi', 
                    foto_bukti = '$nama_file_baru' 
                  WHERE id='$id' AND user_id='$user_id'";
        
        if(mysqli_query($conn, $query)) {
            header("Location: monitoring.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-dark"><h4>Edit Data Monitoring</h4></div>
        <div class="card-body">
            <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Lokasi CCTV</label>
                    <input type="text" name="lokasi_cctv" class="form-control" value="<?= $data['lokasi_cctv']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Waktu Pemantauan</label>
                    <input type="datetime-local" name="waktu_monitoring" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($data['waktu_monitoring'])); ?>" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Kendaraan</label>
                    <input type="number" name="jumlah_kendaraan" class="form-control" value="<?= $data['jumlah_kendaraan']; ?>" required min="0">
                </div>
                <div class="mb-3">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= $data['deskripsi']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Foto Bukti (Kosongkan jika tidak ingin ganti)</label>
                    <br>
                    <img src="uploads/<?= $data['foto_bukti']; ?>" width="100" class="mb-2">
                    <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png">
                </div>
                <button type="submit" class="btn btn-warning">Update Data</button>
                <a href="monitoring.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>