<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Perpus Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root { 
            --sidebar-width: 260px; 
            --primary-color: #4e73df; 
            --secondary-color: #224abe; 
            --topbar-height: 4.5rem;
        }

        /* 1. Loading Screen Style */
        #loader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: #fff; z-index: 9999; display: flex; align-items: center; justify-content: center;
            transition: opacity 0.5s ease;
        }

        body { 
            background-color: #f0f2f5; 
            font-family: 'Nunito', sans-serif; 
            overflow-x: hidden; 
        }

        #wrapper { display: flex; width: 100vw; }

        /* 2. SIDEBAR LOCKED (FIXED) */
        #sidebar-wrapper {
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1060; /* Dinaikkan agar di atas topbar saat mobile */
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            overflow-y: auto; 
        }

        /* 3. CONTENT WRAPPER */
        #page-content-wrapper {
            width: 100%;
            min-width: 0;
            margin-left: var(--sidebar-width);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* 4. LOGIKA TOGGLE (BUKA/TUTUP) */
        body.toggled #sidebar-wrapper {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        body.toggled #page-content-wrapper {
            margin-left: 0;
        }

        .sidebar-heading { 
            padding: 2.5rem 1rem; text-align: center; color: white; 
            font-weight: 800; font-size: 1.5rem; letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .nav-link { 
            color: rgba(255,255,255,.8) !important; padding: 1.1rem 1.5rem !important; 
            margin: 0.2rem 1rem; border-radius: 12px; transition: all 0.3s ease;
            display: flex; align-items: center; text-decoration: none;
        }

        .nav-link:hover, .nav-link.active-menu { 
            color: #fff !important; background: rgba(255,255,255,0.15); 
            transform: translateX(8px);
        }

        .topbar { 
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);
            height: var(--topbar-height); display: flex; align-items: center; 
            padding: 0 2rem; box-shadow: 0 2px 15px rgba(0,0,0,0.05); 
            position: sticky; top: 0; z-index: 1000;
        }

        /* Animasi Card Hover untuk Siswa */
        .animate-card { transition: all 0.3s ease; border: none; border-radius: 15px; }
        .animate-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

        @media (max-width: 768px) {
            #sidebar-wrapper { margin-left: calc(-1 * var(--sidebar-width)); }
            #page-content-wrapper { margin-left: 0; }
            body.toggled #sidebar-wrapper { margin-left: 0; }
            body.toggled { overflow: hidden; } /* Mencegah scroll saat menu buka di hp */
        }
    </style>
</head>
<body>
    <div id="loader">
        <div class="spinner-border text-primary" role="status"></div>
    </div>

    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    
    <div id="wrapper">
        <div id="sidebar-wrapper" class="animate__animated animate__fadeInLeft">
            <div class="sidebar-heading">
                <i class="fas fa-book-open-reader me-2"></i>E-PERPUS
            </div>
            
            <div class="list-group list-group-flush mt-2">
                <a href="<?= ($_SESSION['role'] == 'admin') ? 'admin_dashboard.php' : 'home.php' ?>" 
                   class="nav-link <?= ($current_page == 'admin_dashboard.php' || $current_page == 'home.php') ? 'active-menu' : '' ?>">
                    <i class="fas fa-chart-pie me-3"></i> Dashboard
                </a>
                
                <?php if ($_SESSION['role'] == 'admin') : ?>
                    <small class="px-4 pt-4 pb-2 text-white-50 fw-bold text-uppercase d-block" style="font-size: 0.7rem;">Data Master</small>
                    <a href="admin_data_buku.php" class="nav-link <?= ($current_page == 'admin_data_buku.php') ? 'active-menu' : '' ?>">
                        <i class="fas fa-book-bookmark me-3"></i> Koleksi Buku
                    </a>
                    <a href="admin_kelola_anggota.php" class="nav-link <?= ($current_page == 'admin_kelola_anggota.php') ? 'active-menu' : '' ?>">
                        <i class="fas fa-user-group me-3"></i> Anggota
                    </a>
                    <small class="px-4 pt-4 pb-2 text-white-50 fw-bold text-uppercase d-block" style="font-size: 0.7rem;">Sirkulasi</small>
                    <a href="admin_pengembalian.php" class="nav-link <?= ($current_page == 'admin_pengembalian.php') ? 'active-menu' : '' ?>">
                        <i class="fas fa-rotate-left me-3"></i> Pengembalian
                    </a>
                    <a href="admin_transaksi.php" class="nav-link <?= ($current_page == 'admin_transaksi.php') ? 'active-menu' : '' ?>">
                        <i class="fas fa-clock-rotate-left me-3"></i> Riwayat
                    </a>
                <?php else : ?>
                    <small class="px-4 pt-4 pb-2 text-white-50 fw-bold text-uppercase d-block" style="font-size: 0.7rem;">Menu Utama</small>
                    <a href="siswa_pinjam.php" class="nav-link <?= ($current_page == 'siswa_pinjam.php') ? 'active-menu' : '' ?>">
                        <i class="fas fa-magnifying-glass me-3"></i> Cari Buku
                    </a>
                    <a href="siswa_riwayat.php" class="nav-link <?= ($current_page == 'siswa_riwayat.php') ? 'active-menu' : '' ?>">
                        <i class="fas fa-receipt me-3"></i> Pinjaman Saya
                    </a>
                <?php endif; ?>
                
                <div class="mt-5 px-3">
                    <a href="../logout.php" class="btn btn-danger w-100 rounded-3 shadow-sm py-2" onclick="return confirm('Keluar dari sistem?')">
                        <i class="fas fa-power-off me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="topbar justify-content-between animate__animated animate__fadeInDown">
                <button class="btn btn-light shadow-sm rounded-circle" id="sidebarToggle" type="button">
                    <i class="fas fa-bars"></i>
                </button>
                
                <h5 class="m-0 text-dark fw-bold d-none d-md-block">E-Library Management System</h5>
                
                <div class="d-flex align-items-center">
                    <div class="text-end me-3">
                        <span class="d-block text-dark fw-bold small"><?= $_SESSION['username']; ?></span>
                        <span class="badge bg-primary-subtle text-primary border-0 rounded-pill" style="font-size: 0.6rem;">ONLINE</span>
                    </div>
                    <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=4e73df&color=fff&bold=true" width="40" height="40">
                </div>
            </nav>
            
            <div class="container-fluid px-4 py-4 animate__animated animate__fadeInUp animate__delay-1s">