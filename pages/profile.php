<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$pesan = "";

// Pesan setelah profil berhasil diperbarui
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $pesan = "Profil berhasil diperbarui!";
}

// Mengambil data pengguna
$query = mysqli_prepare($conn, "
    SELECT * FROM users
    WHERE id_user = ?
");

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

// Mengecek apakah data pengguna ditemukan
if (!$data) {
    echo "Data pengguna tidak ditemukan!";
    exit;
}

// Proses memperbarui profil
if (isset($_POST['simpan'])) {

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);

    if ($nama_lengkap == "" || $email == "") {
        $pesan = "Nama dan email tidak boleh kosong!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid!";

    } else {

        // Memeriksa apakah email sudah digunakan pengguna lain
        $cek = mysqli_prepare($conn, "
            SELECT id_user FROM users
            WHERE email = ? AND id_user != ?
        ");

        mysqli_stmt_bind_param($cek, "si", $email, $id_user);
        mysqli_stmt_execute($cek);

        $hasil_cek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil_cek) > 0) {

            $pesan = "Email sudah digunakan!";

        } else {

            // Memperbarui data profil
            $update = mysqli_prepare($conn, "
                UPDATE users
                SET nama_lengkap = ?, email = ?
                WHERE id_user = ?
            ");

            mysqli_stmt_bind_param(
                $update,
                "ssi",
                $nama_lengkap,
                $email,
                $id_user
            );

            if (mysqli_stmt_execute($update)) {

                $_SESSION['nama_lengkap'] = $nama_lengkap;
                $_SESSION['email'] = $email;

                header("Location: profile.php?status=success");
                exit;

            } else {
                $pesan = "Profil gagal diperbarui!";
            }
        }
    }
}

// Nilai yang ditampilkan pada form
$nama_form = $_POST['nama_lengkap'] ?? $data['nama_lengkap'];
$email_form = $_POST['email'] ?? $data['email'];

// Inisial nama untuk avatar
$inisial = strtoupper(substr($data['nama_lengkap'], 0, 1));

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - CNotes</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <img src="../assets/images/Logo_CNotes.png" alt="Logo CNotes">
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php">Dashboard</a>
        <a href="matkul.php">Mata Kuliah</a>
        <a href="dokumen.php">Dokumen Saya</a>

        <p class="menu-title">PENGATURAN</p>

        <a href="profile.php" class="active">Profil</a>
        <a href="../auth/logout.php">Logout</a>

    </div>


    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <!-- HEADER -->
        <div class="welcome">
            <h2>Profil Pengguna</h2>

            <p>
                Kelola informasi akun dan data pribadimu di sini.
            </p>
        </div>


        <!-- CARD PROFILE -->
        <div class="profile-card">

            <!-- HEADER PROFILE -->
            <div class="profile-header">

                <div class="profile-avatar">
                    <?php echo htmlspecialchars($inisial); ?>
                </div>

                <div class="profile-header-info">

                    <h3>
                        <?php echo htmlspecialchars($data['nama_lengkap']); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($data['email']); ?>
                    </p>

                    <span>Pengguna CNotes</span>

                </div>

            </div>


            <!-- FORM PROFILE -->
            <div class="profile-form-container">

                <div class="profile-form-title">
                    <h3>Informasi Akun</h3>

                    <p>
                        Perbarui nama dan email yang terhubung dengan akunmu.
                    </p>
                </div>

                <form method="POST" class="profile-form">

                    <!-- NAMA -->
                    <div class="profile-form-group">

                        <label for="nama_lengkap">Nama Lengkap</label>

                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="<?php echo htmlspecialchars($nama_form); ?>"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                    </div>


                    <!-- EMAIL -->
                    <div class="profile-form-group">

                        <label for="email">Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($email_form); ?>"
                            placeholder="Masukkan alamat email"
                            required
                        >

                    </div>


                    <!-- TOMBOL -->
                    <div class="profile-buttons">

                        <a href="dashboard.php" class="profile-cancel">
                            Kembali
                        </a>

                        <button type="submit" name="simpan" class="profile-save">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<?php if ($pesan != "") { ?>
    <script>
        alert(<?php echo json_encode($pesan); ?>);
    </script>
<?php } ?>

</body>
</html>