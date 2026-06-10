<?php
session_start(); // Mulai session
require('koneksi.php');

if(isset($_POST["login"])){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = "SELECT * FROM tbl_user WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) == 1){
        $data = mysqli_fetch_assoc($result);
        if(password_verify($password, $data['password'])){
            // Simpan data ke session
            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Halaman Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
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
                <td></td>
                <td>
                    <button type="submit" name="login">Login</button>
                    <a href="register.php">Belum punya akun?</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>