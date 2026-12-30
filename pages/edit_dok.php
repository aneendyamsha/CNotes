<?php
session_start();
require_once '../config/koneksi.php';

// Mengecek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];
$pesan = "";

// Mengambil ID dokumen dari URL
$id_dok = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Mengambil data dokumen yang akan diedit
$query = mysqli_prepare($conn, "
    SELECT * FROM dokumen
    WHERE id_dok = ? AND id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_dok, $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

// Mengecek apakah dokumen ditemukan
if (!$data) {
    echo "Dokumen tidak ditemukan!";
    exit;
}

// Proses ketika tombol simpan diklik
if (isset($_POST['simpan'])) {

    $judul = trim($_POST['judul']);
    $id_matkul = $_POST['id_matkul'] == "" ? null : (int)$_POST['id_matkul'];
    $id_kategori = (int)$_POST['id_kategori'];
    $deskripsi = trim($_POST['deskripsi']);

    // Mengecek apakah mata kuliah milik user
    if ($id_matkul !== null) {

        $cek_matkul = mysqli_prepare($conn, "
            SELECT id_matkul FROM matakul
            WHERE id_matkul = ? AND id_user = ?
        ");

        mysqli_stmt_bind_param($cek_matkul, "ii", $id_matkul, $id_user);
        mysqli_stmt_execute($cek_matkul);

        if (mysqli_stmt_get_result($cek_matkul)->num_rows == 0) {
            $pesan = "Mata kuliah tidak valid!";
        }
    }

    // Mengecek kategori
    if ($pesan == "") {

        $cek_kategori = mysqli_prepare($conn, "
            SELECT id_kategori FROM kategori_dok
            WHERE id_kategori = ?
        ");

        mysqli_stmt_bind_param($cek_kategori, "i", $id_kategori);
        mysqli_stmt_execute($cek_kategori);

        if (mysqli_stmt_get_result($cek_kategori)->num_rows == 0) {
            $pesan = "Kategori tidak valid!";
        }
    }

    // Menyimpan perubahan
    if ($pesan == "") {

        $update = mysqli_prepare($conn, "
            UPDATE dokumen
            SET judul = ?, id_matkul = ?, id_kategori = ?, deskripsi = ?
            WHERE id_dok = ? AND id_user = ?
        ");

        mysqli_stmt_bind_param(
            $update,
            "siisii",
            $judul,
            $id_matkul,
            $id_kategori,
            $deskripsi,
            $id_dok,
            $id_user
        );

        if (mysqli_stmt_execute($update)) {
            header("Location: detail_dok.php?id=" . $id_dok);
            exit;
        } else {
            $pesan = "Dokumen gagal diperbarui!";
        }
    }
}

// Mengambil daftar mata kuliah milik user
$query_matkul = mysqli_prepare($conn, "
    SELECT * FROM matakul
    WHERE id_user = ?
    ORDER BY nama_matkul ASC
");

mysqli_stmt_bind_param($query_matkul, "i", $id_user);
mysqli_stmt_execute($query_matkul);
$query_matkul = mysqli_stmt_get_result($query_matkul);

// Mengambil daftar kategori
$query_kategori = mysqli_query($conn, "
    SELECT * FROM kategori_dok
    ORDER BY nama_kategori ASC
");

// Menentukan nilai yang ditampilkan pada form
$judul_form = $_POST['judul'] ?? $data['judul'];
$matkul_form = $_POST['id_matkul'] ?? $data['id_matkul'];
$kategori_form = $_POST['id_kategori'] ?? $data['id_kategori'];
$deskripsi_form = $_POST['deskripsi'] ?? $data['deskripsi'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumen - CNotes</title>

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
            <h2>Edit Dokumen</h2>
            <p>Halo, <?php echo htmlspecialchars($nama); ?>! Perbarui informasi dokumenmu di sini.</p>
        </div>

        <!-- KEMBALI -->
        <div class="edit-dok-back">
            <a href="detail_dok.php?id=<?php echo $id_dok; ?>">Kembali ke Detail Dokumen</a>
        </div>

        <!-- FORM EDIT -->
        <div class="edit-dok-card">

            <div class="edit-dok-header">

                <div class="edit-dok-icon">✎</div>

                <div>
                    <h3>Edit Informasi Dokumen</h3>
                    <p>Ubah informasi dokumen sesuai kebutuhanmu.</p>
                </div>

            </div>

            <!-- PESAN ERROR -->
            <?php if ($pesan != "") { ?>

                <div class="edit-dok-alert">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <form method="POST" class="edit-dok-form">

                <!-- JUDUL -->
                <div class="edit-dok-group">
                    <label for="judul">Judul Dokumen</label>
                    <input type="text" id="judul" name="judul"
                        value="<?php echo htmlspecialchars($judul_form); ?>"
                        placeholder="Masukkan judul dokumen"
                        required>
                </div>

                <!-- MATA KULIAH -->
                <div class="edit-dok-group">
                    <label for="id_matkul">Mata Kuliah</label>
                    <select name="id_matkul" id="id_matkul">
                        <option value="">Tanpa Mata Kuliah</option>
                        <?php while ($matkul = mysqli_fetch_assoc($query_matkul)) { ?>
                            <option value="<?php echo $matkul['id_matkul']; ?>" <?php
                                if ($matkul_form == $matkul['id_matkul']) {
                                    echo "selected";
                                }
                                ?>>
                                <?php echo htmlspecialchars($matkul['nama_matkul']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- KATEGORI -->
                <div class="edit-dok-group">
                    <label for="id_kategori">Kategori Dokumen</label>
                    <select name="id_kategori" id="id_kategori" required>
                        <?php while ($kategori = mysqli_fetch_assoc($query_kategori)) { ?>
                            <option
                                value="<?php echo $kategori['id_kategori']; ?>"
                                <?php
                                if ($kategori_form == $kategori['id_kategori']) {
                                    echo "selected";
                                }
                                ?>>
                                <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- DESKRIPSI -->
                <div class="edit-dok-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="5" placeholder="Tambahkan deskripsi dokumen..."
                    ><?php echo htmlspecialchars($deskripsi_form); ?></textarea>
                </div>

                <!-- TOMBOL -->
                <div class="edit-dok-buttons">
                    <a href="dokumen.php?id=<?php echo $id_dok; ?>" class="edit-dok-cancel">Batal</a>
                    <button type="submit" name="simpan" class="edit-dok-save">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>