<?php
session_start();
include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("location: index.php");
    exit;
}

// Query untuk mengambil data siswa yang diterima atau menunggu, diurutkan berdasarkan nilai rapor (akademik) atau tanggal daftar
$query_ranking = "SELECT * FROM siswa WHERE status = 'Diterima' OR status = 'Menunggu' ORDER BY 
                    CASE 
                        WHEN jalur_pendaftaran = 'Prestasi Akademik' THEN nilai_rapor 
                        ELSE 0 
                    END DESC, 
                    tanggal_daftar ASC";
$result_ranking = mysqli_query($koneksi, $query_ranking);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Perangkingan PPDB</title>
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
        <h2>Jurnal Perangkingan PPDB</h2>
        <p>Daftar calon siswa berdasarkan nilai rapor (untuk jalur akademik) atau urutan pendaftaran.</p>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Lengkap</th>
                    <th>Jalur Pendaftaran</th>
                    <th>Nilai Rapor (Avg)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_ranking) > 0): ?>
                    <?php $rank = 1; while($row = mysqli_fetch_assoc($result_ranking)): ?>
                        <tr>
                            <td><?php echo $rank++; ?></td>
                            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['jalur_pendaftaran']); ?></td>
                            <td>
                                <?php 
                                    if ($row['jalur_pendaftaran'] == 'Prestasi Akademik' && $row['nilai_rapor'] !== null) {
                                        echo htmlspecialchars(number_format($row['nilai_rapor'], 2));
                                    } else {
                                        echo '-';
                                    }
                                ?>
                            </td>
                            <td>
                                <?php 
                                    if ($row['status'] == 'Diterima') {
                                        echo '<span class="badge bg-success">Diterima</span>';
                                    } elseif ($row['status'] == 'Ditolak') {
                                        echo '<span class="badge bg-danger">Ditolak</span>';
                                    } else {
                                        echo '<span class="badge bg-info">Menunggu</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data pendaftar untuk perangkingan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>