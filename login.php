<?php
session_start();
include 'koneksi.php';
if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $user = mysqli_real_escape_string($koneksi, $user);
    $pass = mysqli_real_escape_string($koneksi, $pass);
    $data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($data);
    if($cek > 0){
        $row = mysqli_fetch_assoc($data);
        $_SESSION['username'] = $row['username'];
        $_SESSION['level'] = $row['role']; // ubah dari 'role' ke 'level' agar konsisten
        $_SESSION['status'] = "login";
        header("location:dashboard.php");
    } else {
        echo "<script>alert('Login gagal!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - SMK HIDAYAH</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-box">
        <h2>Login Inventaris - SMK HIDAYAH</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="login">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>
