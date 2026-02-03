<?php
session_start();
include '../config/database.php';

// Proteksi halaman
if ($_SESSION['role'] !== 'admin') { header("Location: ../index.php"); exit; }

// Ambil data anggota (siswa) saja
$query = "SELECT id, username FROM users WHERE role = 'siswa' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Anggota - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { height: 100vh; background: #212529; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 250px; padding: 20px; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-3">
    <h4>Lib-Admin</h4>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="admin_dashboard.php" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
        <li><a href="admin_buku.php" class="nav-link text-white"><i class="bi bi-book me-2"></i> Kelola Buku</a></li>
        <li><a href="admin_anggota.php" class="nav-link active"><i class="bi bi-people me-2"></i> Kelola Anggota</a></li>
        <li><a href="admin_transaksi.php" class="nav-link text-white"><i class="bi bi-arrow-left-right me-2"></i> Transaksi</a></li>
    </ul>
    <hr>
    <a href="../logout.php" class="btn btn-danger w-100">Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Anggota (Siswa)</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID Anggota</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?= $row['id']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td><span class="badge bg-info text-dark">Siswa</span></td>
                        <td>
                            <a href="hapus_anggota.php?id=<?= $row['id']; ?>" 
                               class="btn btn-outline-danger btn-sm" 
                               onclick="return confirm('Hapus anggota ini?')">
                               <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>