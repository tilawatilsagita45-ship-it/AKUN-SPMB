<?php
require('koneksi.php');

if(isset($_POST["register"])){
    $username = strtolower(stripslashes($_POST["username"]));
    $password = mysqli_real_escape_string($koneksi, $_POST["password"]);
    $confirm = mysqli_real_escape_string($koneksi, $_POST["confirm-password"]);

    $cek = mysqli_query($koneksi, "SELECT username FROM tbl_user WHERE username = '$username'");
    if(mysqli_fetch_assoc($cek)){
        echo "<script>alert('Username sudah terdaftar!');</script>";
    } elseif($password !== $confirm){
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO tbl_user (username, password) VALUES ('$username', '$password')";
        mysqli_query($koneksi, $query);
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
</head>
<body>
    <h2>Halaman Registrasi</h2>
    <form method="post" action="">
        <table>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td>Konfirmasi Password</td>
                <td><input type="password" name="confirm-password" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="register">Daftar</button>
                    <a href="login.php">Sudah punya akun?</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>