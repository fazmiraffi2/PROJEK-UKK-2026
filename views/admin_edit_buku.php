<?php 
session_start();
include '../config/database.php';

// Proteksi halaman admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil data buku berdasarkan ID dari URL
if (!isset($_GET['id'])) {
    header("Location: admin_data_buku.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='admin_data_buku.php';</script>";
    exit;
}

include 'layout/header.php'; 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Data Buku</h1>
    <a href="admin_data_buku.php" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Form Perbarui Data</h6>
            </div>
            <div class="card-body">
                <form action="proses_edit_buku.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Buku</label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']); ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penulis / Pengarang</label>
                            <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($data['pengarang'] ?? $data['penulis'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stok Buku</label>
                            <input type="number" name="stok" class="form-control" min="0" value="<?= $data['stok']; ?>" required>
                        </div>
                    </div>

                    <hr>
                    <div class="text-end">
                        <button type="submit" name="update" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>