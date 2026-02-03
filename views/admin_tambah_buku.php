<?php 
session_start();
// Pastikan path ke database.php benar (sesuaikan jika folder Anda berbeda)
include '../config/database.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// LOGIKA EDIT: Cek apakah ada ID di URL
$edit_data = null;
if (isset($_GET['id'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['id']);
    $query_edit = mysqli_query($conn, "SELECT * FROM buku WHERE id = '$id_edit'");
    if ($query_edit) {
        $edit_data = mysqli_fetch_assoc($query_edit);
    }
}

// Ambil data buku untuk katalog
$query_buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");

// Panggil Header
include 'layout/header.php'; 
?>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow border-0 p-4 mb-4" style="border-radius: 20px;">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary text-white rounded-circle p-2 me-3">
                    <i class="fas <?= $edit_data ? 'fa-pen' : 'fa-plus' ?> fa-sm"></i>
                </div>
                <h5 class="fw-bold m-0"><?= $edit_data ? 'Edit Koleksi' : 'Tambah Koleksi' ?></h5>
            </div>
            
            <form action="<?= $edit_data ? 'proses_edit_buku.php' : 'proses_tambah_buku.php' ?>" method="POST">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="small fw-bold text-muted">JUDUL BUKU</label>
                    <input type="text" name="judul" class="form-control border-0 shadow-sm" 
                           style="background:#f8f9fc; border-radius:10px;" 
                           value="<?= $edit_data ? htmlspecialchars($edit_data['judul']) : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted">PENGARANG</label>
                    <input type="text" name="pengarang" class="form-control border-0 shadow-sm" 
                           style="background:#f8f9fc; border-radius:10px;" 
                           value="<?= $edit_data ? htmlspecialchars($edit_data['pengarang']) : '' ?>" required>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted">STOK TERSEDIA</label>
                    <input type="number" name="stok" class="form-control border-0 shadow-sm" 
                           style="background:#f8f9fc; border-radius:10px;" 
                           value="<?= $edit_data ? $edit_data['stok'] : '0' ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow">
                    <i class="fas fa-save me-2"></i> <?= $edit_data ? 'Perbarui Data' : 'Simpan Koleksi' ?>
                </button>
                
                <?php if($edit_data): ?>
                    <a href="admin_tambah_buku.php" class="btn btn-light w-100 mt-2 rounded-pill text-muted small border">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow border-0 p-4" style="border-radius: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Katalog Buku Saat Ini 📚</h5>
                <span class="badge bg-primary rounded-pill"><?= mysqli_num_rows($query_buku); ?> Judul</span>
            </div>
            
            <div class="row g-3">
                <?php if(mysqli_num_rows($query_buku) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query_buku)) : ?>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 d-flex align-items-center bg-white animate-card">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark text-truncate" style="max-width: 180px;"><?= $row['judul']; ?></div>
                                <small class="text-muted d-block mb-1"><?= $row['pengarang']; ?></small>
                                <span class="badge <?= $row['stok'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border-0">
                                    Stok: <?= $row['stok']; ?>
                                </span>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="admin_tambah_buku.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-light text-primary rounded-circle shadow-sm">
                                    <i class="fas fa-edit p-1"></i>
                                </a>
                                <a href="proses_hapus_buku.php?id=<?= $row['id']; ?>" 
                                   class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    <i class="fas fa-trash p-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                        <p class="text-muted">Belum ada koleksi buku.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
// Panggil Footer
include 'layout/footer.php'; 
?>