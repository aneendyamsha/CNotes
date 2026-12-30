<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$pesan = "";

// Mengambil semester yang dipilih
$semester = $_GET['semester'] ?? '';

// Mengambil daftar semester dari mata kuliah milik user
$query_semester = mysqli_prepare($conn, "
    SELECT DISTINCT semester
    FROM matakul
    WHERE id_user = ?
    ORDER BY semester ASC
");

mysqli_stmt_bind_param($query_semester, "i", $id_user);
mysqli_stmt_execute($query_semester);
$hasil_semester = mysqli_stmt_get_result($query_semester);

// Mengambil mata kuliah sesuai semester
$daftar_matkul = null;

if ($semester !== '' && ctype_digit((string)$semester)) {
    $semester = (int)$semester;

    $query_matkul = mysqli_prepare($conn, "
        SELECT id_matkul, nama_matkul
        FROM matakul
        WHERE id_user = ? AND semester = ?
        ORDER BY nama_matkul ASC
    ");

    mysqli_stmt_bind_param($query_matkul, "ii", $id_user, $semester);
    mysqli_stmt_execute($query_matkul);
    $daftar_matkul = mysqli_stmt_get_result($query_matkul);
}

// Mengambil kategori dokumen
$query_kategori = mysqli_query($conn, "
    SELECT * FROM kategori_dok
    ORDER BY nama_kategori ASC
");

// PROSES UPLOAD DOKUMEN
if (isset($_POST['upload'])) {

    $judul = trim($_POST['judul']);
    $semester_post = (int)$_POST['semester'];
    $id_matkul = (int)$_POST['id_matkul'];
    $id_kategori = (int)$_POST['id_kategori'];
    $deskripsi = trim($_POST['deskripsi']);

    // Memastikan mata kuliah sesuai dengan semester dan user
    $cek_matkul = mysqli_prepare($conn, "
        SELECT id_matkul
        FROM matakul
        WHERE id_matkul = ?
        AND id_user = ?
        AND semester = ?
    ");

    mysqli_stmt_bind_param(
        $cek_matkul,
        "iii",
        $id_matkul,
        $id_user,
        $semester_post
    );

    mysqli_stmt_execute($cek_matkul);
    $hasil_cek = mysqli_stmt_get_result($cek_matkul);

    if (mysqli_num_rows($hasil_cek) == 0) {
        $pesan = "Mata kuliah tidak sesuai dengan semester!";
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $pesan = "File GAGAL Dipilih atau Diunggah!";
    } else {

        $file = $_FILES['file'];

        $nama_file_asli = basename($file['name']);
        $ukuran_file = $file['size'];
        $ekstensi = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

        $format_diizin = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt'];
        $maksimal_ukuran = 10 * 1024 * 1024;

        if (!in_array($ekstensi, $format_diizin)) {
            $pesan = "Format File TIDAK DIPERBOLEHKAN!";
        } elseif ($ukuran_file > $maksimal_ukuran) {
            $pesan = "Ukuran File MAKSIMAL 10 MB!";
        } else {

            $nama_file_simpan = uniqid('dokumen_', true) . '.' . $ekstensi;

            $folder_upload = __DIR__ . '/../uploads/';
            $lokasi_file = 'uploads/' . $nama_file_simpan;

            if (!is_dir($folder_upload)) {
                mkdir($folder_upload, 0777, true);
            }

            $path_file = $folder_upload . $nama_file_simpan;

            if (move_uploaded_file($file['tmp_name'], $path_file)) {

                $query = mysqli_prepare($conn, "
                    INSERT INTO dokumen
                    (id_user, id_matkul, id_kategori, judul,
                    nama_file_asli, nama_file_simpan, lokasi_file,
                    tipe_file, ukuran_file, deskripsi)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                mysqli_stmt_bind_param(
                    $query,
                    "iiisssssis",
                    $id_user,
                    $id_matkul,
                    $id_kategori,
                    $judul,
                    $nama_file_asli,
                    $nama_file_simpan,
                    $lokasi_file,
                    $ekstensi,
                    $ukuran_file,
                    $deskripsi
                );

                if (mysqli_stmt_execute($query)) {
                    header("Location: dokumen.php");
                    exit;
                } else {
                    unlink($path_file);
                    $pesan = "Dokumen Gagal Disimpan ke Database!";
                }

            } else {
                $pesan = "File Gagal Dipindahkan ke Folder Uploads!";
            }
        }
    }

    // Mengembalikan pilihan semester setelah terjadi kesalahan
    $semester = $semester_post;
    $query_matkul = mysqli_prepare($conn, "
        SELECT id_matkul, nama_matkul
        FROM matakul
        WHERE id_user = ? AND semester = ?
        ORDER BY nama_matkul ASC
    ");

    mysqli_stmt_bind_param($query_matkul, "ii", $id_user, $semester);
    mysqli_stmt_execute($query_matkul);
    $daftar_matkul = mysqli_stmt_get_result($query_matkul);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dokumen</title>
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
        <a href="matkul.php">Mata Kuliah</a>
        <a href="dokumen.php" class="active">Dokumen Saya</a>

        <p class="menu-title">PENGATURAN</p>

        <a href="profile.php">Profile</a>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="welcome">
            <h2>Upload Dokumen</h2>
        </div>

        <?php if ($pesan != "") { ?>
            <script>
                alert(<?php echo json_encode($pesan); ?>);
            </script>
        <?php } ?>

        <div class="form-matkul-card">
            <div class="form-matkul-header">
                <h3>Informasi Dokumen</h3>
            </div>

            <!-- FORM PILIH SEMESTER -->
            <form method="GET" class="form-matkul">

                <div class="form-group">
                    <label>Semester</label>

                    <select name="semester" required>
                        <option value="">Pilih Semester</option>

                        <?php while ($sem = mysqli_fetch_assoc($hasil_semester)) { ?>
                            <option
                                value="<?php echo $sem['semester']; ?>"
                                <?php echo ($semester == $sem['semester']) ? 'selected' : ''; ?>>
                                Semester <?php echo $sem['semester']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-matkul-buttons">
                    <button type="submit" class="btn-simpan">
                        Tampilkan Mata Kuliah
                    </button>
                </div>
            </form>

            <?php if ($semester !== '' && $daftar_matkul !== null) { ?>

                <!-- FORM UPLOAD DOKUMEN -->
                <form method="POST" enctype="multipart/form-data" class="form-matkul">

                    <input type="hidden" name="semester"
                           value="<?php echo $semester; ?>">

                    <div class="form-group">
                        <label>Judul Dokumen</label>
                        <input type="text" name="judul"
                               placeholder="Masukkan judul dokumen" required>
                    </div>

                    <div class="form-group">
                        <label>Mata Kuliah</label>

                        <select name="id_matkul" required>
                            <option value="">Pilih Mata Kuliah</option>

                            <?php while ($matkul = mysqli_fetch_assoc($daftar_matkul)) { ?>
                                <option value="<?php echo $matkul['id_matkul']; ?>">
                                    <?php echo htmlspecialchars($matkul['nama_matkul']); ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kategori Dokumen</label>

                        <select name="id_kategori" required>
                            <option value="">Pilih Kategori</option>

                            <?php while ($kategori = mysqli_fetch_assoc($query_kategori)) { ?>
                                <option value="<?php echo $kategori['id_kategori']; ?>">
                                    <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi"
                                  placeholder="Tambahkan deskripsi dokumen (opsional)"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Pilih File</label>

                        <input
                            type="file"
                            name="file"
                            accept=".pdf, .doc, .docx, .ppt, .pptx, .xls, .xlsx, .txt"
                            required>

                        <p>Format: .pdf, .doc, .docx, .ppt, .pptx, .xls, .xlsx, .txt.</p>
                        <p>Ukuran maksimal 10 MB.</p>
                    </div>

                    <div class="form-matkul-buttons">
                        <a href="dokumen.php" class="btn-batal">Batal</a>

                        <button type="submit" name="upload" class="btn-simpan">
                            Upload Dokumen
                        </button>
                    </div>
                </form>

                <?php if (mysqli_num_rows($daftar_matkul) == 0) { ?>
                    <p>Belum ada mata kuliah pada semester ini.</p>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>