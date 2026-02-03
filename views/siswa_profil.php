<?php 
session_start();
include '../config/database.php';

// Proteksi halaman siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data profil terbaru dari database
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data  = mysqli_fetch_assoc($query_user);

// Ambil statistik jumlah buku yang sedang dipinjam
$q_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE user_id = '$user_id' AND status = 'pinjam'");
$count_pinjam = mysqli_fetch_assoc($q_pinjam)['total'];

include 'layout/header.php'; 
?>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header border-0 p-4 text-center text-white" 
                     style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                    <div class="mb-3 position-relative">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_data['nama_lengkap']) ?>&background=fff&color=4e73df&size=100&bold=true" 
                             class="rounded-circle shadow border border-3 border-white" width="90" alt="Avatar">
                        <span class="position-absolute bottom-0 badge rounded-pill bg-success border border-2 border-white" style="margin-left: -15px; padding: 5px 10px;">
                            <small style="font-size: 0.6rem;">ONLINE</small>
                        </span>
                    </div>
                    <h4 class="fw-bold mb-1"><?= $user_data['nama_lengkap']; ?></h4>
                    <p class="small opacity-75 mb-0">
                        <i class="fas fa-id-card me-1"></i> NISN / Username: <?= $user_data['username']; ?>
                    </p>
                </div>

                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Informasi Akun</h6>
                    
                    <div class="mb-3">
                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Nama Lengkap</label>
                        <div class="p-2 bg-light rounded-3">
                            <span class="text-dark"><?= $user_data['nama_lengkap']; ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Kelas & Jurusan</label>
                        <div class="p-2 bg-light rounded-3">
                            <span class="text-dark"><?= $user_data['kelas']; ?></span>
                        </div>
                    </div>

                    <div class="row g-2 mb-4 text-center">
                        <div class="col-6">
                            <div class="p-2 border rounded-3 bg-white">
                                <h6 class="mb-0 fw-bold text-primary"><?= $count_pinjam; ?></h6>
                                <small class="text-muted" style="font-size: 0.7rem;">Buku Dipinjam</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded-3 bg-white">
                                <h6 class="mb-0 fw-bold text-success">Siswa Aktif</h6>
                                <small class="text-muted" style="font-size: 0.7rem;">Status Peran</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <a href="home.php" class="btn btn-outline-secondary rounded-pill py-2 shadow-sm">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 py-3 text-center border-top">
                    <small class="text-muted">ID PENGGUNA: <strong>USR-<?= str_pad($user_data['id'], 4, '0', STR_PAD_LEFT); ?></strong></small>
                </div>
            </div>

            <div class="alert alert-info border-0 rounded-4 shadow-sm mt-3 p-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle fs-4 me-3 text-primary"></i>
                    <small class="text-dark">Data di atas dikelola oleh Admin. Jika terdapat kesalahan penulisan nama atau kelas, harap hubungi admin perpustakaan.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>