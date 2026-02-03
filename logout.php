<?php
session_start();

// Menghapus semua data session
session_unset();

// Menghancurkan session yang sedang berjalan
session_destroy();

// Mengarahkan kembali ke halaman login dengan pesan sukses
echo "<script>
    alert('Anda telah berhasil keluar.');
    window.location.href = 'index.php';
</script>";
exit;
?>