<?php 
session_start();
// Karena file ada di folder 'views/', maka keluar 1 tingkat ke 'config/'
include '../config/database.php'; 

// Proteksi halaman: Pastikan hanya siswa yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data profil terbaru dari database
$query_user = mysqli_query($conn, "SELECT nama_lengkap, kelas FROM users WHERE id = '$user_id'");
$user_data  = mysqli_fetch_assoc($query_user);

// Hitung jumlah buku yang sedang dipinjam
$q_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE user_id = '$user_id' AND status = 'pinjam'");
$count_pinjam = mysqli_fetch_assoc($q_pinjam)['total'];

// Panggil header (asumsi file header ada di views/layout/header.php)
include 'layout/header.php'; 
?>

<div class="container-fluid animate__animated animate__fadeIn">
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-banner p-5 shadow-sm rounded-4 text-white position-relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none;">
                <div class="position-relative z-index-1">
                    <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold">
                        <i class="fas fa-graduation-cap me-1"></i> <?= $user_data['kelas']; ?>
                    </span>
                    <h1 class="display-5 fw-bold mb-1">Halo, <?= $user_data['nama_lengkap']; ?>! 👋</h1>
                    <p class="lead mb-0 opacity-75">Selamat datang kembali di sistem perpustakaan digital.</p>
                </div>
                <i class="fas fa-book-reader position-absolute opacity-25" 
                   style="font-size: 12rem; right: -20px; bottom: -30px; transform: rotate(-15deg);"></i>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box bg-primary-light text-primary rounded-3 p-3 me-3">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-uppercase text-muted small fw-bold mb-0">Status Akun</h6>
                            <h4 class="fw-bold mb-0 text-dark">Siswa Aktif</h4>
                        </div>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <a href="siswa_pinjam.php" class="text-decoration-none h-100 d-block">
                <div class="card h-100 border-0 shadow-sm rounded-4 transition-hover text-white" 
                     style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Cari Buku</h5>
                            <p class="small mb-0 opacity-75">Lihat Koleksi Tersedia</p>
                        </div>
                        <i class="fas fa-search fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="siswa_riwayat.php" class="text-decoration-none h-100 d-block">
                <div class="card h-100 border-0 shadow-sm rounded-4 transition-hover text-white" 
                     style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Pinjaman Saya</h5>
                            <p class="small mb-0 opacity-75"><?= $count_pinjam; ?> Buku Sedang Dipinjam</p>
                        </div>
                        <i class="fas fa-book-bookmark fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Perpustakaan</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="alert alert-primary border-0 rounded-3 mb-0">
                        <p class="mb-0">
                            <strong>Tips Literasi:</strong> Membaca buku minimal 15 menit sehari dapat membuka wawasan baru. 
                            Jangan lupa untuk mengembalikan buku tepat waktu agar teman lain bisa meminjamnya juga!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-light { background-color: rgba(78, 115, 223, 0.1); }
    .transition-hover { transition: all 0.3s ease; }
    .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .z-index-1 { position: relative; z-index: 1; }
    .welcome-banner::before {
        content: ""; position: absolute; top: -50px; left: -50px;
        width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;
    }
</style>

<?php 
// Panggil footer (asumsi file footer ada di views/layout/footer.php)
include 'layout/footer.php'; 
?>