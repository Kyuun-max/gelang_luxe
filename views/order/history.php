<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<?php 
$isProduction = (defined('MIDTRANS_IS_PRODUCTION') && MIDTRANS_IS_PRODUCTION);
$snapJsUrl = $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
?>
<script type="text/javascript" src="<?= $snapJsUrl ?>" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>

<style>
    .card-order {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.05);
        transition: all 0.3s;
        margin-bottom: 20px;
        background: white;
    }
    .card-order:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(214, 51, 132, 0.1);
    }
    
    .order-header {
        background-color: #fff0f5; /* Pink muda */
        padding: 15px 20px;
        border-radius: 15px 15px 0 0;
        border-bottom: 1px solid #ffe6f2;
    }
    
    .status-badge {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .bg-pending { background-color: #fff3cd; color: #856404; } /* Kuning */
    .bg-settlement { background-color: #d4edda; color: #155724; } /* Hijau (Sukses) */
    .bg-expire { background-color: #f8d7da; color: #721c24; } /* Merah (Gagal) */
    .bg-cancel { background-color: #e2e3e5; color: #383d41; } /* Abu */

    .btn-pay-small {
        background-color: #d63384;
        color: white;
        border: none;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
    }
    .btn-pay-small:hover { background-color: #b02a6b; color: white; }

    
</style>

<div class="container mt-5 mb-5" style="min-height: 70vh;">
    
    <h3 class="fw-bold mb-4 text-dark">
        <i class="bi bi-clock-history me-2" style="color: #d63384;"></i> Riwayat Pesanan
    </h3>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="bi bi-bag-x text-muted opacity-25" style="font-size: 5rem;"></i>
            </div>
            <h5 class="text-muted">Belum ada pesanan.</h5>
            <a href="<?= BASE_URL ?>/home" class="btn btn-outline-pink mt-3 rounded-pill">Mulai Belanja</a>
        </div>
    <?php else: ?>
        
        <div class="row">
            <div class="col-md-10 mx-auto">
                <?php foreach($orders as $o): ?>
                    <?php
                        // Logika Warna Badge Status
                        $status = $o['status'] ?? 'pending';
                        $badgeClass = 'bg-pending';
                        $statusLabel = 'Menunggu Pembayaran';

                        if ($status == 'settlement' || $status == 'capture') {
                            $badgeClass = 'bg-settlement'; $statusLabel = 'Berhasil Dibayar';
                        } elseif ($status == 'expire' || $status == 'deny') {
                            $badgeClass = 'bg-expire'; $statusLabel = 'Kadaluarsa / Gagal';
                        } elseif ($status == 'cancel') {
                            $badgeClass = 'bg-cancel'; $statusLabel = 'Dibatalkan';
                        }
                    ?>

                    <div class="card card-order">
                        <div class="order-header d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark me-2">Order #<?= $o['id'] ?></span> <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y H:i', strtotime($o['created_at'])) ?></small>
                            </div>
                            <span class="status-badge <?= $badgeClass ?>">
                                <?= $statusLabel ?>
                            </span>
                        </div>
                        
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="fw-bold mb-1" style="color: #d63384;">
                                        <?php 
                                            // Cek nama kolom yang tersedia di database Anda
                                            // Kita gunakan 'Coalescing Operator' (??) untuk mencari yang tidak null
                                            $finalPrice = $o['total_price'] ?? $o['total_amount'] ?? $o['gross_amount'] ?? 0;
                                        ?>
                                        Rp <?= number_format($finalPrice, 0, ',', '.') ?>
                                    </h5>
                                    <p class="text-muted small mb-0">
                                        Total <?= $o['total_items'] ?> Barang
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    
                                    <?php if($status == 'pending'): ?>
                                        <button onclick="snap.pay('<?= $o['snap_token'] ?>')" class="btn btn-pay-small shadow-sm">
                                            <i class="bi bi-credit-card-2-front me-1"></i> Bayar Sekarang
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border text-muted">Detail Pesanan</button>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>