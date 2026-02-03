<?php 
session_start();
include '../config/database.php';

// Proteksi halaman siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- LOGIKA: Ambil daftar buku yang sedang dipinjam oleh siswa ini ---
$buku_terpinjam = [];
// Menggunakan 'buku_id' sesuai struktur di database Anda
$cek_pinjaman = mysqli_query($conn, "SELECT buku_id FROM transaksi WHERE user_id = '$user_id' AND status = 'pinjam'");

if ($cek_pinjaman) {
    while ($row_p = mysqli_fetch_assoc($cek_pinjaman)) {
        $buku_terpinjam[] = $row_p['buku_id'];
    }
}

include 'layout/header.php'; 

// Fitur Cari
$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$query = !empty($search) 
    ? "SELECT * FROM buku WHERE judul LIKE '%$search%' OR pengarang LIKE '%$search%' ORDER BY judul ASC"
    : "SELECT * FROM buku ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>

<div class="container-fluid p-4">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="fw-bold">Katalog Buku ✨</h3>
            <p class="text-muted small">Halo <strong><?= $_SESSION['username']; ?></strong>, silakan pinjam buku!</p>
        </div>
        
        <form action="" method="GET" class="d-flex">
            <div class="input-group">
                <input type="text" name="cari" class="form-control border-0 shadow-sm rounded-start-pill px-3" 
                       placeholder="Cari buku..." value="<?= htmlspecialchars($search); ?>">
                <button class="btn btn-primary shadow-sm rounded-end-pill px-3" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="alert border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="background: #fff4e5; border-radius: 12px; border-left: 5px solid #ffa117 !important;">
        <span class="me-3" style="font-size: 1.5rem;">⚠️</span>
        <div class="small text-dark">
            <strong>Informasi Peminjaman & Denda:</strong><br>
            • Maksimal pinjam 1 buku untuk judul yang sama.<br>
            • Batas waktu pengembalian adalah <strong>7 hari</strong>.<br>
            • Terlambat mengembalikan dikenakan denda <strong>Rp 1.000 / hari</strong>.
        </div>
    </div>

    <div class="row g-3">
        <?php if (mysqli_num_rows($result) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-3 text-center">
                            <div class="mb-3" style="color: #4e73df; font-size: 2rem;">
                                <i class="fas fa-book"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 text-truncate"><?= $row['judul']; ?></h6>
                            <p class="text-muted mb-2 small"><?= $row['pengarang']; ?></p>
                            
                            <div class="mb-3">
                                <span class="badge <?= $row['stok'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> rounded-pill">
                                    Stok: <?= $row['stok']; ?>
                                </span>
                            </div>

                            <?php if (in_array($row['id'], $buku_terpinjam)) : ?>
                                <button class="btn btn-warning btn-sm w-100 rounded-pill disabled" style="font-size: 0.8rem; color: #856404;">
                                    <i class="fas fa-clock"></i> Sedang Dipinjam
                                </button>
                            <?php elseif ($row['stok'] <= 0) : ?>
                                <button class="btn btn-danger btn-sm w-100 rounded-pill disabled" style="font-size: 0.8rem;">Stok Habis</button>
                            <?php else : ?>
                                <a href="proses_pinjam.php?id=<?= $row['id']; ?>" 
                                   onclick="return confirm('Pinjam buku ini?')"
                                   class="btn btn-primary btn-sm w-100 rounded-pill shadow-sm" style="font-size: 0.8rem;">
                                    Pinjam Sekarang
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Buku tidak ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .bg-success-subtle { background-color: #e8f5e9 !important; }
    .bg-danger-subtle { background-color: #ffebee !important; }
    .text-truncate { display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>

<?php include 'layout/footer.php'; ?>