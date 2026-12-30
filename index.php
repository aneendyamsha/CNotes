<?php
session_start();

// Kalau sudah login, langsung arahkan ke dashboard.
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNotes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="landing-navbar">
        <a href="index.php" class="landing-logo">
            <img src="assets/images/Logo_CNotes.png" alt="Logo CNotes">
        </a>
        <div class="landing-nav-links">
            <a href="#struktur">Fitur</a>
        </div>
    </nav>

    <section class="landing-hero">
        <div class="hero-image">
            <img src="assets/images/landing_p.png" alt="Ilustrasi penyimpanan dokumen">
        </div>

        <div class="hero-content">
            <h1>Welcome to CNotes!</h1>
            <h2>Simpan dan Kelola Dokumen Akademik dengan mudah.</h2>
            <p>Dokumen dikelompokkan per semester dan mata kuliah, jadi tidak ada file yang tercecer.</p>

            <div class="landing-buttons">
                <a href="auth/login.php" class="btn">Login</a>
                <a href="auth/register.php" class="btn btn-secondary">Daftar</a>
            </div>
        </div>
    </section>

    <section class="landing-section soft" id="struktur">
        <div class="struktur-grid">
            <div class="struktur-preview" aria-label="Contoh tampilan">
                <div class="semester-card">
                    <div class="semester-header">
                        <h3>Semester 1</h3>
                    </div>

                    <div class="matkul-list">
                        <div class="matkul-item">
                            <div class="matkul-icon">📚</div>
                            <div class="matkul-info">
                                <h4>Algoritma & Pemrograman</h4>
                                <p>Mata Kuliah Semester 1</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="semester-card">
                    <div class="semester-header">
                        <h3>Semester 5</h3>
                    </div>
                    <div class="matkul-list">
                        <div class="matkul-item">
                            <div class="matkul-icon">📚</div>
                            <div class="matkul-info">
                                <h4>Pemrograman Web</h4>
                                <p>Mata Kuliah Semester 5</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="section-head">
                    <h2>Setiap dokumen punya tempatnya.</h2>
                    <p>Dokumen selalu terhubung ke mata kuliah dan semester, jadi kamu tidak perlu membuat dan menjaga folder sendiri.</p>
                </div>
                <ul class="points">
                    <li><b>Atur mata kuliah per semester</b><p>Tambah, ubah, atau hapus mata kuliah kapan saja.</p></li>
                    <li><b>Upload sesuai mata kuliah</b><p>Pilih semester lebih dulu, lalu mata kuliahnya.</p></li>
                </ul>
            </div>
        </div>
    </section>

    <footer class="landing-footer">
        <img src="assets/images/Logo_CNotes.png" alt="CNotes">
        <span>Project Show Off - Mutiara Anindya Shasikirana.</span>
    </footer>

</body>
</html>