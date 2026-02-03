<?php 
session_start();
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Mengambil data ringkasan untuk statistik
$buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
$siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'"));
$pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi WHERE status='pinjam'"));
$denda_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) as total FROM transaksi"));
$total_denda = $denda_res['total'] ?? 0;

include 'layout/header.php'; 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root {
        --glass: rgba(255, 255, 255, 0.2);
        --glass-border: rgba(255, 255, 255, 0.3);
    }
    .stats-card {
        border: none;
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        position: relative;
    }
    .stats-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .stats-icon {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 5rem;
        opacity: 0.15;
        transform: rotate(-15deg);
    }
    .quick-action {
        border-radius: 15px;
        transition: 0.3s;
        border: 1px solid #eee;
    }
    .quick-action:hover {
        background: #f8f9fa;
        border-color: #4e73df;
    }
</style>

<div class="container-fluid p-4">
    <div class="mb-4 animate__animated animate__fadeInDown">
        <h3 class="fw-bold text-dark">Dashboard Admin 🚀</h3>
        <p class="text-muted">Selamat datang kembali, <strong><?= $_SESSION['username']; ?></strong>. Pantau statistik perpustakaan Anda hari ini.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3 animate__animated animate__zoomIn" style="animation-delay: 0.1s;">
            <div class="card stats-card shadow-sm bg-primary text-white h-100">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small fw-bold">Total Koleksi Buku</h6>
                    <h2 class="fw-bold mb-0"><?= $buku; ?></h2>
                    <i class="fas fa-book stats-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate__animated animate__zoomIn" style="animation-delay: 0.2s;">
            <div class="card stats-card shadow-sm bg-success text-white h-100">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small fw-bold">Siswa Terdaftar</h6>
                    <h2 class="fw-bold mb-0"><?= $siswa; ?></h2>
                    <i class="fas fa-users stats-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate__animated animate__zoomIn" style="animation-delay: 0.3s;">
            <div class="card stats-card shadow-sm bg-warning text-white h-100">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small fw-bold">Buku Sedang Dipinjam</h6>
                    <h2 class="fw-bold mb-0"><?= $pinjam; ?></h2>
                    <i class="fas fa-hand-holding stats-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate__animated animate__zoomIn" style="animation-delay: 0.4s;">
            <div class="card stats-card shadow-sm bg-danger text-white h-100">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small fw-bold">Total Kas Denda</h6>
                    <h2 class="fw-bold mb-0">Rp <?= number_format($total_denda, 0, ',', '.'); ?></h2>
                    <i class="fas fa-wallet stats-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8 animate__animated animate__fadeInLeft">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4">Aksi Cepat 🔥</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="buku_tambah.php" class="text-decoration-none">
                            <div class="quick-action p-4 text-center">
                                <i class="fas fa-plus-circle text-primary mb-2 fs-3"></i>
                                <div class="fw-bold text-dark">Tambah Buku</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="admin_transaksi.php" class="text-decoration-none">
                            <div class="quick-action p-4 text-center">
                                <i class="fas fa-exchange-alt text-success mb-2 fs-3"></i>
                                <div class="fw-bold text-dark">Kelola Pinjaman</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="admin_cetak_laporan.php" class="text-decoration-none">
                            <div class="quick-action p-4 text-center">
                                <i class="fas fa-file-pdf text-danger mb-2 fs-3"></i>
                                <div class="fw-bold text-dark">Cetak Laporan</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 animate__animated animate__fadeInRight">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px; background: #f8f9fc;">
                <h5 class="fw-bold mb-4">Status Sistem ⚙️</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3"></i>
                        <span>Koneksi Database: <strong>OK</strong></span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-clock text-primary me-3"></i>
                        <span>Waktu Server: <strong><?= date('H:i'); ?> WIB</strong></span>
                    </li>
                    <li class="d-flex align-items-center">
                        <i class="fas fa-shield-alt text-warning me-3"></i>
                        <span>Level Akses: <strong>Administrator</strong></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>