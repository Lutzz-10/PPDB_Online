<?php
session_start();
include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("location: index.php");
    exit;
}

$siswa_id = $_GET['id'] ?? 0;
$siswa = null;
$error = '';
$sukses = '';

if ($siswa_id == 0) {
    header("location: data_pendaftar.php");
    exit;
}

// Ambil data siswa
$query = "SELECT id, nama_lengkap, status FROM siswa WHERE id = '$siswa_id'";
$result = mysqli_query($koneksi, $query);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    echo "Data siswa tidak ditemukan.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_status = mysqli_real_escape_string($koneksi, $_POST['status']);

    if (empty($new_status)) {
        $error = "Status tidak boleh kosong.";
    } else {
        $update_query = "UPDATE siswa SET status = '$new_status' WHERE id = '$siswa_id'";
        if (mysqli_query($koneksi, $update_query)) {
            $sukses = "Status pendaftar berhasil diperbarui.";
            // Refresh data siswa setelah update
            $siswa['status'] = $new_status;
        } else {
            $error = "Gagal memperbarui status: " . mysqli_error($koneksi);
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status Pendaftar</title>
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
        <h2>Update Status Pendaftar: <?php echo htmlspecialchars($siswa['nama_lengkap']); ?></h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($sukses): ?>
            <div class="alert alert-success"><?php echo $sukses; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                Informasi Status
            </div>
            <div class="card-body">
                <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($siswa['nama_lengkap']); ?></p>
                <p><strong>Status Saat Ini:</strong> 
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

                <form action="update_status.php?id=<?php echo $siswa['id']; ?>" method="post">
                    <div class="mb-3">
                        <label for="status" class="form-label">Ubah Status Menjadi</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Menunggu" <?php echo ($siswa['status'] == 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                            <option value="Diterima" <?php echo ($siswa['status'] == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                            <option value="Ditolak" <?php echo ($siswa['status'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                    <a href="data_pendaftar.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>