<?php
session_start();
include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("location: index.php");
    exit;
}

$siswa_id = $_GET['id'] ?? 0;

if ($siswa_id == 0) {
    header("location: data_pendaftar.php");
    exit;
}

$query = "SELECT * FROM siswa WHERE id = '$siswa_id'";
$result = mysqli_query($koneksi, $query);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    echo "Data siswa tidak ditemukan.";
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar</title>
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
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Detail Pendaftar: <?php echo htmlspecialchars($siswa['nama_lengkap']); ?></h2>

        <div class="card mb-4">
            <div class="card-header">
                Informasi Pribadi
            </div>
            <div class="card-body">
                <p><strong>No. Pendaftaran:</strong> <?php echo htmlspecialchars($siswa['no_pendaftaran']); ?></p>
                <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($siswa['nama_lengkap']); ?></p>
                <p><strong>Tempat, Tanggal Lahir:</strong> <?php echo htmlspecialchars($siswa['tempat_lahir']) . ', ' . htmlspecialchars($siswa['tanggal_lahir']); ?></p>
                <p><strong>NISN:</strong> <?php echo htmlspecialchars($siswa['nisn']); ?></p>
                <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($siswa['asal_sekolah']); ?></p>
                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($siswa['alamat']); ?></p>
                <p><strong>Kontak Orang Tua:</strong> <?php echo htmlspecialchars($siswa['kontak_ortu']); ?></p>
                <p><strong>Jalur Pendaftaran:</strong> <?php echo htmlspecialchars($siswa['jalur_pendaftaran']); ?></p>
                <?php if ($siswa['jalur_pendaftaran'] == 'Prestasi Akademik' && $siswa['nilai_rapor']): ?>
                    <p><strong>Nilai Rapor:</strong> <?php echo htmlspecialchars($siswa['nilai_rapor']); ?></p>
                <?php endif; ?>
                <?php if ($siswa['jalur_pendaftaran'] == 'Prestasi Non-Akademik' && $siswa['prestasi_lomba']): ?>
                    <p><strong>Prestasi/Lomba:</strong> <?php echo nl2br(htmlspecialchars($siswa['prestasi_lomba'])); ?></p>
                <?php endif; ?>
                <?php if ($siswa['jalur_pendaftaran'] == 'Afirmasi' && $siswa['no_kip']): ?>
                    <p><strong>Nomor KIP:</strong> <?php echo htmlspecialchars($siswa['no_kip']); ?></p>
                <?php endif; ?>
                <p><strong>Status Pendaftaran:</strong> 
                    <?php 
                        if ($siswa['status'] == 'Diterima') {
                            echo '<span class="badge bg-success">Diterima</span>';
                        } elseif ($siswa['status'] == 'Ditolak') {
                            echo '<span class="badge bg-danger">Ditolak</span>';
                        } else {
                            echo '<span class="badge bg-info">Menunggu Verifikasi</span>';
                        }
                    ?>
                </p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                Dokumen Pendukung
            </div>
            <div class="card-body">
                <p><strong>Foto:</strong> 
                    <?php if ($siswa['foto']): ?>
                        <a href="../uploads/<?php echo htmlspecialchars($siswa['foto']); ?>" target="_blank">Lihat Foto</a>
                    <?php else: ?>
                        Belum diunggah
                    <?php endif; ?>
                </p>
                <p><strong>Akta Kelahiran:</strong> 
                    <?php if ($siswa['akta_kelahiran']): ?>
                        <a href="../uploads/<?php echo htmlspecialchars($siswa['akta_kelahiran']); ?>" target="_blank">Lihat Akta Kelahiran</a>
                    <?php else: ?>
                        Belum diunggah
                    <?php endif; ?>
                </p>
                <p><strong>Kartu Keluarga:</strong> 
                    <?php if ($siswa['kartu_keluarga']): ?>
                        <a href="../uploads/<?php echo htmlspecialchars($siswa['kartu_keluarga']); ?>" target="_blank">Lihat Kartu Keluarga</a>
                    <?php else: ?>
                        Belum diunggah
                    <?php endif; ?>
                </p>
                <?php if ($siswa['jalur_pendaftaran'] == 'Prestasi Non-Akademik' && $siswa['sertifikat_prestasi']): ?>
                    <p><strong>Sertifikat Prestasi:</strong> 
                        <a href="../uploads/<?php echo htmlspecialchars($siswa['sertifikat_prestasi']); ?>" target="_blank">Lihat Sertifikat Prestasi</a>
                    </p>
                <?php endif; ?>
                <?php if ($siswa['jalur_pendaftaran'] == 'Afirmasi' && $siswa['scan_kip']): ?>
                    <p><strong>Scan KIP:</strong> 
                        <a href="../uploads/<?php echo htmlspecialchars($siswa['scan_kip']); ?>" target="_blank">Lihat Scan KIP</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <a href="data_pendaftar.php" class="btn btn-secondary">Kembali ke Data Pendaftar</a>
        <a href="update_status.php?id=<?php echo $siswa['id']; ?>" class="btn btn-warning">Update Status</a>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>