<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users 
    WHERE email='$email' 
    AND password='$password'");

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        // simpan data user ke session
        $_SESSION['user'] = $data;

        // tanda login
        $_SESSION['login'] = true;

        header("Location: dashboard.php");
        exit;

    } else {
        echo "Login gagal!";
    }
}
?>

<form method="POST">

    <h2>Login</h2>

    <input type="email"
           name="email"
           placeholder="Email"
           required>
    <br><br>

    <input type="password"
           name="password"
           placeholder="Password"
           required>
    <br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>