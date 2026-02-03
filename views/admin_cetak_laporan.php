<?php
session_start();
// Tetap panggil koneksi database
include '../config/database.php';

// Proteksi halaman admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

/**
 * LOGIKA FILTER TANGGAL:
 * Menangkap parameter tgl_mulai dan tgl_selesai dari URL (Form Filter)
 */
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';

$tarif_denda_fixed = 1000; 

// Query Dasar: Menggabungkan tabel transaksi, buku, dan users
$sql = "SELECT t.*, b.judul, u.username FROM transaksi t 
        JOIN buku b ON t.buku_id = b.id 
        JOIN users u ON t.user_id = u.id";

// Jika tanggal diisi, tambahkan kondisi filter BETWEEN
if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $sql .= " WHERE t.tanggal_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

$sql .= " ORDER BY t.tanggal_pinjam DESC";
$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil data laporan: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - Periode <?= $tgl_mulai; ?> s/d <?= $tgl_selesai; ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 40px; color: #333; }
        .header-laporan { text-align: center; margin-bottom: 30px; }
        .line { border-bottom: 3px double #000; margin: 10px 0 20px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 12px 8px; text-align: left; font-size: 12px; }
        th { background: #f0f0f0; text-transform: uppercase; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer-info { margin-top: 20px; font-size: 11px; font-style: italic; color: #666; }
        .ttd-container { margin-top: 50px; float: right; text-align: center; width: 200px; }
        
        /* Menyembunyikan elemen saat print */
        @media print { 
            .btn-print { display: none; } 
            body { padding: 0; }
        }
        .btn-print { margin-bottom: 20px; }
        .btn-back { background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 13px; }
        .btn-action { background: #007bff; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-size: 13px; }
    </style>
</head>
<body onload="window.print()"> <div class="btn-print">
        <a href="admin_transaksi.php?tgl_mulai=<?= $tgl_mulai; ?>&tgl_selesai=<?= $tgl_selesai; ?>" class="btn-back">⬅ Kembali</a>
        <button onclick="window.print()" class="btn-action">🖨️ Cetak PDF</button>
    </div>

    <div class="header-laporan">
        <h2 style="margin-bottom: 5px;">LAPORAN PEMINJAMAN BUKU</h2>
        <h3 style="margin-top: 0; font-weight: normal;">E-Perpus Digital Management System</h3>
        <?php if (!empty($tgl_mulai)) : ?>
            <p style="font-weight: bold; margin: 5px 0;">Periode: <?= date('d M Y', strtotime($tgl_mulai)); ?> - <?= date('d M Y', strtotime($tgl_selesai)); ?></p>
        <?php endif; ?>
        <p style="font-size: 13px;">Tanggal Cetak: <?= date('d F Y'); ?> | Petugas: <?= $_SESSION['username']; ?></p>
    </div>
    
    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="20%">Nama Siswa</th>
                <th width="30%">Judul Buku</th>
                <th class="text-center" width="15%">Tgl Pinjam</th>
                <th class="text-center" width="15%">Status</th>
                <th class="text-right" width="15%">Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_pendapatan = 0;
            
            if (mysqli_num_rows($query) > 0) :
                while ($row = mysqli_fetch_assoc($query)) : 
                    $denda_item = isset($row['denda']) ? (int)$row['denda'] : 0;
                    $total_pendapatan += $denda_item;
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                    <td class="text-center">
                        <span style="font-weight: bold; color: <?= ($row['status'] == 'pinjam') ? '#e67e22' : '#27ae60'; ?>;">
                            <?= strtoupper($row['status']); ?>
                        </span>
                    </td>
                    <td class="text-right">Rp <?= number_format($denda_item, 0, ',', '.'); ?></td>
                </tr>
            <?php 
                endwhile; 
            else :
            ?>
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">Tidak ada data ditemukan untuk rentang tanggal tersebut.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="5" class="text-right">TOTAL PENDAPATAN DENDA :</td>
                <td class="text-right">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer-info">
        <p>* Laporan difilter berdasarkan tanggal peminjaman buku.</p>
    </div>

    <div class="ttd-container">
        <p>Bandung, <?= date('d F Y'); ?></p>
        <p>Petugas Perpustakaan,</p>
        <br><br><br>
        <p><strong>( <?= $_SESSION['username']; ?> )</strong></p>
    </div>

</body>
</html>