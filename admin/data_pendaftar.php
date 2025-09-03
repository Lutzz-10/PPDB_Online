<?php
session_start();
include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("location: index.php");
    exit;
}

$query_siswa = "SELECT * FROM siswa ORDER BY tanggal_daftar DESC";
$result_siswa = mysqli_query($koneksi, $query_siswa);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar PPDB</title>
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
        <h2>Data Pendaftar</h2>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No. Pendaftaran</th>
                    <th>Nama Lengkap</th>
                    <th>NISN</th>
                    <th>Asal Sekolah</th>
                    <th>Jalur Pendaftaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_siswa) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result_siswa)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['nisn']); ?></td>
                            <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                            <td><?php echo htmlspecialchars($row['jalur_pendaftaran']); ?></td>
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
                            <td>
                                <a href="detail_pendaftar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Detail</a>
                                <a href="update_status.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Update Status</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data pendaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>