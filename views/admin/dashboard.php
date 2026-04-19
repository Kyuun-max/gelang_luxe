<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<style>
    /* Card Statistik */
    .card-stat {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.05);
        transition: transform 0.3s;
        background-color: white;
    }
    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(214, 51, 132, 0.1);
    }
    
    /* Icon Box Styles */
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    /* Warna-warna Tema */
    .bg-pink-soft { background-color: #fff0f5; color: #d63384; }
    .bg-purple-soft { background-color: #f3e5f5; color: #9c27b0; }
    .bg-teal-soft { background-color: #e0f2f1; color: #009688; }
    .bg-orange-soft { background-color: #fff3e0; color: #ff9800; }
    
    .text-pink { color: #d63384; }
    
    /* Tabel Style */
    .table-header-pink {
        background: linear-gradient(135deg, #d63384 0%, #c21b6c 100%);
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 1rem 1.5rem;
    }
    .table-luxe th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        color: #555;
        background-color: #f8f9fa;
    }
    
    /* Tombol */
    .btn-pink-filled {
        background-color: #d63384;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        transition: 0.3s;
    }
    .btn-pink-filled:hover {
        background-color: #b02a6b;
        color: white;
    }
</style>

<div class="container mt-4 mb-5">
    
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Dashboard Toko</h2>
            <p class="text-muted small">Ringkasan performa penjualan Anda hari ini.</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?= BASE_URL ?>/product/index" class="btn btn-pink-filled shadow-sm">
                <i class="bi bi-gem me-2"></i> Kelola Produk
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase fw-bold text-muted small mb-1">Total Pendapatan</div>
                            <div class="h4 mb-0 fw-bold text-pink">
                                Rp <?= number_format($salesStats['revenue'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="icon-box bg-pink-soft">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase fw-bold text-muted small mb-1">Produk Aktif</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?= $prodStats['total'] ?> Unit</div>
                        </div>
                        <div class="icon-box bg-purple-soft">
                            <i class="bi bi-gem"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase fw-bold text-muted small mb-1">Item Terjual</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?= $salesStats['items_sold'] ?> Pcs</div>
                        </div>
                        <div class="icon-box bg-teal-soft">
                            <i class="bi bi-bag-check-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase fw-bold text-muted small mb-1">Total Stok</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?= $prodStats['total_stock'] ?? 0 ?></div>
                        </div>
                        <div class="icon-box bg-orange-soft">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-stat mb-4">
        <div class="table-header-pink d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i> Transaksi Terakhir</h5>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-luxe table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Order ID</th>
                            <th>Tanggal</th>
                            <th>Pembeli</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th class="pe-4">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($recentOrders)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-pink opacity-50"></i>
                                    Belum ada transaksi penjualan terbaru.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($recentOrders as $order): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-pink">
                                    #<?= $order['order_id'] ?>
                                </td>
                                <td class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>
                                    <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-1 me-2">
                                            <i class="bi bi-person text-secondary"></i>
                                        </div>
                                        <?= htmlspecialchars($order['buyer_name']) ?>
                                    </div>
                                </td>
                                <td class="fw-bold text-dark">
                                    <?= htmlspecialchars($order['product_name']) ?>
                                </td>
                                <td>
                                    <span class="badge bg-purple-soft text-dark border border-0">
                                        x<?= $order['qty'] ?>
                                    </span>
                                </td>
                                <td class="pe-4 fw-bold text-success">
                                    Rp <?= number_format($order['subtotal'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>