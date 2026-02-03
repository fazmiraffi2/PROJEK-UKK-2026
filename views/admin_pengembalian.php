<?php 
session_start();
include '../config/database.php';

// Proteksi Akses Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include 'layout/header.php'; 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .card-konfirmasi { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .book-icon-box { width: 45px; height: 45px; background: #f0f7ff; color: #4e73df; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .table thead th { background: #f8f9fc; color: #4e73df; font-weight: 700; border: none; padding: 15px; font-size: 12px; text-transform: uppercase; }
    .badge-tepat { background: #e6fffa; color: #38b2ac; padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 11px; }
    .badge-telat { background: #fff5f5; color: #e53e3e; padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 11px; }
    .btn-terima { background: #4e73df; color: white; border-radius: 10px; padding: 8px 16px; font-weight: 600; border: none; transition: 0.3s; font-size: 13px; }
    .btn-terima:hover { background: #224abe; transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3); }
</style>

<div class="container-fluid p-4">
    <div class="mb-4 animate__animated animate__fadeIn">
        <h3 class="fw-bold text-dark">Daftar Pengembalian Buku</h3>
        <p class="text-primary small fw-bold">Menunggu Konfirmasi Admin</p>
    </div>

    <div class="card card-konfirmasi animate__animated animate__fadeInUp">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th class="text-center">Batas Kembali</th>
                            <th class="text-center">Status Denda</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // PERBAIKAN LOGIKA: Hanya mengambil status 'kembali' (Menunggu Konfirmasi)
                        $query = mysqli_query($conn, "SELECT t.*, u.username, b.judul, b.pengarang 
                                                      FROM transaksi t 
                                                      JOIN users u ON t.user_id = u.id 
                                                      JOIN buku b ON t.buku_id = b.id 
                                                      WHERE t.status = 'kembali' 
                                                      ORDER BY t.id DESC");
                        
                        if (mysqli_num_rows($query) > 0) :
                            while ($row = mysqli_fetch_assoc($query)) :
                                
                                // LOGIKA HITUNG DENDA
                                $tgl_deadline = new DateTime($row['tgl_kembali']);
                                $tgl_sekarang = new DateTime(date('Y-m-d'));
                                $denda_final = 0;
                                
                                if ($tgl_sekarang > $tgl_deadline) {
                                    $selisih = $tgl_sekarang->diff($tgl_deadline);
                                    $denda_final = $selisih->days * 1000;
                                }
                        ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></span>
                                <div class="text-muted small">ID: #<?= $row['id']; ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="book-icon-box shadow-sm">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['judul']); ?></div>
                                        <small class="text-muted italic"><?= htmlspecialchars($row['pengarang']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border p-2 rounded-3 small">
                                    <i class="far fa-calendar-alt me-1 text-primary"></i> <?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($denda_final > 0) : ?>
                                    <span class="badge-telat">Denda: Rp <?= number_format($denda_final, 0, ',', '.'); ?></span>
                                <?php else : ?>
                                    <span class="badge-tepat"><i class="fas fa-check-circle me-1"></i> Tepat Waktu</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="proses_konfirmasi_admin.php?id=<?= $row['id']; ?>&buku_id=<?= $row['buku_id']; ?>&denda=<?= $denda_final; ?>" 
                                   class="btn btn-terima shadow-sm"
                                   onclick="return confirm('Konfirmasi terima buku ini?')">
                                    <i class="fas fa-check-double me-1"></i> Terima Buku
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; else : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                    <h6 class="fw-bold">Semua pengembalian telah dikonfirmasi!</h6>
                                    <p class="small">Tidak ada buku yang menunggu konfirmasi saat ini.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>