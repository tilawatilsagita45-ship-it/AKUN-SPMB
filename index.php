<?php
session_start();
// Cek apakah sudah login
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Utama</title>
</head>
<body>
    <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Anda berhasil login.</p>
    <a href="logout.php">Keluar / Logout</a>
</body>
</html>