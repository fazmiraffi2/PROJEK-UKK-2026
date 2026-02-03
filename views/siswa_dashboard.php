<?php 
session_start();
include '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- AMBIL DATA PROFIL LENGKAP SISWA DARI DATABASE ---
$query_user = mysqli_query($conn, "SELECT nama_lengkap, kelas FROM users WHERE id = '$user_id'");
$user_data  = mysqli_fetch_assoc($query_user);

// Ambil statistik transaksi
$q_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE user_id = '$user_id' AND status = 'pinjam'");
$count_pinjam = mysqli_fetch_assoc($q_pinjam)['total'];

$q_denda = mysqli_query($conn, "SELECT SUM(denda) as total FROM transaksi WHERE user_id = '$user_id'");
$total_denda = mysqli_fetch_assoc($q_denda)['total'] ?? 0;

$q_selesai = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE user_id = '$user_id' AND status = 'selesai'");
$count_selesai = mysqli_fetch_assoc($q_selesai)['total'];

include 'layout/header.php'; 
?>

<div class="container-fluid p-4">
    <div class="mb-4 bg-white p-4 shadow-sm animate__animated animate__fadeInDown" style="border-radius: 20px; border-left: 5px solid #4e73df;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold text-dark mb-0">Halo, <?= $user_data['nama_lengkap'] ?: 'Siswa'; ?>! 👋</h3>
                <p class="text-primary fw-bold mb-2">
                    <i class="fas fa-graduation-cap me-2"></i>Kelas: <?= $user_data['kelas'] ?: '-'; ?>
                </p>
                <p class="text-muted mb-0 small">Selamat datang kembali di E-Perpus. Apa yang ingin Anda baca hari ini?</p>
            </div>
            <div class="col-md-4 text-md-end d-none d-md-block">
                 <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_data['nama_lengkap']) ?>&background=4e73df&color=fff" class="rounded-circle shadow-sm" width="60" alt="Profile">
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px; background: linear-gradient(45deg, #4e73df, #224abe);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">Buku Dipinjam</h6>
                            <h2 class="fw-bold mb-0"><?= $count_pinjam; ?></h2>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-book-reader"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px; background: linear-gradient(45deg, #1cc88a, #13855c);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">Buku Pernah Dibaca</h6>
                            <h2 class="fw-bold mb-0"><?= $count_selesai; ?></h2>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-history"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px; background: linear-gradient(45deg, #e74a3b, #be2617);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-75">Total Denda</h6>
                            <h2 class="fw-bold mb-0">Rp <?= number_format($total_denda, 0, ',', '.'); ?></h2>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-wallet"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4">Akses Cepat</h5>
                <div class="row g-3">
                    <div class="col-6">
                        <a href="siswa_pinjam.php" class="btn btn-light w-100 py-3 rounded-4 text-start shadow-sm border-0">
                            <i class="fas fa-search text-primary me-2"></i> Cari Buku
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="siswa_riwayat.php" class="btn btn-light w-100 py-3 rounded-4 text-start shadow-sm border-0">
                            <i class="fas fa-list text-success me-2"></i> Riwayat Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px;">
                <i class="fas fa-shield-alt text-primary fs-1 mb-3"></i>
                <h6 class="fw-bold">Keamanan Akun</h6>
                <p class="text-muted small">Pastikan data Anda aman. Jangan lupa untuk logout setelah selesai.</p>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-4">Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>