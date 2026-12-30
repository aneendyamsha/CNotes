<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_matkul = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// AMBIL DATA MATA KULIAH
$query_matkul = mysqli_prepare($conn, "
    SELECT nama_matkul, semester
    FROM matakul
    WHERE id_matkul = ? AND id_user = ?
");

mysqli_stmt_bind_param($query_matkul, "ii", $id_matkul, $id_user);
mysqli_stmt_execute($query_matkul);

$result_matkul = mysqli_stmt_get_result($query_matkul);
$matkul = mysqli_fetch_assoc($result_matkul);

if (!$matkul) {
    header("Location: matkul.php");
    exit;
}


// AMBIL KATEGORI DAN DOKUMEN BERDASARKAN MATA KULIAH
$query_kategori = mysqli_prepare($conn, "
    SELECT 
        k.id_kategori,
        k.nama_kategori
    FROM kategori_dok k
    ORDER BY k.id_kategori ASC
");

mysqli_stmt_execute($query_kategori);
$result_kategori = mysqli_stmt_get_result($query_kategori);

$dokumen_per_kategori = [];

while ($kategori = mysqli_fetch_assoc($result_kategori)) {
    $id_kategori = $kategori['id_kategori'];

    $query_dokumen = mysqli_prepare($conn, "
        SELECT *
        FROM dokumen
        WHERE id_matkul = ?
        AND id_user = ?
        AND id_kategori = ?
        ORDER BY created_at DESC
    ");

    mysqli_stmt_bind_param(
        $query_dokumen,
        "iii",
        $id_matkul,
        $id_user,
        $id_kategori
    );

    mysqli_stmt_execute($query_dokumen);

    $result_dokumen = mysqli_stmt_get_result($query_dokumen);

    $dokumen_per_kategori[] = [
        'nama_kategori' => $kategori['nama_kategori'],
        'dokumen' => mysqli_fetch_all($result_dokumen, MYSQLI_ASSOC)
    ];
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Mata Kuliah</title>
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
            <h2><?php echo htmlspecialchars($matkul['nama_matkul']); ?></h2>
            <p>Semester <?php echo htmlspecialchars((string)$matkul['semester']); ?></p>
        </div>

        <div class="button-container">
            <a href="matkul.php" class="btn-kembali">Kembali ke Mata Kuliah</a>
        </div>

        <div class="content-card">
            <h3>Dokumen Mata Kuliah</h3>
            <?php foreach ($dokumen_per_kategori as $kategori) { ?>
                <div class="kategori-section">
                    <h3><?php echo htmlspecialchars($kategori['nama_kategori']); ?></h3>
                    <?php if (count($kategori['dokumen']) > 0) { ?>
                        <?php foreach ($kategori['dokumen'] as $dok) { ?>
                            <div class="matkul-item">
                                <div class="matkul-icon">📄</div>

                                <div class="matkul-info">
                                    <h4><?php echo htmlspecialchars($dok['judul']); ?></h4>
                                    <p><?php echo htmlspecialchars($dok['nama_file_asli']); ?></p>
                                </div>

                                <a href="../<?php echo htmlspecialchars($dok['lokasi_file']); ?>" target="_blank" rel="noopener noreferrer" class="btn-edit">Buka File</a>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p>Belum ada dokumen dalam kategori ini.</p>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>