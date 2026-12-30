<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];

$query = mysqli_query($conn, "SELECT * FROM matakul WHERE id_user = '$id_user' ORDER BY semester ASC, nama_matkul ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah</title>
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
            <a href="matakuliah.php" class="active">Mata Kuliah</a>
            <a href="dokumen.php">Dokumen Saya</a>

            <p class="menu-title">PENGATURAN</p>
            <a href="profile.php">Profil</a>
            <a href="../auth/logout.php">Logout</a>
        </div>

        <div class="main-content">
            <div class="welcome">
                <h2>Daftar Mata Kuliah</h2>
                <p>Atur dan lihat mata kuliah yang sudah ditambahkan.</p>
            </div>

            <div class="button-container-isi">
                <a href="tambah_matkul.php" class="btn-tambah"> + Tambah Mata Kuliah</a>
            </div>

            <div class="content-card">
                <?php
                if (mysqli_num_rows($query) > 0) {
                    $prev_semester = null;
                    $jumlah_matkul = 0;

                    while ($data = mysqli_fetch_assoc($query)) {
                        if ($prev_semester != $data['semester']) {
                            if ($prev_semester !== null) {
                                echo "</div>";
                                echo "</div>";
                            }

                            $semester = $data['semester'];

                            echo '<div class="semester-card">';
                            echo '<div class="semester-header">';
                            echo '<h2>Semester ' . htmlspecialchars((string)$semester) . '</h2>';
                            echo '</div>';

                            echo '<div class="matkul-list">';

                            $prev_semester = $data['semester'];
                        }
                ?>
                    <div class="matkul-item">
                        <div class="matkul-icon">
                            <span>📚</span>
                        </div>

                        <a href="isi_matkul.php?id=<?php echo $data['id_matkul']; ?>"class="matkul-info matkul-link">
                            <h4><?php echo htmlspecialchars($data['nama_matkul']); ?></h4>
                        </a>

                        <div class="matkul-actions">
                            <a href="edit_matkul.php?id=<?php echo $data['id_matkul']; ?>" class="btn-edit">Edit</a>
                            <a href="hapus_matkul.php?id=<?php echo $data['id_matkul']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">Hapus</a>
                        </div>
                    </div>
                <?php } 
                    echo "</div>";
                    echo "</div>";
                } else {
                    echo "<p>Belum ada Mata Kuliah Yang Ditambahkan.</p>";
                } ?>
            </div>
        </div>
    </div>
</body>
</html>