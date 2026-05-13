<?php
session_start();
require 'koneksi.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Mengambil nama file untuk dihapus dari server
$query_data = mysqli_query($conn, "SELECT foto_bukti FROM monitoring WHERE id='$id' AND user_id='$user_id'");
$data = mysqli_fetch_assoc($query_data);

if($data) {
    // Hapus file fisik
    if(file_exists("uploads/".$data['foto_bukti'])) {
        unlink("uploads/".$data['foto_bukti']);
    }
    // Hapus dari database
    mysqli_query($conn, "DELETE FROM monitoring WHERE id='$id' AND user_id='$user_id'");
}

header("Location: monitoring.php");
exit;
?>  