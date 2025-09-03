<?php
session_start();
include 'koneksi.php';

// Cek apakah siswa sudah login
if (!isset($_SESSION['siswa_id'])) {
    header("location: login.php");
    exit;
}

include 'header.php';

// Query untuk mengambil data siswa yang diterima atau menunggu, diurutkan berdasarkan nilai rapor (akademik) atau tanggal daftar
$query_ranking = "SELECT * FROM siswa WHERE status = 'Diterima' OR status = 'Menunggu' ORDER BY 
                    CASE 
                        WHEN jalur_pendaftaran = 'Prestasi Akademik' THEN nilai_rapor 
                        ELSE 0 
                    END DESC, 
                    tanggal_daftar ASC";
$result_ranking = mysqli_query($koneksi, $query_ranking);

?>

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

<?php include 'footer.php'; ?>