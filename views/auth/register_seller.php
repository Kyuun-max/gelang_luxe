<?php 
$hideNavbar = true; 
$hideFooter = true;
include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; 
?>

<style>
    body {
        /* Background Gradasi Pink Lembut (Konsisten dengan Login) */
        background: linear-gradient(135deg, #fff0f5 0%, #ffdeeb 100%);
        height: 100vh;
    }
    .card-seller {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(214, 51, 132, 0.1);
        background: white;
    }
    
    /* Tombol Pink Utama */
    .btn-pink {
        background-color: #d63384;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        padding: 12px;
        transition: all 0.3s;
    }
    .btn-pink:hover { 
        background-color: #b02a6b; 
        color: white; 
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.3);
    }
    
    .seller-icon-wrapper {
        width: 80px; height: 80px;
        background-color: #fff0f5;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem auto;
        color: #d63384;
        font-size: 2.5rem;
    }

    /* Style Input Modern */
    .form-control:focus {
        border-color: #ffb6c1;
        box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.15);
    }
    
    /* Input Group untuk Password */
    .input-group-text {
        background-color: white;
        border-left: none;
        color: #d63384;
        cursor: pointer;
    }
    .password-field { border-right: none; }
    
    a.link-pink { color: #d63384; text-decoration: none; font-weight: 600; }
    a.link-pink:hover { color: #b02a6b; text-decoration: underline; }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-6 col-lg-5">
        
        <div class="card card-seller p-4 my-5">
            <div class="card-body">
                
                <div class="text-center mb-4">
                    <div class="seller-icon-wrapper">
                        <i class="bi bi-shop-window"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Partner GelangLuxe</h3>
                    <p class="text-muted small">Mulai perjalanan bisnis Anda dengan membuka toko gratis.</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center small" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?= $error ?></div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>/auth/register_seller">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="text" name="username" class="form-control" id="floatingUser" placeholder="Nama Anda" required>
                                <label for="floatingUser">Nama Pemilik</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="text" name="store_name" class="form-control" id="floatingStore" placeholder="Nama Toko" required>
                                <label for="floatingStore">Nama Toko</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                        <label for="floatingEmail">Email Bisnis</label>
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

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-pink btn-lg">
                            <i class="bi bi-rocket-takeoff me-2"></i> Buka Toko Sekarang
                        </button>
                    </div>

                    <div class="text-center border-top pt-3">
                        <p class="small text-muted mb-1">Sudah punya akun seller?</p>
                        <a href="<?= BASE_URL ?>/auth/login" class="link-pink">Login Disini</a>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="<?= BASE_URL ?>/auth/register" class="text-muted small text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i> Daftar sebagai Pembeli Biasa
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#floatingPassword');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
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