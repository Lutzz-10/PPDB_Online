<?php
session_start();
include 'koneksi.php';

// Cek apakah siswa sudah login
if (!isset($_SESSION['siswa_id'])) {
    header("location: login.php");
    exit;
}

include 'header.php';

$siswa_id = $_SESSION['siswa_id'];

// Ambil data siswa dari database
$query = "SELECT * FROM siswa WHERE id = '$siswa_id'";
$result = mysqli_query($koneksi, $query);
$siswa = mysqli_fetch_assoc($result);

?>

<h2>Dashboard Siswa</h2>
<p>Selamat datang, <strong><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></strong>!</p>

<div class="card mb-4">
    <div class="card-header">
        Informasi Pendaftaran Anda
    </div>
    <div class="card-body d-flex align-items-center">
        <?php if ($siswa['foto']): ?>
            <img src="uploads/<?php echo htmlspecialchars($siswa['foto']); ?>" alt="Foto Siswa" class="img-thumbnail me-3 student-photo">
        <?php else: ?>
            <img src="assets/placeholder.png" alt="Foto Tidak Tersedia" class="img-thumbnail me-3 student-photo">
        <?php endif; ?>
        <div>
            <p><strong>Nomor Pendaftaran:</strong> <?php echo htmlspecialchars($siswa['no_pendaftaran']); ?></p>
            <p><strong>NISN:</strong> <?php echo htmlspecialchars($siswa['nisn']); ?></p>
            <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($siswa['asal_sekolah']); ?></p>
            <p><strong>Jalur Pendaftaran:</strong> <?php echo htmlspecialchars($siswa['jalur_pendaftaran']); ?></p>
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
            <a href="edit_profil.php" class="btn btn-primary">Edit Profil</a>
            <a href="ranking_siswa.php" class="btn btn-info">Lihat Perangkingan</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>