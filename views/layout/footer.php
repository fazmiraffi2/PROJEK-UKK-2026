</div> </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    /**
     * 1. LOGIKA LOADER
     */
    window.addEventListener('load', function() {
        const loader = document.getElementById('loader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => { loader.style.display = 'none'; }, 500);
        }
    });

    /**
     * 2. LOGIKA TOGGLE SIDEBAR (HAMBURGER MENU)
     * Perbaikan: Menggunakan penargetan body class secara langsung
     */
    document.addEventListener('DOMContentLoaded', () => {
        const sidebarToggle = document.querySelector('#sidebarToggle');
        const bodyElement = document.body;
        
        if (sidebarToggle) {
            // Sinkronisasi status awal dari localStorage
            if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
                bodyElement.classList.add('toggled');
            }

            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                
                // Eksekusi Toggle
                bodyElement.classList.toggle('toggled');
                
                // Simpan status terbaru agar tidak reset saat refresh halaman
                const isToggled = bodyElement.classList.contains('toggled');
                localStorage.setItem('sb|sidebar-toggle', isToggled);
            });
        }
    });

    /**
     * 3. NOTIFIKASI REAL-TIME (KHUSUS ADMIN)
     */
    function cekPeminjamanBaru() {
        fetch('../cek_notifikasi_baru.php') 
            .then(response => response.json())
            .then(data => {
                if (data && data.id) {
                    let lastId = sessionStorage.getItem('last_notif_id');
                    if (lastId != data.id) {
                        Swal.fire({
                            title: 'Peminjaman Baru!',
                            text: `ID: ${data.id} oleh ${data.nama_user || 'Siswa'}`,
                            icon: 'info',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true
                        });
                        sessionStorage.setItem('last_notif_id', data.id);
                    }
                }
            })
            .catch(err => console.warn('Cek notifikasi dilewati.'));
    }

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
        setInterval(cekPeminjamanBaru, 10000); 
        cekPeminjamanBaru();
    <?php endif; ?>
</script>

</body>
</html>