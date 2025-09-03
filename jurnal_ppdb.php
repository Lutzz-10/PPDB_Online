<?php
include 'koneksi.php';
include 'header.php';

$no_pendaftaran = isset($_GET['no_pendaftaran']) ? htmlspecialchars($_GET['no_pendaftaran']) : '';

?>

<div class="container mt-5">
    <div class="card text-center">
        <div class="card-header bg-success text-white">
            <h2 class="mb-0">Pendaftaran Berhasil!</h2>
        </div>
        <div class="card-body">
            <h4 class="card-title">Terima kasih telah mendaftar di PPDB SMP Negeri 2 Mandiraja.</h4>
            <p class="card-text fs-5">Nomor pendaftaran Anda adalah:</p>
            <h3 class="display-4 text-primary"><strong><?php echo $no_pendaftaran; ?></strong></h3>
            <p class="card-text">Mohon simpan nomor pendaftaran ini untuk melihat status dan pengumuman hasil seleksi.</p>
            <hr>
            <a href="pengumuman.php" class="btn btn-info">Cek Status Pendaftaran</a>
            <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
        <?php
include 'koneksi.php';
include 'header.php';

$no_pendaftaran_url = isset($_GET['no_pendaftaran']) ? mysqli_real_escape_string($koneksi, $_GET['no_pendaftaran']) : '';
$displayed_no_pendaftaran = '';

if (!empty($no_pendaftaran_url)) {
    $query = "SELECT no_pendaftaran FROM siswa WHERE no_pendaftaran = '$no_pendaftaran_url'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $displayed_no_pendaftaran = $row['no_pendaftaran'];
    } else {
        // Fallback if not found in DB, though it should be if registration was successful
        $displayed_no_pendaftaran = $no_pendaftaran_url . " (Tidak ditemukan di database)";
    }
} else {
    $displayed_no_pendaftaran = "Nomor pendaftaran tidak tersedia.";
}

?>


    </div>
</div>

<?php include 'footer.php'; ?>