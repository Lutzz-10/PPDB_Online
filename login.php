<?php
session_start();
include 'koneksi.php';
include 'header.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);

    if (empty($nisn) || empty($tanggal_lahir)) {
        $error = "NISN dan Tanggal Lahir wajib diisi.";
    } else {
        $query = "SELECT * FROM siswa WHERE nisn = '$nisn' AND tanggal_lahir = '$tanggal_lahir'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) == 1) {
            $siswa = mysqli_fetch_assoc($result);
            $_SESSION['siswa_id'] = $siswa['id'];
            $_SESSION['siswa_nama'] = $siswa['nama_lengkap'];
            header("location: dashboard_siswa.php");
            exit;
        } else {
            $error = "NISN atau Tanggal Lahir salah.";
        }
    }
}
?>

<h2>Login Calon Siswa</h2>
<p>Silakan login menggunakan NISN dan tanggal lahir Anda untuk melihat detail pendaftaran.</p>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form action="login.php" method="post">
                    <div class="mb-3">
                        <label for="nisn" class="form-label">NISN</label>
                        <input type="text" class="form-control" id="nisn" name="nisn" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>