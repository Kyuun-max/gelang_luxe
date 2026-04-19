<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<style>
    /* Background Body */
    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #fff0f5 100%);
    }

    /* Card Style */
    .card-success {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(214, 51, 132, 0.1);
        background: white;
        overflow: hidden;
    }

    /* Animasi Ikon Centang */
    .icon-wrapper {
        width: 100px;
        height: 100px;
        background-color: #fff0f5; /* Pink muda */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem auto;
        animation: popIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .success-icon {
        font-size: 3.5rem;
        color: #d63384; /* Pink Tua */
    }

    @keyframes popIn {
        0% { transform: scale(0); opacity: 0; }
        80% { transform: scale(1.1); }
        100% { transform: scale(1); opacity: 1; }
    }

    /* Tombol Pink */
    .btn-pink {
        background-color: #d63384;
        border-color: #d63384;
        color: white;
        font-weight: 600;
        border-radius: 50px;
        padding: 0.8rem 2rem;
        transition: all 0.3s;
    }
    .btn-pink:hover {
        background-color: #b02a6b;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.3);
        color: white;
    }

    /* Order ID Badge */
    .order-badge {
        background-color: #f8f9fa;
        border: 1px dashed #d63384;
        color: #555;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-family: monospace;
        letter-spacing: 1px;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    
    <div class="col-md-6 col-lg-5">
        <div class="card card-success p-5 text-center">
            
            <div class="icon-wrapper">
                <i class="bi bi-check-lg success-icon"></i>
            </div>

            <h2 class="fw-bold text-dark mb-2">Pembayaran Berhasil!</h2>
            <p class="text-muted mb-4">
                Terima kasih, pembayaran Anda telah kami terima. Pesanan Anda sedang diproses oleh tim kami.
            </p>

            <div class="mb-4">
                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">KODE PESANAN</small>
                <div class="mt-1">
                    <span class="order-badge">
                        #ORDER-<?= strtoupper(substr(md5(time()), 0, 8)) ?>
                    </span>
                </div>
            </div>

            <hr class="opacity-25 my-4">

            <div class="d-grid gap-2">
                <a href="<?= BASE_URL ?>/home" class="btn btn-pink shadow-sm">
                    <i class="bi bi-bag-check me-2"></i> Lanjut Belanja
                </a>
                
                </div>

            <div class="mt-4">
                <small class="text-muted" style="font-size: 0.8rem;">
                    Bukti transaksi telah dikirim ke email Anda.<br>
                    Butuh bantuan? <a href="#" style="color: #d63384; text-decoration: none;">Hubungi Kami</a>
                </small>
            </div>

        </div>
    </div>

</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>