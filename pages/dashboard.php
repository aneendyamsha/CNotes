<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];

// Jumlah mata kuliah
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM matakul WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "s", $id_user);
mysqli_stmt_execute($stmt);
$total_matkul = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

// Jumlah dokumen
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM dokumen WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "s", $id_user);
mysqli_stmt_execute($stmt);
$total_dokumen = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

// Jumlah semester yang sudah punya mata kuliah
$stmt = mysqli_prepare($conn, "SELECT COUNT(DISTINCT semester) AS total FROM matakul WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "s", $id_user);
mysqli_stmt_execute($stmt);
$total_semester = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

// 4 dokumen terbaru (LEFT JOIN karena id_matkul boleh NULL)
$stmt = mysqli_prepare($conn, "
    SELECT d.id_dok, d.judul, d.created_at, m.nama_matkul, m.semester
    FROM dokumen d
    LEFT JOIN matakul m ON d.id_matkul = m.id_matkul
    WHERE d.id_user = ?
    ORDER BY d.created_at DESC
    LIMIT 4
");
mysqli_stmt_bind_param($stmt, "s", $id_user);
mysqli_stmt_execute($stmt);
$dokumen_terbaru = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <div class="sidebar">
            <div class="logo">
                <img src="../assets/images/Logo_CNotes.png" alt="Logo CNotes">
            </div>

            <p class="menu-title">MENU UTAMA</p>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="matkul.php">Mata Kuliah</a>
            <a href="dokumen.php">Dokumen Saya</a>

            <p class="menu-title">PENGATURAN</p>
            <a href="profile.php">Profil</a>
            <a href="../auth/logout.php">Logout</a>
        </div>

        <div class="main-content">

            <div class="topbar">
                <div>
                    <h1>Selamat Datang, <?php echo htmlspecialchars($nama); ?>!</h1>
                    <p>Kelola, Upload, dan Temukan Dokumen Akademik yang Kamu Punya di CNotes!</p>
                </div>
            </div>

            <div class="welcome">
                <h2>Dashboard CNotes</h2>
                <p>Semua dokumen akademikmu bisa dikelola dalam satu tempat.</p>
            </div>

            <h2>Ringkasan</h2>

            <div class="stats-container">
                <div class="stat-card">
                    <p>Jumlah Mata Kuliah</p>
                    <h2><?php echo $total_matkul; ?></h2>
                </div>

                <div class="stat-card">
                    <p>Jumlah Dokumen</p>
                    <h2><?php echo $total_dokumen; ?></h2>
                </div>

                <div class="stat-card">
                    <p>Jumlah Semester</p>
                    <h2><?php echo $total_semester; ?></h2>
                </div>
            </div>

            <h2>Aksi Cepat</h2>

            <div class="quick-actions">
                <a href="tambah_matkul.php" class="btn-tambah">+ Tambah Mata Kuliah</a>
                <a href="upload_dok.php" class="btn-tambah">+ Upload Dokumen</a>
            </div>

            <h2>Dokumen Terbaru</h2>

            <?php if (mysqli_num_rows($dokumen_terbaru) > 0): ?>
                <div class="matkul-list recent-docs">
                    <?php while ($dok = mysqli_fetch_assoc($dokumen_terbaru)): ?>
                        <div class="matkul-item">
                            <div class="matkul-icon">📄</div>
                            <a href="detail_dok.php?id=<?php echo (int)$dok['id_dok']; ?>" class="matkul-link">
                                <div class="matkul-info">
                                    <h4><?php echo htmlspecialchars($dok['judul']); ?></h4>
                                    <p>
                                        <?php
                                        echo $dok['nama_matkul']
                                            ? htmlspecialchars($dok['nama_matkul']) . ' · Semester ' . (int)$dok['semester']
                                            : 'Tanpa mata kuliah';
                                        ?>
                                        · <?php echo date('d M Y', strtotime($dok['created_at'])); ?>
                                    </p>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-recent">
                    Belum ada dokumen. <a href="upload_dok.php">Upload dokumen pertamamu</a>.
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>