<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status']!="login"){ header('location:login.php'); exit; }
include 'koneksi.php';
// simple view + add peminjaman
if(isset($_POST['pinjam'])){
    $idb = intval($_POST['id_barang']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_peminjam']);
    $tgl = mysqli_real_escape_string($koneksi, $_POST['tanggal_pinjam']);
    mysqli_query($koneksi, "INSERT INTO peminjaman(id_barang,nama_peminjam,tanggal_pinjam,status) VALUES($idb,'$nama','$tgl','Dipinjam')");
    header('Location: peminjaman.php');
}
if(isset($_GET['kembali'])){
    $id = intval($_GET['kembali']);
    mysqli_query($koneksi, "UPDATE peminjaman SET status='Kembali' WHERE id_pinjam=$id");
    header('Location: peminjaman.php');
}
$barang = mysqli_query($koneksi, "SELECT * FROM barang");
$res = mysqli_query($koneksi, "SELECT p.*, b.nama_barang FROM peminjaman p LEFT JOIN barang b ON p.id_barang=b.id_barang ORDER BY p.tanggal_pinjam DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Peminjaman - SMK HIDAYAH</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
    <h2>Peminjaman</h2>
    <form method="post">
        <select name="id_barang" required>
            <option value="">Pilih barang</option>
            <?php while($b=mysqli_fetch_assoc($barang)){ echo '<option value="'.intval($b['id_barang']).'">'.htmlspecialchars($b['nama_barang']).'</option>'; } ?>
        </select><br>
        <input type="text" name="nama_peminjam" placeholder="Nama peminjam" required><br>
        <input type="date" name="tanggal_pinjam" required><br>
        <button type="submit" name="pinjam">Pinjam</button>
    </form>
    <h3>Riwayat Peminjaman</h3>
    <table>
        <tr><th>No</th><th>Barang</th><th>Peminjam</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
        <?php $no=1; while($p=mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($p['nama_barang']); ?></td>
            <td><?php echo htmlspecialchars($p['nama_peminjam']); ?></td>
            <td><?php echo htmlspecialchars($p['tanggal_pinjam']); ?></td>
            <td><?php echo htmlspecialchars($p['status']); ?></td>
            <td>
                <?php if ($_SESSION['level'] !== 'siswa') { ?>
                    <a href="edit_peminjaman.php?id=<?php echo $p['id_pinjam']; ?>" class="table-action edit">Edit</a>
                    <a href="hapus_peminjaman.php?id=<?php echo $p['id_pinjam']; ?>" class="table-action delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
                <?php } ?>
                <?php if($p['status']!='Kembali'){ ?><a href="?kembali=<?php echo $p['id_pinjam']; ?>" onclick="return confirm('Tandai kembali?')">Kembali</a><?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    <p><a href="dashboard.php">Kembali</a></p>
</div>
</body></html>
