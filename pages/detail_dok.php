<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];

$id_dok = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_prepare($conn, "
    SELECT d.*, m.nama_matkul, k.nama_kategori
    FROM dokumen d
    LEFT JOIN matakul m ON d.id_matkul = m.id_matkul
    JOIN kategori_dok k ON d.id_kategori = k.id_kategori
    WHERE d.id_dok = ? AND d.id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_dok, $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    echo "Dokumen tidak ditemukan!";
    exit;
}

// FORMAT UKURAN FILE
if ($data['ukuran_file'] >= 1048576) {
    $ukuran = number_format($data['ukuran_file'] / 1048576, 2) . " MB";
} else {
    $ukuran = number_format($data['ukuran_file'] / 1024, 2) . " KB";
}

// FORMAT TANGGAL
$tanggal = date('d F Y, H:i', strtotime($data['created_at']));

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokumen</title>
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
        <a href="dokumen.php" class="active">Dokumen Saya</a>

        <p class="menu-title">PENGATURAN</p>

        <a href="profile.php">Profile</a>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <!-- HEADER -->
        <div class="welcome">
            <h2>Detail Dokumen</h2>

            <p>
                Halo, <?php echo htmlspecialchars($nama); ?>!
                Berikut informasi lengkap dokumenmu.
            </p>
        </div>

        <!-- KEMBALI -->
        <div class="detail-back">
            <a href="dokumen.php">Kembali ke Dokumen Saya</a>
        </div>

        <!-- CARD DETAIL -->
        <div class="detail-dokumen-card">

            <!-- HEADER CARD -->
            <div class="detail-dokumen-header">

                <div class="detail-file-icon">
                    📄
                </div>

                <div>
                    <span class="detail-subtitle">INFORMASI DOKUMEN</span>

                    <h3>
                        <?php echo htmlspecialchars($data['judul']); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($data['nama_file_asli']); ?>
                    </p>
                </div>
            </div>

            <!-- INFORMASI -->
            <div class="detail-dokumen-body">

                <div class="detail-item">
                    <span>Judul Dokumen</span>
                    <strong>
                        <?php echo htmlspecialchars($data['judul']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Mata Kuliah</span>
                    <strong>
                        <?php echo htmlspecialchars($data['nama_matkul'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Kategori</span>
                    <strong>
                        <span class="detail-kategori">
                            <?php echo htmlspecialchars($data['nama_kategori']); ?>
                        </span>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Nama File</span>
                    <strong>
                        <?php echo htmlspecialchars($data['nama_file_asli']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Tipe File</span>
                    <strong>
                        <?php echo strtoupper(htmlspecialchars($data['tipe_file'])); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Ukuran File</span>
                    <strong>
                        <?php echo $ukuran; ?>
                    </strong>
                </div>

                <div class="detail-item detail-deskripsi">
                    <span>Deskripsi</span>
                    <strong>
                        <?php
                        echo nl2br(htmlspecialchars($data['deskripsi'] ?: '-'));
                        ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Upload</span>
                    <strong>
                        <?php echo $tanggal; ?>
                    </strong>
                </div>
            </div>

            <!-- TOMBOL -->
            <div class="detail-dokumen-buttons">
                <a href="../<?php echo htmlspecialchars($data['lokasi_file']); ?>" download="<?php echo htmlspecialchars($data['nama_file_asli']); ?>"
                    class="detail-btn-download">
                    ↓ Download Dokumen</a>
                <a href="edit_dok.php?id=<?php echo $data['id_dok']; ?>" class="detail-btn-edit">✎ Edit Dokumen</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>