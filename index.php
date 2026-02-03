<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - E-Perpus Digital Access</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            font-family: 'Nunito', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            background: white;
        }
        .login-header {
            padding: 40px 30px 20px;
            text-align: center;
        }
        .login-header i { font-size: 50px; color: #4e73df; margin-bottom: 15px; }
        .btn-login {
            background: #4e73df;
            border: none;
            padding: 12px;
            font-weight: 700;
            border-radius: 10px;
            transition: 0.3s;
            color: white;
        }
        .btn-login:hover { 
            background: #224abe; 
            transform: translateY(-2px); 
            color: white;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            background: #f8f9fc;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8f9fc;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }
    </style>
</head>
<body>

<div class="card-login animate__animated animate__zoomIn">
    <div class="login-header">
        <i class="fas fa-book-bookmark"></i>
        <h3 class="fw-800 mb-0">LOGIN SYSTEM</h3>
        <p class="text-muted small">E-Perpus Digital Access</p>
    </div>
    <div class="card-body px-4 pb-4">
        <form action="auth.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" placeholder="Username Anda" required autofocus>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold">Password / NISN</label>
                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                    <span class="input-group-text border-end-0 border-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" id="passInput" class="form-control border-0" placeholder="Password atau NISN Anda" required>
                    <button class="btn btn-light border-0" type="button" onclick="togglePass()">
                        <i id="eyeIcon" class="fas fa-eye text-muted"></i>
                    </button>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100 btn-login shadow-sm">
                Masuk Sekarang <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>
        
        <div class="text-center mt-4 border-top pt-3">
            <p class="small text-muted mb-0">Belum punya akun?</p>
            <a href="register.php" class="small fw-bold text-decoration-none" style="color: #4e73df;">Daftar Akun Baru</a>
        </div>
    </div>
</div>

<script>
    function togglePass() {
        const pass = document.getElementById('passInput');
        const icon = document.getElementById('eyeIcon');
        if (pass.type === 'password') {
            pass.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pass.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

</body>
</html>