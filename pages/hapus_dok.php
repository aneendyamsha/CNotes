<?php
session_start();
require_once '../config/koneksi.php';

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Mengambil ID dokumen dari form
$id_dok = isset($_POST['id_dok']) ? (int)$_POST['id_dok'] : 0;

// Mengambil lokasi file dokumen milik pengguna
$query = mysqli_prepare($conn, "
    SELECT nama_file_simpan
    FROM dokumen
    WHERE id_dok = ? AND id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_dok, $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    echo "<script>
        alert('Dokumen tidak ditemukan!');
        window.location='dokumen.php';
    </script>";
    exit;
}

// Menghapus data dokumen dari database
$hapus = mysqli_prepare($conn, "
    DELETE FROM dokumen
    WHERE id_dok = ? AND id_user = ?
");

mysqli_stmt_bind_param($hapus, "ii", $id_dok, $id_user);

if (mysqli_stmt_execute($hapus)) {

    // Menghapus file fisik dari folder uploads
    $lokasi_file = __DIR__ . '../uploads/' . basename($data['nama_file_simpan']);

    if (file_exists($lokasi_file)) {
        unlink($lokasi_file);
    }

    echo "<script> alert('Dokumen berhasil dihapus!'); window.location='dokumen.php';
    </script>";

} else {
    echo "<script> alert('Dokumen gagal dihapus!'); window.location='dokumen.php';
    </script>";
}

exit;
?>