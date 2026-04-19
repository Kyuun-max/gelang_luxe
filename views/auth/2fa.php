<?php include '../views/layouts/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-shield-lock"></i> Autentikasi Dua Faktor
                    </h5>
                </div>
                <div class="card-body p-4 text-center">
                    
                    <div class="mb-4">
                        <img src="https://img.icons8.com/fluency/96/null/security-checked.png" alt="Security Icon">
                    </div>

                    <p class="text-muted">
                        Akun Anda dilindungi oleh 2FA. Silakan buka aplikasi <strong>Google Authenticator</strong> Anda dan masukkan kode 6 digit.
                    </p>

                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/auth/verify2fa">
                        <input type="hidden" name="csrf_token" value="<?= CsrfHelper::token() ?>">
                        
                        <div class="mb-4">
                            <input type="text" 
                                   name="totp_code" 
                                   class="form-control form-control-lg text-center fw-bold" 
                                   placeholder="000 000" 
                                   maxlength="6" 
                                   pattern="\d*" 
                                   inputmode="numeric" 
                                   autocomplete="one-time-code"
                                   required 
                                   style="letter-spacing: 5px; font-size: 1.5rem;">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Verifikasi Masuk</button>
                            <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-link text-muted text-decoration-none">Batal / Logout</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3 text-muted small">
                Masalah dengan kode? Hubungi Superadmin.
            </div>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>