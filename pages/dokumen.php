<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];

// =========================================
// FITUR SEARCH
// =========================================

$cari = trim($_GET['cari'] ?? '');
$keyword = "%" . $cari . "%";

// =========================================
// AMBIL SEMUA KATEGORI
// =========================================

$query_kategori = mysqli_query($conn, "
    SELECT id_kategori, nama_kategori
    FROM kategori_dok
    ORDER BY id_kategori ASC
");

$kategori_list = [];
$dokumen_per_kategori = [];

while ($kategori = mysqli_fetch_assoc($query_kategori)) {

    $id_kategori = $kategori['id_kategori'];

    $kategori_list[] = $kategori;

    $dokumen_per_kategori[$id_kategori] = [];
}

// =========================================
// AMBIL DOKUMEN MILIK USER
// =========================================

$query = mysqli_prepare($conn, "
    SELECT
        d.*,
        m.nama_matkul,
        k.nama_kategori
    FROM dokumen d
    LEFT JOIN matakul m
        ON d.id_matkul = m.id_matkul
    JOIN kategori_dok k
        ON d.id_kategori = k.id_kategori
    WHERE d.id_user = ?
    AND (
        d.judul LIKE ?
        OR d.nama_file_asli LIKE ?
        OR m.nama_matkul LIKE ?
        OR k.nama_kategori LIKE ?
    )
    ORDER BY d.created_at DESC
");

mysqli_stmt_bind_param(
    $query,
    "issss",
    $id_user,
    $keyword,
    $keyword,
    $keyword,
    $keyword
);

mysqli_stmt_execute($query);

$result_dokumen = mysqli_stmt_get_result($query);

// =========================================
// KELOMPOKKAN DOKUMEN PER KATEGORI
// =========================================

while ($data = mysqli_fetch_assoc($result_dokumen)) {

    $id_kategori = $data['id_kategori'];

    if (isset($dokumen_per_kategori[$id_kategori])) {

        $dokumen_per_kategori[$id_kategori][] = $data;

    }
}

// =========================================
// HITUNG TOTAL DOKUMEN
// =========================================

$total_dokumen = 0;

foreach ($dokumen_per_kategori as $daftar) {
    $total_dokumen += count($daftar);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dokumen Saya</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="app-container">

    <!-- =====================================
         SIDEBAR
    ====================================== -->

    <div class="sidebar">

        <div class="logo">
            <img src="../assets/images/Logo_CNotes.png" alt="Logo CNotes">
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php">Dashboard</a>
        <a href="matkul.php">Mata Kuliah</a>
        <a href="dokumen.php" class="active">Dokumen Saya</a>

        <p class="menu-title">PENGATURAN</p>

        <a href="profile.php">Profil</a>
        <a href="../auth/logout.php">Logout</a>

    </div>


    <!-- =====================================
         MAIN CONTENT
    ====================================== -->

    <div class="main-content">

        <!-- HEADER -->

        <div class="welcome">

            <h2>Dokumen Saya</h2>

            <p>
                Halo, <?php echo htmlspecialchars($nama); ?>!
                Kelola semua dokumen perkuliahanmu di sini.
            </p>

        </div>


        <!-- =================================
             TOOLBAR
        ================================== -->

        <div class="dokumen-toolbar">

            <div>

                <h3>Daftar Dokumen</h3>

                <p>Dokumen yang sudah kamu simpan.</p>

            </div>


            <!-- SEARCH -->

            <form method="GET"
                  action="dokumen.php"
                  class="dokumen-search">

                <input
                    type="text"
                    name="cari"
                    placeholder="Cari dokumen..."
                    value="<?php echo htmlspecialchars($cari); ?>"
                >

                <button type="submit">Cari</button>

                <?php if ($cari != "") { ?>

                    <a href="dokumen.php">Reset</a>

                <?php } ?>

            </form>


            <!-- UPLOAD -->

            <a href="upload_dok.php" class="btn-tambah">
                + Upload Dokumen
            </a>

        </div>


        <!-- =================================
             DAFTAR DOKUMEN PER KATEGORI
        ================================== -->

        <div class="dokumen-card">

            <?php if ($total_dokumen > 0) { ?>


                <?php foreach ($kategori_list as $kategori) { ?>

                    <?php

                    $id_kategori = $kategori['id_kategori'];

                    $daftar = $dokumen_per_kategori[$id_kategori];

                    // Sembunyikan kategori kosong saat mencari
                    if ($cari != "" && count($daftar) == 0) {
                        continue;
                    }

                    ?>


                    <!-- CARD KATEGORI -->

                    <div class="kategori-dokumen-section">


                        <!-- JUDUL KATEGORI -->

                        <h3 class="kategori-dokumen-title">

                            <?php echo htmlspecialchars($kategori['nama_kategori']); ?>

                            <span>
                                <?php echo count($daftar); ?> dokumen
                            </span>

                        </h3>


                        <!-- TABEL DOKUMEN -->

                        <div class="dokumen-table-wrapper">

                            <table class="dokumen-table">

                                <thead>

                                    <tr>

                                        <th>No</th>
                                        <th>Dokumen</th>
                                        <th>Mata Kuliah</th>
                                        <th>Tanggal Upload</th>
                                        <th>Aksi</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php

                                    $no = 1;

                                    foreach ($daftar as $data) {

                                    ?>

                                        <tr>

                                            <!-- NOMOR -->

                                            <td>
                                                <?php echo $no++; ?>
                                            </td>


                                            <!-- NAMA DOKUMEN -->

                                            <td>

                                                <div class="dokumen-nama">

                                                    <span class="dokumen-icon">
                                                        📄
                                                    </span>

                                                    <div>

                                                        <strong>
                                                            <?php echo htmlspecialchars($data['judul']); ?>
                                                        </strong>

                                                        <small>
                                                            <?php echo htmlspecialchars($data['nama_file_asli']); ?>
                                                        </small>

                                                    </div>

                                                </div>

                                            </td>


                                            <!-- MATA KULIAH -->

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $data['nama_matkul'] ?? '-'
                                                );
                                                ?>
                                            </td>


                                            <!-- TANGGAL UPLOAD -->

                                            <td>

                                                <?php

                                                echo date(
                                                    'd-m-Y',
                                                    strtotime($data['created_at'])
                                                );

                                                ?>

                                            </td>


                                            <!-- AKSI -->

                                            <td>

                                                <div class="dokumen-actions">


                                                    <!-- DETAIL -->

                                                    <a
                                                        href="detail_dok.php?id=<?php echo (int)$data['id_dok']; ?>"
                                                        class="aksi-detail"
                                                    >
                                                        Detail
                                                    </a>


                                                    <!-- EDIT -->

                                                    <a
                                                        href="edit_dok.php?id=<?php echo (int)$data['id_dok']; ?>"
                                                        class="aksi-edit"
                                                    >
                                                        Edit
                                                    </a>


                                                    <!-- HAPUS -->

                                                    <form
                                                        action="hapus_dok.php"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus dokumen ini?');"
                                                    >

                                                        <input
                                                            type="hidden"
                                                            name="id_dok"
                                                            value="<?php echo (int)$data['id_dok']; ?>"
                                                        >

                                                        <button
                                                            type="submit"
                                                            class="aksi-hapus"
                                                        >
                                                            Hapus
                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                <?php } ?>


            <?php } else { ?>


                <!-- =================================
                     DOKUMEN KOSONG
                ================================== -->

                <div class="dokumen-empty">

                    <span>📂</span>


                    <?php if ($cari != "") { ?>

                        <h3>Dokumen Tidak Ditemukan</h3>

                        <p>

                            Tidak ada dokumen yang cocok dengan pencarian

                            "<?php echo htmlspecialchars($cari); ?>".

                        </p>

                        <a href="dokumen.php" class="btn-tambah">
                            Lihat Semua Dokumen
                        </a>


                    <?php } else { ?>


                        <h3>Belum Ada Dokumen</h3>

                        <p>
                            Yuk, mulai simpan dokumen perkuliahanmu di CNotes!
                        </p>

                        <a href="upload_dok.php" class="btn-tambah">
                            + Upload Dokumen
                        </a>


                    <?php } ?>

                </div>


            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>