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
$error = '';
$sukses = '';

// Ambil data siswa dari database
$query = "SELECT * FROM siswa WHERE id = '$siswa_id'";
$result = mysqli_query($koneksi, $query);
$siswa = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $kontak_ortu = mysqli_real_escape_string($koneksi, $_POST['kontak_ortu']);

    // Validasi dasar
    if (empty($nama_lengkap) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($nisn) || empty($asal_sekolah) || empty($alamat) || empty($kontak_ortu)) {
        $error = "Semua kolom wajib diisi.";
    } else {
        // Query untuk update data
        $update_query = "UPDATE siswa SET 
                            nama_lengkap = '$nama_lengkap',
                            tempat_lahir = '$tempat_lahir',
                            tanggal_lahir = '$tanggal_lahir',
                            nisn = '$nisn',
                            asal_sekolah = '$asal_sekolah',
                            alamat = '$alamat',
                            kontak_ortu = '$kontak_ortu'
                         WHERE id = '$siswa_id'";

        if (mysqli_query($koneksi, $update_query)) {
            $sukses = "Profil berhasil diperbarui.";
            // Refresh data siswa setelah update
            $query = "SELECT * FROM siswa WHERE id = '$siswa_id'";
            $result = mysqli_query($koneksi, $query);
            $siswa = mysqli_fetch_assoc($result);
        } else {
            $error = "Gagal memperbarui profil. Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<h2>Edit Profil Siswa</h2>
<p>Perbarui informasi pribadi Anda di bawah ini.</p>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($sukses): ?>
    <div class="alert alert-success"><?php echo $sukses; ?></div>
<?php endif; ?>

<form action="edit_profil.php" method="post">
    <div class="mb-3">
        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?php echo htmlspecialchars($siswa['tempat_lahir']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($siswa['tanggal_lahir']); ?>" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="nisn" class="form-label">NISN</label>
        <input type="text" class="form-control" id="nisn" name="nisn" value="<?php echo htmlspecialchars($siswa['nisn']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
        <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" value="<?php echo htmlspecialchars($siswa['asal_sekolah']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat Lengkap</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
    </div>
    <div class="mb-3">
        <label for="kontak_ortu" class="form-label">No. HP Orang Tua</label>
        <input type="tel" class="form-control" id="kontak_ortu" name="kontak_ortu" value="<?php echo htmlspecialchars($siswa['kontak_ortu']); ?>" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="dashboard_siswa.php" class="btn btn-secondary">Batal</a>
</form>

<?php include 'footer.php'; ?>