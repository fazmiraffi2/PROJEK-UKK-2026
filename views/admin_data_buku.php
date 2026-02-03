<?php 
session_start();
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil data buku
$query = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");

include 'layout/header.php'; 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .card-table { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .search-box { border-radius: 12px; border: 1px solid #eee; padding: 10px 20px; background: #f8f9fc; width: 300px; transition: 0.3s; }
    .search-box:focus { background: #fff; border-color: #4e73df; box-shadow: none; outline: none; }
    .table thead th { background-color: #f8f9fc; color: #333; font-weight: 700; border: none; padding: 15px; }
    .badge-stok { padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 11px; border: none; min-width: 85px; }
    .btn-edit { background-color: #ffc107; color: #fff; border-radius: 8px; padding: 6px 10px; transition: 0.2s; }
    .btn-delete { background-color: #dc3545; color: #fff; border-radius: 8px; padding: 6px 10px; transition: 0.2s; }
    .btn-edit:hover, .btn-delete:hover { transform: scale(1.1); color: #fff; }
</style>

<div class="container-fluid p-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 animate__animated animate__fadeIn">
        <h3 class="fw-bold text-dark m-0">Manajemen Data Buku</h3>
        <div class="d-flex gap-3">
            <input type="text" id="searchInput" class="search-box" placeholder="🔍 Cari judul atau pengarang...">
            <a href="admin_tambah_buku.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus me-2"></i> Tambah Buku Baru
            </a>
        </div>
    </div>

    <div class="card card-table animate__animated animate__fadeInUp">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="bookTable">
                    <thead>
                        <tr>
                            <th class="ps-4" width="5%">No</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center" width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)) : 
                            // Logika badge warna sesuai stok
                            $is_available = ($row['stok'] > 0);
                            $badge_color = $is_available ? 'bg-success' : 'bg-danger';
                            $status_text = $row['stok'] . ($is_available ? " Tersedia" : " Habis");
                        ?>
                        <tr>
                            <td class="ps-4 text-muted"><?= $no++; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['judul']); ?></div>
                            </td>
                            <td class="text-muted"><?= htmlspecialchars($row['pengarang']); ?></td>
                            <td class="text-center">
                                <span class="badge badge-stok <?= $badge_color ?> shadow-sm">
                                    <?= $status_text ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="admin_tambah_buku.php?id=<?= $row['id']; ?>" class="btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="proses_hapus_buku.php?id=<?= $row['id']; ?>" class="btn-delete" 
                                       onclick="return confirm('Hapus buku ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#bookTable tbody tr');
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include 'layout/footer.php'; ?>