<?php 
session_start();
// Pastikan file koneksi menggunakan nama yang benar (koneksi.php atau database.php)
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Panggil Header (container-fluid sudah dibuka di sini)
include 'layout/header.php'; 
?>

<style>
    .card-main { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
    .table thead th { background-color: #f8f9fc; color: #4e73df; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; border: none; }
    .avatar-circle { width: 40px; height: 40px; background: linear-gradient(45deg, #4e73df, #224abe); color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3); }
    .btn-action { border-radius: 10px; transition: 0.3s; }
    .badge-siswa { background: #e1f5fe; color: #039be5; border-radius: 8px; padding: 6px 12px; font-weight: 600; font-size: 11px; }
    tr { transition: 0.3s; }
    tr:hover { background-color: #f8f9fc; transform: scale(1.002); }
</style>

<div class="d-sm-flex align-items-center justify-content-between mb-4 animate__animated animate__fadeInDown">
    <div>
        <h3 class="fw-bold text-dark mb-0">Manajemen Data Anggota 👥</h3>
        <p class="text-muted small">Total siswa terdaftar dalam sistem perpustakaan.</p>
    </div>
    <a href="admin_tambah_anggota.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm animate__animated animate__bounceIn">
        <i class="fas fa-user-plus me-2"></i> Tambah Anggota Baru
    </a>
</div>

<div class="card card-main animate__animated animate__fadeInUp">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Anggota Perpustakaan (Siswa)</h6>
        <?php 
            $count_siswa = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'siswa'");
            $total_siswa = mysqli_fetch_assoc($count_siswa)['total'];
        ?>
        <span class="badge bg-primary-subtle text-primary rounded-pill"><?= $total_siswa; ?> Siswa</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-center" width="5%">No</th>
                        <th>Username Siswa</th>
                        <th>Level Akses</th>
                        <th width="15%" class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM users WHERE role = 'siswa' ORDER BY id DESC");
                    
                    if (mysqli_num_rows($query) > 0) :
                        while ($row = mysqli_fetch_assoc($query)) :
                    ?>
                    <tr class="animate__animated animate__fadeIn">
                        <td class="px-4 text-center text-muted"><?= $no++; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle me-3">
                                    <?= strtoupper(substr($row['username'], 0, 1)); ?>
                                </div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['username']); ?></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-siswa text-uppercase">
                                <i class="fas fa-graduation-cap me-1"></i> <?= $row['role']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="proses_hapus_anggota.php?id=<?= $row['id']; ?>" 
                               class="btn btn-light text-danger btn-action px-3" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus [<?= $row['username']; ?>]?')"
                               title="Hapus Anggota">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; else : ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="py-4">
                                <img src="https://illustrations.popsy.co/amber/no-results.svg" alt="Empty" style="width: 150px; opacity: 0.5;">
                                <p class="text-muted mt-3">Belum ada anggota terdaftar di database.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// Panggil Footer (Tag penutup container dan script loader ada di sini)
include 'layout/footer.php'; 
?>