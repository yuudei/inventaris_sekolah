<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
$res = mysqli_query($koneksi, "SELECT barang.*, kategori.nama_kategori FROM barang LEFT JOIN kategori ON barang.id_kategori=kategori.id_kategori");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Data Barang - SMK HIDAYAH</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
    <h2>Data Barang</h2>
    <?php if ($_SESSION['level'] !== 'siswa' && $_SESSION['level'] !== 'user') { ?>
        <p><a href="tambah_barang.php">+ Tambah Barang</a></p>
    <?php } ?>
    <table>
        <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Aksi</th></tr>
        <?php $no=1; while($d=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($d['nama_barang']); ?></td>
            <td><?php echo htmlspecialchars($d['nama_kategori']); ?></td>
            <td><?php echo htmlspecialchars($d['jumlah']); ?></td>
            <td><?php echo htmlspecialchars($d['kondisi']); ?></td>
            <td>
                <?php if ($_SESSION['level'] !== 'siswa' && $_SESSION['level'] !== 'user') { ?>
                    <a href="edit_barang.php?id=<?php echo $d['id_barang']; ?>">Edit</a> |
                    <a href="hapus_barang.php?id=<?php echo $d['id_barang']; ?>" onclick="return confirm('Hapus barang?')">Hapus</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    <p><a href="dashboard.php">Kembali</a></p>
</div>
</body>
</html>
