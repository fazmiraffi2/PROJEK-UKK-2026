<?php 
session_start();
include '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');
$tarif_denda = 1000; 

$query = mysqli_query($conn, "SELECT t.*, b.judul, b.pengarang 
                              FROM transaksi t 
                              JOIN buku b ON t.buku_id = b.id 
                              WHERE t.user_id = '$user_id' 
                              ORDER BY t.id DESC");

include 'layout/header.php'; 
?>

<?php 
$check_unpaid = mysqli_query($conn, "SELECT SUM(denda) as total FROM transaksi WHERE user_id = '$user_id' AND denda > 0 AND status = 'selesai'");
$denda_data = mysqli_fetch_assoc($check_unpaid);
if($denda_data['total'] > 0): 
?>
<div class="modal fade" id="modalTagihan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-body text-center p-5">
                <i class="fas fa-receipt text-danger mb-3" style="font-size: 3rem;"></i>
                <h4 class="fw-bold">Tagihan Denda</h4>
                <p class="text-muted">Anda memiliki riwayat denda yang harus diselesaikan sebesar:</p>
                <h3 class="text-danger fw-bold mb-4">Rp <?= number_format($denda_data['total'], 0, ',', '.') ?></h3>
                <button type="button" class="btn btn-primary w-100 rounded-pill" data-bs-dismiss="modal">Siap, Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var myModal = new bootstrap.Modal(document.getElementById('modalTagihan'));
        myModal.show();
    });
</script>
<?php endif; ?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Riwayat Peminjaman Saya</h3>
            <p class="text-muted small">Kelola pengembalian buku dan pantau estimasi denda Anda.</p>
        </div>
        <div class="bg-white shadow-sm border p-2 px-3 rounded-4 small">
            <i class="fas fa-clock text-primary me-2"></i>Hari Ini: <strong><?= date('d M Y'); ?></strong>
        </div>
    </div>

    <?php 
    $check_deadline = mysqli_query($conn, "SELECT tgl_kembali FROM transaksi WHERE user_id = '$user_id' AND status = 'pinjam'");
    while($d = mysqli_fetch_assoc($check_deadline)){
        $deadline = $d['tgl_kembali'];
        $diff = (strtotime($deadline) - strtotime($today)) / (60 * 60 * 24);
        
        if($diff <= 1 && $diff >= 0){
            echo '<div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> <strong>Peringatan!</strong> Buku hampir jatuh tempo. Kembalikan segera.
                  </div>';
            break;
        } elseif($diff < 0) {
            echo '<div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <i class="fas fa-hand-holding-usd me-2"></i> <strong>Terlambat!</strong> Segera kembalikan buku untuk menghentikan denda.
                  </div>';
            break;
        }
    }
    ?>

    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">No</th>
                            <th>Informasi Buku</th>
                            <th>Jadwal</th>
                            <th>Status Buku</th>
                            <th>Estimasi Denda</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)) : 
                            $status = $row['status'];
                            $deadline = $row['tgl_kembali'];
                            $tgl_pinjam = $row['tanggal_pinjam'];
                            
                            if ($status == 'pinjam') {
                                $badge = '<span class="badge bg-warning-subtle text-warning border border-warning rounded-pill px-3">Dipinjam</span>';
                                $btn_aksi = '<a href="proses_kembali.php?id='.$row['id'].'" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">Kembalikan</a>';
                            } elseif ($status == 'kembali') {
                                $badge = '<span class="badge bg-info-subtle text-info border border-info rounded-pill px-3">Verifikasi</span>';
                                $btn_aksi = '<button class="btn btn-light btn-sm rounded-pill px-3 disabled">Proses...</button>';
                            } else {
                                $badge = '<span class="badge bg-success-subtle text-success border border-success rounded-pill px-3">Selesai</span>';
                                // KONEKSI KE CETAK_BUKTI.PHP
                                $btn_aksi = '<a href="cetak_bukti.php?id='.$row['id'].'" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3"><i class="fas fa-print me-1"></i> Bukti</a>';
                            }

                            $diff = (strtotime($today) - strtotime($deadline)) / (60 * 60 * 24);
                            if ($status != 'selesai') {
                                if ($diff > 0) {
                                    $nominal = $diff * $tarif_denda;
                                    $denda_tampil = '<div class="text-danger fw-bold mb-0">Rp ' . number_format($nominal) . '</div><small class="text-muted" style="font-size:10px;">Terlambat ' . $diff . ' Hari</small>';
                                } else {
                                    $denda_tampil = '<span class="text-success small">Rp 0</span>';
                                }
                            } else {
                                $denda_tampil = '<span class="text-muted small">Final: Rp ' . number_format($row['denda']) . '</span>';
                            }
                        ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $no++; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary-subtle p-2 rounded-3 text-primary"><i class="fas fa-book-open"></i></div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0"><?= htmlspecialchars($row['judul']); ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($row['pengarang']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small text-dark fw-medium"><?= date('d/m/Y', strtotime($tgl_pinjam)); ?></div>
                                <div class="text-muted" style="font-size: 10px;">s/d <?= date('d/m/Y', strtotime($deadline)); ?></div>
                            </td>
                            <td><?= $badge; ?></td>
                            <td><?= $denda_tampil; ?></td>
                            <td class="text-center"><?= $btn_aksi; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>   