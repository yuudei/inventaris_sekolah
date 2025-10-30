<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Sekolah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h2>Inventaris Sekolah</h2>
        <div class="user-info">
            <p>Halo, <strong><?php echo $_SESSION['nama']; ?></strong> (<?php echo $_SESSION['level']; ?>)</p>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="barang.php">Data Barang</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="laporan.php">Laporan</a></li>
        </ul>
    </nav>

    <main>
        <h3>Selamat Datang di Sistem Inventaris Sekolah</h3>
        <p>Gunakan menu di atas untuk mengelola data inventaris sekolah.</p>
        <section class="info-cards">
            <div class="card">
                <h4>Total Barang</h4>
                <p>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
                    $data = mysqli_fetch_assoc($q);
                    echo $data['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h4>Total Kategori</h4>
                <p>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kategori");
                    $data = mysqli_fetch_assoc($q);
                    echo $data['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h4>Total Peminjaman</h4>
                <p>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman");
                    $data = mysqli_fetch_assoc($q);
                    echo $data['total'];
                    ?>
                </p>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> SMK HIDAYAH. All rights reserved.</p>
    </footer>
</body>
</html>