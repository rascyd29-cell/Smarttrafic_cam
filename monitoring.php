<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

$data = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monitoring Smart Traffic</title>

    <style>

        body{
            font-family: Arial;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2{
            color: #333;
        }

        .btn{
            background: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover{
            background: #0056b3;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        table th{
            background: #007bff;
            color: white;
            padding: 12px;
        }

        table td{
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        img{
            border-radius: 5px;
        }

        .aksi a{
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
        }

        .edit{
            background: orange;
        }

        .hapus{
            background: red;
        }

    </style>

</head>
<body>

<h2>Data Monitoring Smart Traffic</h2>

<a href="tambah_monitoring.php" class="btn">
    + Tambah Data
</a>

<table>

    <tr>
        <th>No</th>
        <th>Lokasi CCTV</th>
        <th>Waktu</th>
        <th>Jumlah Kendaraan</th>
        <th>Status</th>
        <th>Deskripsi</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while($row = mysqli_fetch_assoc($data)){
    ?>

    <tr>

        <td><?= $no++; ?></td>

        <td>
            <?= $row['lokasi_cctv']; ?>
        </td>

        <td>
            <?= $row['waktu_monitoring']; ?>
        </td>

        <td>
            <?= $row['jumlah_kendaraan']; ?>
        </td>

        <td>
            <?= $row['status_kemacetan']; ?>
        </td>

        <td>
            <?= $row['deskripsi']; ?>
        </td>

        <td>

            <img
            src="uploads/<?= $row['foto_bukti']; ?>"
            width="100">

        </td>

        <td class="aksi">

            <a href="edit_monitoring.php?id=<?= $row['id']; ?>"
            class="edit">
                Edit
            </a>

            <a href="hapus_monitoring.php?id=<?= $row['id']; ?>"
            class="hapus"
            onclick="return confirm('Yakin hapus data?')">
                Hapus
            </a>

        </td>

    </tr>

    <?php } ?>

</table>

</body>
</html>

<?php
include 'footer.php';
?>