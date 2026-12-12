<?php
session_start();
if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit();
}
require 'koneksi.php';
$query = "SELECT * FROM users WHERE nama= '".$_SESSION['nama']."'";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tiketnya</title>
</head>
<body>
    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</h1>
    <a href="logout.php">Logout</a>
    <hr>

    <h2>Daftar Event Tersedia</h2>
    <?php while ($event = mysqli_fetch_assoc($result)) : ?>
        <div style="border: 1px solid #000; padding: 15px; margin-bottom: 15px; max-width: 400px;">
            <h3><?= htmlspecialchars($event['nama_event']); ?></h3>
            <p>Tanggal: <?= $event['tanggal']; ?></p>
            <p>Lokasi: <?= htmlspecialchars($event['lokasi']); ?></p>
            <p>Harga: Rp <?= number_format($event['harga'], 0, ',', '.'); ?></p>
            <p>Sisa Kuota: <strong><?= $event['kuota']; ?></strong> tiket</p>
            
        </div>
    <?php endwhile; ?>
</body>
</html>