<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<div class="container mt-5 mb-5 d-flex justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-dark text-white p-3 rounded-top-4">
                <h5 class="mb-0"><i class="bi bi-qr-code me-2"></i> Setup Google Authenticator</h5>
            </div>
            <div class="card-body p-4 text-center">
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Kode salah! Silakan coba lagi.</div>
                <?php endif; ?>

                <p class="text-muted">
                    1. Buka aplikasi <strong>Google Authenticator</strong> di HP Anda.<br>
                    2. Scan QR Code di bawah ini.
                </p>

                <div class="border p-2 d-inline-block rounded mb-4 bg-white">
                    <img src="<?= $qrImage ?>" alt="QR Code" width="200">
                </div>

                <p class="text-muted">
                    3. Masukkan 6 digit kode yang muncul di aplikasi.
                </p>

                <form action="<?= BASE_URL ?>/user/verify2faSetup" method="POST">
                    <div class="mb-3">
                        <input type="text" name="code" class="form-control text-center fs-4 letter-spacing-2" placeholder="000 000" maxlength="6" required autocomplete="off">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Verifikasi & Aktifkan</button>
                        <a href="<?= BASE_URL ?>/user/profile" class="btn btn-link text-muted">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>