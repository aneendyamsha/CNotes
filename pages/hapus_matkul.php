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

// CEK APAKAH MATA KULIAH MILIK USER
$cek = mysqli_prepare($conn, "
    SELECT id_matkul
    FROM matakul
    WHERE id_matkul = ? AND id_user = ?
");

mysqli_stmt_bind_param($cek, "ii", $id_matkul, $id_user);
mysqli_stmt_execute($cek);

$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) > 0) {

    // HAPUS MATA KULIAH
    $hapus = mysqli_prepare($conn, "
        DELETE FROM matakul
        WHERE id_matkul = ? AND id_user = ?
    ");

    mysqli_stmt_bind_param($hapus, "ii", $id_matkul, $id_user);
    mysqli_stmt_execute($hapus);
}

header("Location: matkul.php");
exit;
?>