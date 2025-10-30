<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
$res = mysqli_query($koneksi, "SELECT barang.*, kategori.nama_kategori FROM barang LEFT JOIN kategori ON barang.id_kategori=kategori.id_kategori");
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Laporan - SMK HIDAYAH</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
    <h2>Laporan Inventaris</h2>
    <p>(Cetak manual: tekan Ctrl+P untuk mencetak halaman ini)</p>
    <table>
        <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th></tr>
        <?php $no=1; while($d=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama_barang']); ?></td>
            <td><?php echo htmlspecialchars($d['nama_kategori']); ?></td>
            <td><?php echo htmlspecialchars($d['jumlah']); ?></td>
            <td><?php echo htmlspecialchars($d['kondisi']); ?></td>
        </tr>
        <?php } ?>
    </table>
    <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
