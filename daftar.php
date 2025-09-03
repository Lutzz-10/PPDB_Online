<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
include 'koneksi.php';
include 'header.php';

$error = '';
$sukses = '';

// Fungsi untuk mengupload file
function uploadFile($fileInputName, $targetDir, $allowedTypes, $maxSize) {
    global $error;
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return null; // File tidak diupload atau ada error
    }

    $fileName = basename($_FILES[$fileInputName]['name']);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Validasi tipe file
    if (!in_array($fileType, $allowedTypes)) {
        $error .= "Maaf, hanya file " . implode(', ', $allowedTypes) . " yang diizinkan untuk $fileInputName.<br>";
        return null;
    }

    // Validasi ukuran file (misal: 5MB)
    if ($_FILES[$fileInputName]['size'] > $maxSize) {
        $error .= "Maaf, ukuran file $fileInputName terlalu besar (maks " . ($maxSize / 1024 / 1024) . " MB).<br>";
        return null;
    }

    // Pindahkan file
    if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetFilePath)) {
        return $fileName;
    } else {
        $error .= "Terjadi kesalahan saat mengupload file $fileInputName.<br>";
        return null;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap'] ?? '');
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir'] ?? '');
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn'] ?? '');
    $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah'] ?? '');
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
    $kontak_ortu = mysqli_real_escape_string($koneksi, $_POST['kontak_ortu'] ?? '');
    $jalur_pendaftaran = mysqli_real_escape_string($koneksi, $_POST['jalur_pendaftaran'] ?? '');

    // Data khusus jalur
    $nilai_rapor = null;
    $nilai_semester1 = null;
    $nilai_semester2 = null;
    $nilai_semester3 = null;
    $nilai_semester4 = null;
    $nilai_semester5 = null;
    $prestasi_lomba = null;
    $no_kip = null;

    if ($jalur_pendaftaran == 'Prestasi Akademik') {
        $nilai_semester1 = isset($_POST['nilai_semester1']) ? mysqli_real_escape_string($koneksi, $_POST['nilai_semester1']) : null;
        $nilai_semester2 = isset($_POST['nilai_semester2']) ? mysqli_real_escape_string($koneksi, $_POST['nilai_semester2']) : null;
        $nilai_semester3 = isset($_POST['nilai_semester3']) ? mysqli_real_escape_string($koneksi, $_POST['nilai_semester3']) : null;
        $nilai_semester4 = isset($_POST['nilai_semester4']) ? mysqli_real_escape_string($koneksi, $_POST['nilai_semester4']) : null;
        $nilai_semester5 = isset($_POST['nilai_semester5']) ? mysqli_real_escape_string($koneksi, $_POST['nilai_semester5']) : null;
        
        // Calculate average nilai_rapor, only if all semester values are provided
        if ($nilai_semester1 !== null && $nilai_semester2 !== null && $nilai_semester3 !== null && $nilai_semester4 !== null && $nilai_semester5 !== null) {
            $total_nilai = ($nilai_semester1 + $nilai_semester2 + $nilai_semester3 + $nilai_semester4 + $nilai_semester5);
            $nilai_rapor = $total_nilai / 5;
        } else {
            $error = "Untuk jalur Prestasi Akademik, semua nilai semester 1-5 wajib diisi.";
        }

    } elseif ($jalur_pendaftaran == 'Prestasi Non-Akademik') {
        $prestasi_lomba = mysqli_real_escape_string($koneksi, $_POST['prestasi_lomba']);
    } elseif ($jalur_pendaftaran == 'Afirmasi') {
        $no_kip = mysqli_real_escape_string($koneksi, $_POST['no_kip']);
    }

    // Generate nomor pendaftaran unik
    $no_pendaftaran = 'PPDB' . date('YmdHis') . rand(100, 999);

    // Validasi dasar
    if (empty($nama_lengkap) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($nisn) || empty($asal_sekolah) || empty($alamat) || empty($kontak_ortu) || empty($jalur_pendaftaran)) {
        $error = "Semua kolom wajib diisi.";
    } else {
        $targetDir = "uploads/";
        $maxFileSize = 10 * 1024 * 1024; // 10 MB

        // Upload file umum
        $foto = uploadFile('foto', $targetDir, ['jpg', 'jpeg', 'png'], $maxFileSize);
        $akta_kelahiran = uploadFile('akta_kelahiran', $targetDir, ['pdf', 'jpg', 'jpeg', 'png'], $maxFileSize);
        $kartu_keluarga = uploadFile('kartu_keluarga', $targetDir, ['pdf', 'jpg', 'jpeg', 'png'], $maxFileSize);

        // Upload file khusus jalur
        $sertifikat_prestasi = null;
        $scan_kip = null;

        if ($jalur_pendaftaran == 'Prestasi Non-Akademik') {
            $sertifikat_prestasi = uploadFile('sertifikat_prestasi', $targetDir, ['pdf', 'jpg', 'jpeg', 'png'], $maxFileSize);
        } elseif ($jalur_pendaftaran == 'Afirmasi') {
            $scan_kip = uploadFile('scan_kip', $targetDir, ['pdf', 'jpg', 'jpeg', 'png'], $maxFileSize);
        }

        // Jika tidak ada error upload dan semua file wajib terupload
        if (empty($error) && $foto && $akta_kelahiran && $kartu_keluarga) {
            $query = "INSERT INTO siswa (
                        no_pendaftaran, nama_lengkap, tempat_lahir, tanggal_lahir, nisn, asal_sekolah, 
                        alamat, kontak_ortu, jalur_pendaftaran, nilai_rapor, 
                        nilai_semester1, nilai_semester2, nilai_semester3, nilai_semester4, nilai_semester5, 
                        prestasi_lomba, no_kip, 
                        foto, akta_kelahiran, kartu_keluarga, sertifikat_prestasi, scan_kip
                      ) VALUES (
                        '$no_pendaftaran', '$nama_lengkap', '$tempat_lahir', '$tanggal_lahir', '$nisn', '$asal_sekolah', 
                        '$alamat', '$kontak_ortu', '$jalur_pendaftaran', '$nilai_rapor', 
                        '$nilai_semester1', '$nilai_semester2', '$nilai_semester3', '$nilai_semester4', '$nilai_semester5', 
                        '$prestasi_lomba', '$no_kip', 
                        '$foto', '$akta_kelahiran', '$kartu_keluarga', '$sertifikat_prestasi', '$scan_kip'
                      )";

            if (mysqli_query($koneksi, $query)) {
                // Redirect to jurnal_ppdb.php on success
                header("Location: jurnal_ppdb.php?no_pendaftaran=" . $no_pendaftaran);
                exit;
            } else {
                $error = "Pendaftaran gagal. Error: " . mysqli_error($koneksi);
            }
        } else if (empty($foto) || empty($akta_kelahiran) || empty($kartu_keluarga)) {
            $error = "Pastikan semua dokumen wajib (Foto, Akta Kelahiran, Kartu Keluarga) telah diunggah.";
        }
    }
}
?>

<h2>Formulir Pendaftaran Siswa Baru</h2>
<p>Silakan isi formulir di bawah ini dengan data yang benar.</p>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($sukses): ?>
    <div class="alert alert-success"><?php echo $sukses; ?></div>
<?php else: ?>

<form action="daftar.php" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="nisn" class="form-label">NISN</label>
        <input type="text" class="form-control" id="nisn" name="nisn" required>
    </div>
    <div class="mb-3">
        <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
        <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat Lengkap</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label for="kontak_ortu" class="form-label">No. HP Orang Tua</label>
        <input type="tel" class="form-control" id="kontak_ortu" name="kontak_ortu" required>
    </div>
    <div class="mb-3">
        <label for="jalur_pendaftaran" class="form-label">Jalur Pendaftaran</label>
        <select class="form-select" id="jalur_pendaftaran" name="jalur_pendaftaran" required>
            <option value="">-- Pilih Jalur --</option>
            <option value="Prestasi Akademik">Prestasi Akademik</option>
            <option value="Prestasi Non-Akademik">Prestasi Non-Akademik</option>
            <option value="Afirmasi">Afirmasi</option>
        </select>
    </div>
    
    <div id="akademik_fields" style="display: none;">
        <p class="fw-bold">Nilai Rapor Semester (Skala 0-100)</p>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="nilai_semester1" class="form-label">Semester 1</label>
                <input type="number" step="0.01" class="form-control" id="nilai_semester1" name="nilai_semester1" min="0" max="100">
            </div>
            <div class="col-md-4 mb-3">
                <label for="nilai_semester2" class="form-label">Semester 2</label>
                <input type="number" step="0.01" class="form-control" id="nilai_semester2" name="nilai_semester2" min="0" max="100">
            </div>
            <div class="col-md-4 mb-3">
                <label for="nilai_semester3" class="form-label">Semester 3</label>
                <input type="number" step="0.01" class="form-control" id="nilai_semester3" name="nilai_semester3" min="0" max="100">
            </div>
            <div class="col-md-4 mb-3">
                <label for="nilai_semester4" class="form-label">Semester 4</label>
                <input type="number" step="0.01" class="form-control" id="nilai_semester4" name="nilai_semester4" min="0" max="100">
            </div>
            <div class="col-md-4 mb-3">
                <label for="nilai_semester5" class="form-label">Semester 5</label>
                <input type="number" step="0.01" class="form-control" id="nilai_semester5" name="nilai_semester5" min="0" max="100">
            </div>
        </div>
    </div>

    <div id="non_akademik_fields" style="display: none;">
        <div class="mb-3">
            <label for="prestasi_lomba" class="form-label">Deskripsi Prestasi/Lomba</label>
            <textarea class="form-control" id="prestasi_lomba" name="prestasi_lomba" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="sertifikat_prestasi" class="form-label">Upload Sertifikat Prestasi (PDF/JPG/PNG)</label>
            <input type="file" class="form-control" id="sertifikat_prestasi" name="sertifikat_prestasi" accept=".pdf,.jpg,.jpeg,.png">
        </div>
    </div>

    <div id="afirmasi_fields" style="display: none;">
        <div class="mb-3">
            <label for="no_kip" class="form-label">Nomor KIP (Kartu Indonesia Pintar)</label>
            <input type="text" class="form-control" id="no_kip" name="no_kip">
        </div>
        <div class="mb-3">
            <label for="scan_kip" class="form-label">Upload Scan KIP (PDF/JPG/PNG)</label>
            <input type="file" class="form-control" id="scan_kip" name="scan_kip" accept=".pdf,.jpg,.jpeg,.png">
        </div>
    </div>

    <div class="mb-3">
        <label for="foto" class="form-label">Upload Foto (JPG/PNG)</label>
        <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png" required>
    </div>
    <div class="mb-3">
        <label for="akta_kelahiran" class="form-label">Upload Akta Kelahiran (PDF/JPG/PNG)</label>
        <input type="file" class="form-control" id="akta_kelahiran" name="akta_kelahiran" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>
    <div class="mb-3">
        <label for="kartu_keluarga" class="form-label">Upload Kartu Keluarga (PDF/JPG/PNG)</label>
        <input type="file" class="form-control" id="kartu_keluarga" name="kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>

    <button type="submit" class="btn btn-primary">Daftar</button>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jalurPendaftaran = document.getElementById('jalur_pendaftaran');
        const akademikFields = document.getElementById('akademik_fields');
        const nonAkademikFields = document.getElementById('non_akademik_fields');
        const afirmasiFields = document.getElementById('afirmasi_fields');

        function toggleJalurFields() {
            akademikFields.style.display = 'none';
            nonAkademikFields.style.display = 'none';
            afirmasiFields.style.display = 'none';

            if (jalurPendaftaran.value === 'Prestasi Akademik') {
                akademikFields.style.display = 'block';
            } else if (jalurPendaftaran.value === 'Prestasi Non-Akademik') {
                nonAkademikFields.style.display = 'block';
            } else if (jalurPendaftaran.value === 'Afirmasi') {
                afirmasiFields.style.display = 'block';
            }
        }

        jalurPendaftaran.addEventListener('change', toggleJalurFields);
        toggleJalurFields(); // Call on page load to set initial state
    });
</script>

<?php endif; ?>

<?php include 'footer.php'; ?>
