<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($conn,
    "INSERT INTO users (nama, email, password)
    VALUES ('$nama', '$email', '$password')");

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Smart Traffic</title>

    <style>

        body{
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card{
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        input{
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button{
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover{
            background: #0056b3;
        }

        .login{
            text-align: center;
            margin-top: 15px;
        }

        .login a{
            text-decoration: none;
            color: #007bff;
        }

    </style>

</head>
<body>

<div class="card">

    <h2>Register</h2>

    <form method="POST">

        <input type="text"
               name="nama"
               placeholder="Masukkan Nama"
               required>

        <input type="email"
               name="email"
               placeholder="Masukkan Email"
               required>

        <input type="password"
               name="password"
               placeholder="Masukkan Password"
               required>

        <button type="submit" name="register">
            Daftar
        </button>

    </form>

    <div class="login">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>