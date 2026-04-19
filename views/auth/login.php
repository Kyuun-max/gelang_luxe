<?php 
$hideNavbar = true; 
$hideFooter = true;
include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; 
?>

<style>
    body {
        background: linear-gradient(135deg, #fff0f5 0%, #ffdeeb 100%);
        height: 100vh;
    }
    .card-login {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(214, 51, 132, 0.15);
    }
    .btn-pink {
        background-color: #d63384; border-color: #d63384; color: white;
        font-weight: 600; transition: all 0.3s;
    }
    .btn-pink:hover {
        background-color: #c21b6c; transform: translateY(-2px);
    }
    .login-icon { font-size: 3rem; color: #d63384; }
    
    /* Style untuk Icon Mata */
    .input-group-text {
        background-color: white;
        border-left: none;
        cursor: pointer;
        color: #d63384;
    }
    .password-field {
        border-right: none;
    }
    /* Fokus border warna pink */
    .form-control:focus, .input-group-text:focus {
        border-color: #ffb6c1;
        box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.25);
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-4">
        
        <div class="card card-login p-4">
            <div class="card-body">
                
                <div class="text-center mb-4">
                    <div class="login-icon mb-2"><i class="bi bi-gem"></i></div>
                    <h3 class="fw-bold text-dark">GelangLuxe</h3>
                    <p class="text-muted small">Silakan login untuk melanjutkan</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center small" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?= $error ?></div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>/auth/login">
                    <input type="hidden" name="csrf_token" value="<?= CsrfHelper::token() ?>">

                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                        <label for="floatingInput">Email Address</label>
                    </div>

                    <div class="input-group mb-4">
                        <div class="form-floating flex-grow-1">
                            <input type="password" name="password" class="form-control password-field" id="floatingPassword" placeholder="Password" required>
                            <label for="floatingPassword">Password</label>
                        </div>
                        <span class="input-group-text" id="togglePassword">
                            <i class="bi bi-eye-slash" id="eyeIcon"></i>
                        </span>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-pink btn-lg py-2">Masuk</button>
                    </div>
                </form>

                <div class="divider mb-3 text-center small text-muted">ATAU</div>

                <div class="d-grid mb-4">
                    <a href="<?= BASE_URL ?>/auth/google" class="btn btn-light border py-2 d-flex align-items-center justify-content-center">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" class="me-2">
                        Masuk dengan Google
                    </a>
                </div>

                <div class="text-center">
                    <a href="<?= BASE_URL ?>/home" class="text-muted text-decoration-none small me-2">Kembali ke Home</a>
                    <span class="text-muted small">|</span>
                    <a href="<?= BASE_URL ?>/auth/register" class="text-decoration-none fw-bold ms-2" style="color: #d63384;">Daftar</a>
                </div>
                
                <div class="mt-3 text-center border-top pt-2">
                    <a href="<?= BASE_URL ?>/auth/register_seller" class="small text-muted text-decoration-none">
                        Ingin berjualan? <span class="fw-bold">Buka Toko</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#floatingPassword');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function (e) {
        // Toggle tipe input antara password dan text
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle ikon mata (Bootstrap Icons)
        if(type === 'text') {
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        } else {
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        }
    });
</script>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>
