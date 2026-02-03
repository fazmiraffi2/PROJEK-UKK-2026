<?php 
session_start();
// Pastikan path ke database benar
include '../config/database.php';

// Proteksi Admin agar user biasa tidak bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil data siswa untuk tabel di sebelah kanan
$query_siswa = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa' ORDER BY id DESC");

// Sertakan Header (Layout pembuka sudah ada di sini)
include 'layout/header.php'; 
?>

<div class="row">
    <div class="col-md-4 animate__animated animate__fadeInLeft">
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-success text-white rounded-circle p-2 me-3">
                    <i class="fas fa-user-plus fa-sm"></i>
                </div>
                <h5 class="fw-bold m-0">Registrasi Anggota</h5>
            </div>

            <form action="proses_tambah_anggota.php" method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-muted">USERNAME SISWA</label>
                    <input type="text" name="username" class="form-control border-0 shadow-sm" 
                           style="background:#f8f9fc; border-radius:10px;" placeholder="Masukkan username..." required>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted">PASSWORD</label>
                    <input type="password" name="password" class="form-control border-0 shadow-sm" 
                           style="background:#f8f9fc; border-radius:10px;" placeholder="Minimal 6 karakter..." required>
                </div>
                <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow-sm">
                    <i class="fas fa-check-circle me-2"></i> Daftarkan Siswa
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8 animate__animated animate__fadeInRight">
        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">Siswa Terdaftar Baru-baru Ini</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8f9fc;">
                            <tr>
                                <th class="px-4 py-3 border-0">Username</th>
                                <th class="border-0">Role</th>
                                <th class="text-center border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($query_siswa) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($query_siswa)) : ?>
                                <tr class="animate__animated animate__fadeInUp">
                                    <td class="px-4 fw-bold text-dark">
                                        <i class="fas fa-user-circle me-2 text-muted"></i>
                                        <?= htmlspecialchars($row['username']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border-0 px-3">
                                            <i class="fas fa-user-graduate me-1"></i> Siswa
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="proses_hapus_anggota.php?id=<?= $row['id']; ?>" 
                                           class="btn btn-sm btn-light text-danger rounded-circle shadow-sm"
                                           onclick="return confirm('Hapus anggota ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">Belum ada siswa terdaftar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Sertakan Footer (Tag penutup dan skrip loader ada di sini)
include 'layout/footer.php'; 
?>