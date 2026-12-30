<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_matkul = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_matkul <= 0) {
    header("Location: matkul.php");
    exit;
}

$pesan = "";

// PROSES UPDATE MATA KULIAH
if (isset($_POST['simpan'])) {
    $nama_matkul = trim($_POST['nama_matkul']);
    $semester = (int) $_POST['semester'];

    if ($nama_matkul == "" || $semester < 1 || $semester > 14) {
        $pesan = "Nama mata kuliah atau semester tidak valid.";
    } else {
        $update = mysqli_prepare($conn, "UPDATE matakul SET nama_matkul = ?, semester = ? WHERE id_matkul = ? AND id_user = ?");

        mysqli_stmt_bind_param($update, "siii", $nama_matkul, $semester, $id_matkul, $id_user);

        if (mysqli_stmt_execute($update)) {
            header("Location: matkul.php");
            exit;
        } else {
            $pesan = "Gagal mengubah mata kuliah.";
        }
    }
}

// AMBIL DATA MATA KULIAH
$query = mysqli_prepare($conn, "
    SELECT nama_matkul, semester
    FROM matakul
    WHERE id_matkul = ? AND id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_matkul, $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: matkul.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah</title>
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
            <h2>Edit Mata Kuliah</h2>
        </div>

        <div class="form-matkul-card">

            <div class="form-matkul-header">
                <h3>Informasi Mata Kuliah</h3>
            </div>

            <?php if ($pesan != "") { ?>
                <p style="color: #B94B4B; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($pesan); ?>
                </p>
            <?php } ?>

            <form method="POST" class="form-matkul">

                <div class="form-group">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_matkul" value="<?php echo htmlspecialchars($data['nama_matkul']); ?>"required>
                </div>

                <div class="form-group">
                    <label>Semester</label>

                    <select name="semester" required>
                        <?php for ($i = 1; $i <= 14; $i++) { ?>
                            <option value="<?php echo $i; ?>"
                                <?php echo ($data['semester'] == $i) ? 'selected' : ''; ?>>
                                Semester <?php echo $i; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-matkul-buttons">
                    <a href="matkul.php" class="btn-batal">Batal</a>
                    <button type="submit" name="simpan" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
