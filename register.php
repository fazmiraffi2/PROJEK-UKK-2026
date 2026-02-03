<?php
session_start();
include 'config/database.php';

if (isset($_POST['register'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $kelas        = mysqli_real_escape_string($conn, $_POST['kelas']); 
    $password     = $_POST['password']; 
    $role         = 'siswa'; 

    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah ada! Gunakan nama lain.'); window.location='register.php';</script>";
    } else {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, password, nama_lengkap, kelas, role) 
                  VALUES ('$username', '$password_hashed', '$nama_lengkap', '$kelas', '$role')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Berhasil Daftar! Silakan Login.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal mendaftar: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | E-Perpus Digital Access</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body, html {
            height: 100%; margin: 0; font-family: 'Segoe UI', sans-serif;
            /* Latar belakang ungu gradasi sesuai tema login */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; align-items: center; justify-content: center;
        }

        .register-card {
            background: white;
            border-radius: 25px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .brand-icon {
            color: #4361ee;
            font-size: 3.5rem;
            margin-bottom: 10px;
        }

        .form-label {
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .input-group {
            background-color: #f8f9fc;
            border-radius: 12px;
            border: 1px solid #e3e6f0;
            overflow: hidden;
            transition: all 0.3s;
        }

        .input-group:focus-within {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #b7b9cc;
        }

        .form-control {
            background: transparent;
            border: none;
            padding: 12px 10px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background: transparent;
            box-shadow: none;
        }

        .btn-register {
            background: #4361ee;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px;
            border: none;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #3751d4;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .login-link {
            color: #4361ee;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="register-card text-center">
    <div class="brand-icon">
        <i class="fas fa-user-circle"></i>
    </div>
    <h3 class="fw-bold text-dark">DAFTAR AKUN</h3>
    <p class="text-muted small mb-4">Lengkapi data diri untuk meminjam buku</p>

    <form action="" method="POST" class="text-start">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-address-card"></i></span>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap sesuai Absen" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Username Baru</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Pilih username unik" required autocomplete="off">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas & Jurusan</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-school"></i></span>
                <input type="text" name="kelas" class="form-control" placeholder="" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password / NISN</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" id="regPass" class="form-control" placeholder="Buat password atau gunakan NISN" required>
                <button class="btn btn-link text-muted p-0 px-3" type="button" onclick="togglePassword()">
                    <i id="regEye" class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" name="register" class="btn btn-register">
            Daftar Sekarang <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </form>

    <div class="mt-4 pt-3 border-top">
        <p class="small text-muted mb-0">Sudah punya akun?</p>
        <a href="index.php" class="login-link small">Kembali ke Login</a>
    </div>
</div>

<script>
    function togglePassword() {
        const passInput = document.getElementById('regPass');
        const eyeIcon = document.getElementById('regEye');
        if (passInput.type === 'password') {
            passInput.type = 'text';
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            passInput.type = 'password';
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

</body>
</html>