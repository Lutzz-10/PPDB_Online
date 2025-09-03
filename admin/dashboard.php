<?php
session_start();
include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("location: index.php");
    exit;
}

// Hitung statistik pendaftar
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa"))['total'];
$pendaftar_akademik = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jalur_pendaftaran = 'Prestasi Akademik'"))['total'];
$pendaftar_non_akademik = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jalur_pendaftaran = 'Prestasi Non-Akademik'"))['total'];
$pendaftar_afirmasi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jalur_pendaftaran = 'Afirmasi'"))['total'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <body class="admin-body">
    <nav class="navbar navbar-expand-lg navbar-light modern-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin PPDB</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin" aria-controls="navbarNavAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAdmin">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="data_pendaftar.php">Data Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ranking.php">Perangkingan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Selamat Datang, Admin <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
        <p>Ini adalah dashboard administrasi PPDB Online SMP Negeri 2 Mandiraja.</p>

        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Total Pendaftar</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $total_pendaftar; ?></h5>
                        <p class="card-text">Calon Siswa</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Prestasi Akademik</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $pendaftar_akademik; ?></h5>
                        <p class="card-text">Pendaftar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">Prestasi Non-Akademik</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $pendaftar_non_akademik; ?></h5>
                        <p class="card-text">Pendaftar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-header">Afirmasi</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $pendaftar_afirmasi; ?></h5>
                        <p class="card-text">Pendaftar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tambahkan konten dashboard lainnya di sini -->

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>