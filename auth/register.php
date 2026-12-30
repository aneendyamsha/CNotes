<?php
require_once '../config/koneksi.php';

$pesan = "";

if (isset($_POST['daftar'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {
        $pesan = "<script>alert('Konfirmasi Password Tidak Sesuai!');</script>";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($cek) > 0) {
            $pesan = "<script>alert('Email sudah terdaftar!');</script>";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_query($conn, "INSERT INTO users (nama_lengkap, email, password) VALUES ('$nama', '$email', '$hash')");

            if ($query) {
                $pesan = "<script>alert('Pendaftaran Berhasil! Silahkan Login.');</script>";
            } else {
                $pesan = "<script>alert('Pendaftaran Gagal.');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="register-page">

        <div class="register-container">
            <div class="register-logo">
                <a href="../index.php">
                    <img src="../assets/images/Logo_CNotes.png" alt="Logo CNotes">
                </a>
            </div>

            <h2>Daftar Akun</h2>

            <p><?php echo $pesan; ?></p>

            <form method="POST" class="register-form">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" required>
                </div>

                <button type="submit" name="daftar">Daftar</button>
            </form>

            <p class="register-login"> Sudah punya akun? <a href="login.php">Login sekarang</a></p>
        </div>
    </div>
</body>
</html>