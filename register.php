<?php
require 'koneksi.php';
if(isset($_POST['register'])){
    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $ceknama = mysqli_query($conn, "SELECT * FROM users WHERE nama='$nama'");
    if(mysqli_num_rows($ceknama) > 0){
        echo "Nama sudah digunakan";
        exit();
    }else{
    $query = "INSERT INTO users (nama,password) VALUES ('$nama', '$password')";
    if (mysqli_query($conn, $query)){
        echo "Registrasi berhasil";
    } else {
        echo "Gagal Registrasi: " . mysqli_error($conn);
    }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <h1>Selamat Datang Di Halaman Register</h1>
    <p>Silahkan Daftar</p>
    <div class="container">
    <form action="" method="post">
        <label for="nama">Nama :</label>
        <input type="text" id="nama" name="nama" required>
        <br><br>
        <label for="password">Password :</label>
        <input type="password" id="password" name="password" minlength="8" required>
        <br><br>
        <input type="submit" name="register" value="Daftar">
    </form>
    </div>
    <div>
    <p>Sudah Punya Akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>