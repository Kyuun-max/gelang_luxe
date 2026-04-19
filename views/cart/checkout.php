<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<?php
// LOGIKA URL SNAP JS OTOMATIS
$isProduction = (defined('MIDTRANS_IS_PRODUCTION') && MIDTRANS_IS_PRODUCTION);
$snapJsUrl = $isProduction 
    ? 'https://app.midtrans.com/snap/snap.js'  // URL Production
    : 'https://app.sandbox.midtrans.com/snap/snap.js'; // URL Sandbox
?>

<script type="text/javascript" src="<?= $snapJsUrl ?>" 
    data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
    
<style>
    /* Card Styles */
    .card-checkout {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(214, 51, 132, 0.05);
        background: white;
    }
    .card-header-pink {
        background: linear-gradient(135deg, #d63384 0%, #c21b6c 100%);
        color: white;
        padding: 1.2rem;
    }
    
    /* List Item Styles */
    .list-group-item {
        border: none;
        border-bottom: 1px solid #f0f0f0;
        padding: 1rem 1.2rem;
    }
    
    /* Highlight Total */
    .total-section {
        background-color: #fff0f5; /* Pink muda */
        border-top: 2px dashed #ffcae6;
    }
    .total-price {
        color: #d63384;
        font-size: 1.5rem;
        font-weight: 800;
    }

    /* Tombol Bayar */
    .btn-pay {
        background-color: #d63384;
        color: white;
        font-weight: 700;
        border-radius: 10px;
        padding: 1rem;
        transition: all 0.3s;
        border: none;
        width: 100%;
        cursor: pointer;
    }
    .btn-pay:hover {
        background-color: #b02a6b;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(214, 51, 132, 0.3);
        color: white;
    }
    
    .secure-badge {
        background-color: #e9ecef;
        color: #666;
        font-size: 0.8rem;
        padding: 0.5rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
</style>

<div class="container mt-5 mb-5">
    
    <div class="row g-4">
        
        <div class="col-lg-7">
            <h4 class="fw-bold mb-3 text-dark">
                <i class="bi bi-bag-check-fill me-2" style="color: #d63384;"></i> Review Pesanan
            </h4>
            
            <div class="card card-checkout mb-4">
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php foreach($items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded p-2 me-3 text-pink" style="color: #d63384;">
                                    <i class="bi bi-gem"></i>
                                </div>
                                <div>
                                    <h6 class="my-0 fw-bold text-dark"><?= htmlspecialchars($item['name']) ?></h6>
                                    <small class="text-muted">Jumlah: <?= $item['qty'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                                </div>
                            </div>
                            <span class="fw-semibold text-secondary">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></span>
                        </li>
                        <?php endforeach; ?>
                        
                        <li class="list-group-item total-section d-flex justify-content-between align-items-center py-4">
                            <div>
                                <h6 class="text-muted mb-0">Total Pembayaran</h6>
                                <small class="text-muted">(Termasuk PPN)</small>
                            </div>
                            <strong class="total-price">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </li>
                    </ul>
                </div>
            </div>
            
            <a href="<?= BASE_URL ?>/cart/view" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
            </a>
        </div>

        <div class="col-lg-5">
            <h4 class="fw-bold mb-3 text-dark">Pembayaran</h4>
            
            <div class="card card-checkout">
                <div class="card-header-pink">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-wallet2 me-2"></i> Payment Gateway</h5>
                </div>
                
                <div class="card-body p-4">
                    
                    <div class="secure-badge">
                        <i class="bi bi-shield-lock-fill me-2 text-success"></i> 
                        Midtrans Secure Payment (SSL)
                    </div>

                    <div class="alert alert-light border mb-4 small text-muted text-center">
                        Klik tombol di bawah untuk memilih metode pembayaran (BCA, Mandiri, Gopay, QRIS, dll).
                    </div>

                    <button id="pay-button" class="btn btn-pay shadow-sm">
                        <i class="bi bi-lock-fill me-2"></i> Bayar Sekarang
                    </button>

                </div>
            </div>
            
            <div class="text-center mt-3 opacity-50 grayscale">
                <i class="bi bi-credit-card-2-front fs-3 mx-2"></i>
                <i class="bi bi-qr-code-scan fs-3 mx-2"></i>
                <i class="bi bi-bank fs-3 mx-2"></i>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    
    // Cek apakah Token tersedia dari Controller
    var snapToken = "<?= isset($snapToken) ? $snapToken : '' ?>";

    payButton.addEventListener('click', function () {
        if(!snapToken) {
            alert("Error: Token pembayaran tidak ditemukan. Silakan refresh halaman.");
            return;
        }

        // Panggil Popup Midtrans
        window.snap.pay(snapToken, {
            // Jika Sukses
            onSuccess: function(result){
                /* console.log(result); */
                window.location.href = "<?= BASE_URL ?>/order/success";
            },
            // Jika Pending
            onPending: function(result){
                alert("Menunggu pembayaran Anda!");
            },
            // Jika Error
            onError: function(result){
                alert("Pembayaran gagal!");
            },
            // Jika Ditutup
            onClose: function(){
                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    });
</script>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>