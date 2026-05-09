<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM monitoring WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $lokasi = $_POST['lokasi'];
    $waktu = $_POST['waktu'];
    $jumlah = $_POST['jumlah'];
    $deskripsi = $_POST['deskripsi'];

    // LOGIKA STATUS
    if ($jumlah <= 20) {
        $status = "Lancar";
    } elseif ($jumlah <= 50) {
        $status = "Padat";
    } else {
        $status = "Macet";
    }

    // CEK FILE BARU
    if ($_FILES['foto']['name'] != "") {

        $file = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "uploads/" . $file);

        mysqli_query($conn, "UPDATE monitoring SET 
        lokasi_cctv='$lokasi',
        waktu_monitoring='$waktu',
        jumlah_kendaraan='$jumlah',
        status_kemacetan='$status',
        deskripsi='$deskripsi',
        foto_bukti='$file'
        WHERE id=$id");

    } else {

        mysqli_query($conn, "UPDATE monitoring SET 
        lokasi_cctv='$lokasi',
        waktu_monitoring='$waktu',
        jumlah_kendaraan='$jumlah',
        status_kemacetan='$status',
        deskripsi='$deskripsi'
        WHERE id=$id");
    }

    header("Location: monitoring.php");
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="lokasi" value="<?= $row['lokasi_cctv']; ?>"><br>
<input type="datetime-local" name="waktu" value="<?= $row['waktu_monitoring']; ?>"><br>
<input type="number" name="jumlah" value="<?= $row['jumlah_kendaraan']; ?>"><br>
<textarea name="deskripsi"><?= $row['deskripsi']; ?></textarea><br>
<input type="file" name="foto"><br>
<button name="update">Update</button>
</form>