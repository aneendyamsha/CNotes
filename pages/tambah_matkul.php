<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $id_user = $_SESSION['id_user'];
    $nama_matkul = trim($_POST['nama_matkul']);
    $semester = $_POST['semester'];

    $query = mysqli_prepare($conn, "INSERT INTO matakul (id_user, nama_matkul, semester) VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($query, "isi", $id_user, $nama_matkul, $semester);

    if (mysqli_stmt_execute($query)) {
        header("Location: matkul.php");
        exit;
    } else {
        $pesan = "Mata Kuliah Gagal Ditambahkan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="app-container">
    <div class="sidebar">

        <div class="logo">
            <img src="../assets/images/Logo_CNotes.png" alt="Logo CNotes">
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php">Dashboard</a>
        <a href="matkul.php" class="active">Mata Kuliah</a>
        <a href="dokumen.php">Dokumen Saya</a>

        <p class="menu-title">PENGATURAN</p>

        <a href="profile.php">Profile</a>
        <a href="../auth/logout.php">Logout</a>

    </div>

    <div class="main-content">

        <div class="welcome">
            <h2>Tambah Mata Kuliah</h2>
        </div>

        <?php if ($pesan != "") { ?>
            <script>
                alert(<?php echo json_encode($pesan); ?>);
            </script>
        <?php } ?>

        <div class="form-matkul-card">

            <div class="form-matkul-header">
                <h3>Informasi Mata Kuliah</h3>
                <p>Lengkapi informasi mata kuliah di bawah ini.</p>
            </div>

            <form method="POST" class="form-matkul">

                <div class="form-group">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_matkul" required>
                </div>

                <div class="form-group">
                    <label>Semester</label>

                    <select name="semester" required>
                        <option value="" disabled selected>
                            Pilih Semester
                        </option>

                        <?php
                        for ($i = 1; $i <= 14; $i++) {
                        ?>
                            <option value="<?php echo $i; ?>">
                                Semester <?php echo $i; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="form-matkul-buttons">
                    <a href="matkul.php" class="btn-batal">Batal</a>

                    <button type="submit" name="simpan" class="btn-simpan">Simpan Mata Kuliah</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>