<?php 
session_start();
// Pastikan koneksi ke database benar
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Menangkap input filter & pencarian
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';
$cari_nama = isset($_GET['cari_nama']) ? mysqli_real_escape_string($conn, $_GET['cari_nama']) : '';

// Query Dasar dengan Join Tabel
$query_sql = "SELECT t.*, b.judul, u.username FROM transaksi t 
              JOIN buku b ON t.buku_id = b.id 
              JOIN users u ON t.user_id = u.id 
              WHERE 1=1"; 

// Logika Filter Tanggal
if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $query_sql .= " AND t.tanggal_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

// Logika Pencarian Nama
if (!empty($cari_nama)) {
    $query_sql .= " AND u.username LIKE '%$cari_nama%'";
}

$query_sql .= " ORDER BY t.tanggal_pinjam DESC";
$result = mysqli_query($conn, $query_sql);

// Panggil Header (Layout pembuka sudah ada di sini)
include 'layout/header.php'; 
?>

<style>
    .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .badge-status { padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 11px; text-transform: uppercase; }
    .bg-light-custom { background-color: #f8f9fc; }
    tr { transition: 0.3s; }
    tr:hover { background-color: #f8f9fc; }
</style>

<div class="mb-4 animate__animated animate__fadeInDown">
    <h3 class="fw-bold text-dark mb-1">Laporan Transaksi 📑</h3>
    <p class="text-muted small">Kelola dan pantau riwayat peminjaman buku perpustakaan.</p>
</div>

<div class="card card-custom mb-4 animate__animated animate__fadeInUp">
    <div class="card-body">
        <form method="GET" action="" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary">CARI NAMA SISWA</label>
                <input type="text" name="cari_nama" class="form-control border-0 bg-light py-2" placeholder="Nama siswa..." value="<?= htmlspecialchars($cari_nama); ?>" style="border-radius: 10px;">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary">DARI TANGGAL</label>
                <input type="date" name="tgl_mulai" class="form-control border-0 bg-light py-2" value="<?= $tgl_mulai; ?>" style="border-radius: 10px;">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary">SAMPAI TANGGAL</label>
                <input type="date" name="tgl_selesai" class="form-control border-0 bg-light py-2" value="<?= $tgl_selesai; ?>" style="border-radius: 10px;">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill py-2 shadow-sm">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                <a href="admin_transaksi.php" class="btn btn-light rounded-pill py-2" title="Reset Filter">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="mb-3">
    <?php if (!empty($tgl_mulai) && !empty($tgl_selesai)) : ?>
        <a href="admin_cetak_laporan.php?tgl_mulai=<?= $tgl_mulai; ?>&tgl_selesai=<?= $tgl_selesai; ?>&cari_nama=<?= $cari_nama; ?>" 
           target="_blank" class="btn btn-danger px-4 rounded-pill shadow-sm animate__animated animate__bounceIn">
            <i class="fas fa-file-pdf me-2"></i> Cetak Laporan PDF
        </a>
    <?php endif; ?>
</div>

<div class="card card-custom animate__animated animate__fadeInUp shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light-custom">
                    <tr>
                        <th class="px-4 py-3 text-center" width="5%">No</th>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th class="text-center">Tgl Pinjam</th>
                        <th class="text-center">Status</th>
                        <th class="text-end px-4">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) :
                        while ($row = mysqli_fetch_assoc($result)) : 
                    ?>
                    <tr>
                        <td class="px-4 text-center text-muted"><?= $no++; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 12px;">
                                    <?= strtoupper(substr($row['username'], 0, 1)); ?>
                                </div>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></span>
                            </div>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($row['judul']); ?></td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border fw-normal">
                                <?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if($row['status'] == 'pinjam'): ?>
                                <span class="badge-status text-warning" style="background:#fff8e1">
                                    <i class="fas fa-clock me-1"></i> Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="badge-status text-success" style="background:#e8f5e9">
                                    <i class="fas fa-check-circle me-1"></i> Kembali
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end px-4">
                            <span class="<?= $row['denda'] > 0 ? 'text-danger fw-bold' : 'text-muted' ?>">
                                <?= $row['denda'] > 0 ? 'Rp ' . number_format($row['denda'], 0, ',', '.') : '-' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/amber/no-results.svg" alt="Empty" style="width: 120px; opacity: 0.5;">
                            <p class="text-muted mt-3 small">Data transaksi tidak ditemukan.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// Panggil Footer (Tag penutup kontainer dan script loading-off ada di sini)
include 'layout/footer.php'; 
?>