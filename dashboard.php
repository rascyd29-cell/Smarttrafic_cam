<?php
session_start();

// cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
include 'navbar.php';

// ambil id user dari session
$user_id = $_SESSION['user']['id'];

// total data monitoring
$total = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as total 
     FROM monitoring 
     WHERE user_id='$user_id'"
));

// data lancar
$lancar = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as total 
     FROM monitoring 
     WHERE status_kemacetan='Lancar' 
     AND user_id='$user_id'"
));

// data padat
$padat = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as total 
     FROM monitoring 
     WHERE status_kemacetan='Padat' 
     AND user_id='$user_id'"
));

// data macet
$macet = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as total 
     FROM monitoring 
     WHERE status_kemacetan='Macet' 
     AND user_id='$user_id'"
));

// data terbaru
$terbaru = mysqli_query(
    $conn,
    "SELECT * 
     FROM monitoring 
     WHERE user_id='$user_id'
     ORDER BY id DESC 
     LIMIT 5"
);
?>

<h2>Dashboard</h2>

<p>Total: <?= $total['total']; ?></p>
<p>Lancar: <?= $lancar['total']; ?></p>
<p>Padat: <?= $padat['total']; ?></p>
<p>Macet: <?= $macet['total']; ?></p>

<h3>Data Terbaru</h3>

<?php while($row = mysqli_fetch_assoc($terbaru)) { ?>

    <p>
        <?= $row['lokasi_cctv']; ?> -
        <?= $row['status_kemacetan']; ?>
    </p>

<?php } ?>

<?php include 'footer.php'; ?>