</main> <style>
    .footer-luxe {
        background: linear-gradient(180deg, #ffffff 0%, #fff0f5 100%); /* Putih ke Pink Lembut */
        border-top: 1px solid #ffe6f2;
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .footer-brand {
        color: #d63384; /* Pink Tua */
        font-weight: 700;
        font-size: 1.2rem;
        text-decoration: none;
    }
    
    .footer-title {
        color: #333;
        font-weight: 700;
        margin-bottom: 1.2rem;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .footer-link {
        color: #666;
        text-decoration: none;
        transition: all 0.3s ease;
        display: block;
        margin-bottom: 0.5rem;
    }
    
    .footer-link:hover {
        color: #d63384; /* Berubah Pink saat hover */
        padding-left: 5px; /* Efek geser sedikit */
    }
    
    .social-btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: white;
        color: #d63384;
        border-radius: 50%;
        border: 1px solid #ffcae6;
        margin-right: 10px;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .social-btn:hover {
        background-color: #d63384;
        color: white;
        transform: translateY(-3px);
    }
    
    .copyright-bar {
        background-color: #d63384;
        color: white;
        font-size: 0.8rem;
    }
</style>
<?php if (!isset($hideFooter) || $hideFooter === false): ?>
<footer class="footer-luxe pt-5 mt-auto">
    <div class="container pb-4">
        <div class="row">
            
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="<?= BASE_URL ?>" class="footer-brand mb-3 d-inline-block">
                    <i class="bi bi-gem"></i> GelangLuxe.id
                </a>
                <p class="mb-4 text-muted">
                    Menghadirkan koleksi gelang premium dengan sentuhan elegan untuk menyempurnakan gaya Anda setiap hari.
                </p>
                <div>
                    <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Jelajahi</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= BASE_URL ?>/home" class="footer-link">Beranda</a></li>
                    <li><a href="#" class="footer-link">Katalog Terbaru</a></li>
                    <li><a href="#" class="footer-link">Promo Spesial</a></li>
                    <li><a href="#" class="footer-link">Tentang Kami</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Bantuan</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Cara Pemesanan</a></li>
                    <li><a href="#" class="footer-link">Konfirmasi Pembayaran</a></li>
                    <li><a href="#" class="footer-link">Status Pengiriman</a></li>
                    <li><a href="#" class="footer-link">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="footer-title">Hubungi Kami</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><i class="bi bi-geo-alt-fill text-pink me-2" style="color:#d63384"></i> Jl. Mawar Indah No. 88, Jakarta</li>
                    <li class="mb-2"><i class="bi bi-envelope-fill text-pink me-2" style="color:#d63384"></i> support@gelangluxe.id</li>
                    <li class="mb-2"><i class="bi bi-telephone-fill text-pink me-2" style="color:#d63384"></i> +62 812-3456-7890</li>
                </ul>
            </div>
            
        </div>
    </div>

    <div class="copyright-bar text-center py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start">
                    &copy; <?= date('Y') ?> <strong>GelangLuxe.id</strong>. All Rights Reserved.
                </div>
                <div class="col-md-6 text-md-end d-none d-md-block">
                    <i class="bi bi-credit-card me-2"></i>
                    <i class="bi bi-wallet2 me-2"></i>
                    <i class="bi bi-qr-code"></i>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
