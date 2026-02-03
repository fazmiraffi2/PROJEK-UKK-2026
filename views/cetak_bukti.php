<?php
session_start();
include '../config/database.php';

// Proteksi akses: Harus login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Ambil ID transaksi dari URL
if (!isset($_GET['id'])) {
    echo "ID Transaksi tidak ditemukan.";
    exit;
}

$id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data lengkap transaksi, buku, dan nama user
$query = mysqli_query($conn, "SELECT t.*, b.judul, b.pengarang, u.username 
                              FROM transaksi t 
                              JOIN buku b ON t.buku_id = b.id 
                              JOIN users u ON t.user_id = u.id 
                              WHERE t.id = '$id_transaksi'");

$data = mysqli_fetch_assoc($query);

// Jika data tidak ada atau bukan milik user yang login (kecuali admin)
if (!$data || ($data['user_id'] !== $_SESSION['user_id'] && $_SESSION['role'] !== 'admin')) {
    echo "Akses ditolak atau data tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti_Kembali_<?= $id_transaksi ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .receipt-container { max-width: 600px; margin: 40px auto; background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; }
        .receipt-header { border-bottom: 2px dashed #eee; margin-bottom: 30px; padding-bottom: 20px; }
        .status-stamp { position: absolute; top: 40px; right: 40px; transform: rotate(15deg); border: 3px solid #198754; color: #198754; padding: 5px 15px; font-weight: bold; border-radius: 8px; opacity: 0.7; }
        .info-label { color: #6c757d; font-size: 0.9rem; }
        .info-value { font-weight: 600; color: #212529; }
        .footer-note { font-size: 0.8rem; color: #adb5bd; margin-top: 40px; }
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .receipt-container { box-shadow: none; margin: 0; max-width: 100%; border: none; }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="status-stamp">LUNAS / KEMBALI</div>

    <div class="receipt-header text-center">
        <h4 class="fw-bold text-primary mb-1"><i class="fas fa-university me-2"></i>E-LIBRARY SYSTEM</h4>
        <p class="text-muted small mb-0">Bukti Resmi Pengembalian Buku</p>
    </div>

    <div class="row g-3">
        <div class="col-6">
            <div class="info-label">No. Transaksi</div>
            <div class="info-value">#TRX-<?= str_pad($data['id'], 5, '0', STR_PAD_LEFT) ?></div>
        </div>
        <div class="col-6 text-end">
            <div class="info-label">Nama Siswa</div>
            <div class="info-value"><?= htmlspecialchars($data['username']) ?></div>
        </div>

        <div class="col-12 my-4">
            <div class="p-3 bg-light rounded-3">
                <div class="info-label">Judul Buku</div>
                <div class="info-value fs-5"><?= htmlspecialchars($data['judul']) ?></div>
                <div class="small text-muted"><?= htmlspecialchars($data['pengarang']) ?></div>
            </div>
        </div>

        <div class="col-6">
            <div class="info-label text-success">Tanggal Pinjam</div>
            <div class="info-value"><?= date('d F Y', strtotime($data['tanggal_pinjam'])) ?></div>
        </div>
        <div class="col-6 text-end">
            <div class="info-label text-danger">Batas Kembali</div>
            <div class="info-value"><?= date('d F Y', strtotime($data['tgl_kembali'])) ?></div>
        </div>

        <div class="col-12 border-top pt-3 mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold">Total Denda Dibayar:</span>
                <span class="fs-4 fw-bold text-danger">Rp <?= number_format($data['denda'], 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <div class="footer-note text-center">
        <p>Terima kasih telah mengembalikan buku tepat waktu.<br>Simpan bukti ini sebagai referensi jika diperlukan.</p>
        <div class="small">Dicetak pada: <?= date('d/m/Y H:i:s') ?></div>
    </div>

    <div class="no-print mt-5 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary w-100 rounded-pill py-2">
            <i class="fas fa-print me-2"></i>Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary w-100 rounded-pill py-2">
            Tutup Halaman
        </button>
    </div>
</div>

<script>
    // Memunculkan dialog print secara otomatis saat halaman dimuat
    window.onload = function() {
        // window.print(); 
    };
</script>

</body>
</html>