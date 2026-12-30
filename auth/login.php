<?php 

session_start();
require_once '../config/koneksi.php';

$pesan="";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");

    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);

    if(mysqli_num_rows($hasil) > 0) {
        $user = mysqli_fetch_assoc($hasil);

        if (password_verify($password, $user['password'])) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];

            header("Location: ../pages/dashboard.php");
            exit;
        } else {
            $pesan = "<script>alert('Password yang dimasukkan SALAH');</script>.";
        }
    } else {
        $pesan = "<script>alert('Email BELUM TERDAFTAR!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login CNotes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-logo">
                <a href="../index.php"><img src="../assets/images/Logo_CNotes.png" alt="Logo CNotes"></a>
            </div>

            <h2>Masuk</h2>

            <?php echo $pesan; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" name="login">Masuk</button>
            </form>

            <p class="login-register">
                Belum punya akun?
                <a href="register.php">Daftar sekarang</a>
            </p>
        </div>
    </div>
</body>
</html>