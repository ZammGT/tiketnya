<?php
session_start();
require 'koneksi.php';
if(isset($_POST['login'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE nama='$nama'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['nama'] = $row['nama'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Nama atau Password salah";
        }
    } else {
        echo "Nama tidak ditemukan";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <h1>Selamat Datang Di Halaman Login</h1>
    <p>Silahkan Login</p>
    <div class="container">
        <form action="" method="post">
        <label for="nama">Nama :</label>
        <input type="text" id="nama" name="nama" required>
        <br><br>
        <label for="password">Password :</label>
        <input type="password" id="password" name="password" minlength="8" required>
        <br><br>
        <input type="submit" name="login" value="Login">
    </form>
    </div>
    <p>Belum Punya Akun?<a href="register.php">Daftar</a></p>
    
</body>
</html>