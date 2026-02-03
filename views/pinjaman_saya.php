<?php 
session_start();
include '../config/database.php';

// Proteksi halaman siswa agar hanya yang sudah login bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Mengambil data transaksi yang belum selesai (status bukan 'kembali')
$query = "SELECT transaksi.*, buku.judul, buku.pengarang 
          FROM transaksi 
          JOIN buku ON transaksi.buku_id = buku.id 
          WHERE transaksi.user_id = '$user_id' AND transaksi.status != 'kembali'
          ORDER BY transaksi.tanggal_pinjam DESC";

$result = mysqli_query($conn, $query);

include 'layout/header.php'; 
?>

<div class="container-fluid p-4">
    <div class="mb-4">
        <h3 class="fw-bold">Pinjaman Saya 📂</h3>
        <p class="text-muted small">Daftar buku yang sedang Anda bawa.</p>
    </div>

    <div class="row g-4">
        <?php if (mysqli_num_rows($result) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($result)) : 
                // Logika Hitung Sisa Hari & Denda
                $tgl_kembali = new DateTime($row['tgl_kembali']);
                $tgl_sekarang = new DateTime(date('Y-m-d'));
                
                $denda = 0;
                $status_waktu = "";
                
                if ($tgl_sekarang > $tgl_kembali) {
                    // Jika sudah lewat tanggal kembali
                    $selisih = $tgl_sekarang->diff($tgl_kembali);
                    $hari_terlambat = $selisih->days;
                    $denda = $hari_terlambat * 1000; // Denda Rp 1.000 per hari
                    $status_waktu = "<span class='text-danger fw-bold'>Terlambat $hari_terlambat Hari</span>";
                } else {
                    // Jika masih dalam masa pinjam
                    $selisih = $tgl_sekarang->diff($tgl_kembali);
                    $sisa_hari = $selisih->days;
                    $status_waktu = "<span class='text-success'>Sisa $sisa_hari Hari</span>";
                }
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                        <div class="card-header bg-primary text-white p-3 border-0">
                            <h6 class="mb-0 text-truncate"><i class="fas fa-book me-2"></i> <?= $row['judul']; ?></h6>
                        </div>
                        <div class="card-body p-3">
                            <table class="table table-borderless table-sm mb-3" style="font-size: 0.85rem;">
                                <tr>
                                    <td class="text-muted" width="40%">Pengarang</td>
                                    <td>: <?= $row['pengarang']; ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tgl Pinjam</td>
                                    <td>: <?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Batas Kembali</td>
                                    <td>: <?= date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status Waktu</td>
                                    <td>: <?= $status_waktu; ?></td>
                                </tr>
                            </table>

                            <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                                <div class="small">
                                    <span class="text-muted">Estimasi Denda:</span><br>
                                    <strong class="<?= $denda > 0 ? 'text-danger' : 'text-dark' ?>">
                                        Rp <?= number_format($denda, 0, ',', '.'); ?>
                                    </strong>
                                </div>
                                
                                <?php if ($row['status'] == 'pinjam') : ?>
                                    <a href="proses_kembali.php?id=<?= $row['id']; ?>" 
                                       onclick="return confirm('Apakah Anda ingin mengembalikan buku ini?')"
                                       class="btn btn-outline-primary btn-sm rounded-pill px-3">Kembalikan</a>
                                <?php else : ?>
                                    <span class="badge bg-info text-white rounded-pill px-3 py-2">Proses Verifikasi</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="col-12 text-center py-5">
                <div class="mb-3" style="font-size: 3rem;">📭</div>
                <h5 class="text-muted">Anda tidak memiliki pinjaman aktif.</h5>
                <a href="siswa_pinjam.php" class="btn btn-primary mt-2 rounded-pill">Pinjam Buku Sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layout/footer.php'; ?>