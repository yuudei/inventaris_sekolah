<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - SMK HIDAYAH</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Selamat Datang di Inventaris SMK HIDAYAH</h1>
        <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (<?php echo htmlspecialchars($_SESSION['level']); ?>)</p>
        <nav>
            <a href="barang.php">Data Barang</a>
            <a href="kategori.php">Kategori</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="laporan.php">Laporan</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</body>
</html>
