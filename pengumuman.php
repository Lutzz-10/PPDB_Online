<?php
include 'koneksi.php';
include 'header.php';

$hasil = null;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $no_pendaftaran = mysqli_real_escape_string($koneksi, $_POST['no_pendaftaran']);

    if (empty($no_pendaftaran)) {
        $error = "Nomor pendaftaran tidak boleh kosong.";
    } else {
        $query = "SELECT * FROM siswa WHERE no_pendaftaran = '$no_pendaftaran'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
            $hasil = mysqli_fetch_assoc($result);
        } else {
            $error = "Nomor pendaftaran tidak ditemukan.";
        }
    }
}
?>

<h2>Lihat Pengumuman Hasil Seleksi</h2>
<p>Masukkan nomor pendaftaran Anda untuk melihat hasil seleksi PPDB.</p>

<div class="row justify-content-center">
    <div class="col-md-6">
        <form action="pengumuman.php" method="post">
            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Masukkan Nomor Pendaftaran" name="no_pendaftaran" required>
                <button class="btn btn-primary" type="submit">Lihat Hasil</button>
            </div>
        </form>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($hasil): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Hasil Seleksi</h4>
                </div>
                <div class="card-body">
                    <p><strong>Nomor Pendaftaran:</strong> <?php echo htmlspecialchars($hasil['no_pendaftaran']); ?></p>
                    <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($hasil['nama_lengkap']); ?></p>
                    <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($hasil['asal_sekolah']); ?></p>
                    <hr>
                    <?php if ($hasil['status'] == 'Diterima'): ?>
                        <div class="alert alert-success">
                            <h5>Selamat! Anda Dinyatakan DITERIMA.</h5>
                            <p>Silakan lakukan daftar ulang pada jadwal yang telah ditentukan.</p>
                        </div>
                    <?php elseif ($hasil['status'] == 'Ditolak'): ?>
                        <div class="alert alert-danger">
                            <h5>Mohon Maaf, Anda Dinyatakan TIDAK DITERIMA.</h5>
                            <p>Jangan berkecil hati dan tetap semangat.</p>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h5>Status Pendaftaran Anda: MENUNGGU VERIFIKASI.</h5>
                            <p>Hasil seleksi akan diumumkan sesuai jadwal. Mohon periksa secara berkala.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>