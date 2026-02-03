<?php 
session_start();
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil data transaksi yang sudah 'selesai' (tuntas)
$query = mysqli_query($conn, "SELECT t.*, b.judul, b.pengarang, u.username 
                              FROM transaksi t 
                              JOIN buku b ON t.buku_id = b.id 
                              JOIN users u ON t.user_id = u.id 
                              WHERE t.status = 'selesai' 
                              ORDER BY t.id DESC");

include 'layout/header.php'; 
?>

<div class="container-fluid p-4">
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Riwayat Pengembalian Buku</h3>
        <p class="text-muted small">Laporan buku yang telah dikembalikan dan dikonfirmasi.</p>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4">No</th>
                            <th>Nama Siswa</th>
                            <th>Informasi Buku</th>
                            <th class="text-center">Tgl Pinjam</th>
                            <th class="text-center">Tgl Kembali</th>
                            <th class="text-center">Denda</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)) : 
                        ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $no++; ?></td>
                            <td><div class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></div></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light p-2 rounded text-primary"><i class="fas fa-book"></i></div>
                                    <div>
                                        <div class="text-dark fw-bold mb-0"><?= htmlspecialchars($row['judul']); ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($row['pengarang']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center small"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td class="text-center small"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                            <td class="text-center">
                                <?php if($row['denda'] > 0): ?>
                                    <span class="text-danger fw-bold small">Rp <?= number_format($row['denda'], 0, ',', '.'); ?></span>
                                <?php else: ?>
                                    <span class="text-success small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success rounded-pill px-3" style="font-size: 10px;">
                                    <i class="fas fa-check-circle me-1"></i> SELESAI
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>