<?php 
// Kita sembunyikan navbar juga di halaman register agar konsisten
$hideNavbar = true;
$hideFooter = true;
include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; 
?>

<style>
    body {
        background: linear-gradient(135deg, #fff0f5 0%, #ffdeeb 100%);
        height: 100vh;
    }
    .card-auth {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(214, 51, 132, 0.15);
    }
    .btn-pink {
        background-color: #d63384;
        border-color: #d63384;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-pink:hover {
        background-color: #c21b6c;
        border-color: #c21b6c;
        transform: translateY(-2px);
    }
    .form-control:focus {
        border-color: #ffb6c1;
        box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.25);
    }
    .auth-icon {
        font-size: 3rem;
        color: #d63384;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-5"> <div class="card card-auth p-4">
            <div class="card-body">
                
                <div class="text-center mb-4">
                    <div class="auth-icon mb-2">
                        <i class="bi bi-person-plus-fill"></i> </div>
                    <h3 class="fw-bold text-dark">Join GelangLuxe</h3>
                    <p class="text-muted small">Buat akun baru untuk mulai belanja</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?= $error ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/auth/register">
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control" id="floatingUser" placeholder="Username" required>
                        <label for="floatingUser">Username</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                        <label for="floatingEmail">Email Address</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" name="password" class="form-control" id="floatingPass" placeholder="Password" required>
                        <label for="floatingPass">Password</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-pink btn-lg py-2">Daftar Sekarang</button>
                    </div>

                    <div class="text-center">
                        <span class="text-muted">Sudah punya akun?</span>
                        <a href="<?= BASE_URL ?>/auth/login" class="text-decoration-none fw-bold ms-1" style="color: #d63384;">Login Disini</a>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?= BASE_URL ?>/home" class="text-muted text-decoration-none small">Kembali ke Home</a>
                    </div>
                </form>     
            </div>
        </div>

    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>