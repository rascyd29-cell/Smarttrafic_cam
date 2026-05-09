<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

if(isset($_POST['simpan'])){

    $lokasi = $_POST['lokasi_cctv'];
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = $_POST['jumlah_kendaraan'];
    $status = $_POST['status_kemacetan'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['foto_bukti']['name'];
    $tmp = $_FILES['foto_bukti']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$foto);

    // sementara pakai user id = 1
    $user_id = 1;

    $query = "INSERT INTO monitoring
    (
        lokasi_cctv,
        waktu_monitoring,
        jumlah_kendaraan,
        status_kemacetan,
        deskripsi,
        foto_bukti,
        user_id
    )

    VALUES
    (
        '$lokasi',
        '$waktu',
        '$jumlah',
        '$status',
        '$deskripsi',
        '$foto',
        '$user_id'
    )";

    $insert = mysqli_query($conn, $query);

    if($insert){
        echo "
        <script>
            alert('Data berhasil disimpan');
            window.location='monitoring.php';
        </script>
        ";
    }else{
        echo "ERROR : " . mysqli_error($conn);
    }

}
?>

<h2>Tambah Data</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text"
    name="lokasi_cctv"
    placeholder="Lokasi CCTV"
    required>

    <br><br>

    <input type="datetime-local"
    name="waktu_monitoring"
    required>

    <br><br>

    <input type="number"
    name="jumlah_kendaraan"
    placeholder="Jumlah Kendaraan"
    required>

    <br><br>

    <select name="status_kemacetan">

        <option>Lancar</option>
        <option>Padat</option>
        <option>Macet</option>

    </select>

    <br><br>

    <input type="text"
    name="deskripsi"
    placeholder="Deskripsi">

    <br><br>

    <input type="file"
    name="foto_bukti">

    <br><br>

    <button type="submit" name="simpan">
        Simpan
    </button>

</form>

<?php
include 'footer.php';
?>