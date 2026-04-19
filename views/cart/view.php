<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<style>
    /* Card Style */
    .card-cart {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(214, 51, 132, 0.05);
        background: white;
    }
    
    /* Header Tabel */
    .table-header-pink {
        background: linear-gradient(135deg, #d63384 0%, #c21b6c 100%);
        color: white;
        border-radius: 15px 15px 0 0;
    }
    .table-luxe th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
        color: white;
    }
    .table-luxe td {
        vertical-align: middle;
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    /* Thumbnail Produk */
    .cart-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    /* Tombol Pink */
    .btn-pink {
        background-color: #d63384;
        border-color: #d63384;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        padding: 0.6rem 1.5rem;
        transition: all 0.3s;
    }
    .btn-pink:hover {
        background-color: #b02a6b;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.3);
    }
    
    .btn-outline-pink {
        color: #d63384;
        border: 1px solid #d63384;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-outline-pink:hover {
        background-color: #fff0f5;
        color: #b02a6b;
    }

    /* Hapus Button */
    .btn-trash {
        color: #999;
        transition: 0.3s;
    }
    .btn-trash:hover {
        color: #dc3545;
        transform: scale(1.1);
    }

    /* Total Section */
    .total-box {
        background-color: #fff0f5;
        border-radius: 15px;
        padding: 1.5rem;
    }
</style>

<div class="container mt-5 mb-5" style="min-height: 60vh;">
    
    <div class="d-flex align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0"><i class="bi bi-bag-heart-fill me-2" style="color: #d63384;"></i> Keranjang Belanja</h2>
    </div>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5 card-cart">
            <div class="mb-3">
                <i class="bi bi-bag-x text-muted" style="font-size: 5rem; opacity: 0.2;"></i>
            </div>
            <h4 class="text-muted fw-bold">Keranjang Anda Kosong</h4>
            <p class="text-muted mb-4">Sepertinya Anda belum menambahkan gelang cantik ke sini.</p>
            <a href="<?= BASE_URL ?>/home" class="btn btn-pink px-4">
                <i class="bi bi-shop me-2"></i> Mulai Belanja
            </a>
        </div>
    
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card card-cart">
                    <div class="table-responsive rounded-top-4">
                        <table class="table table-luxe mb-0">
                            <thead class="table-header-pink">
                                <tr>
                                    <th width="40%">Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cartItems as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php $img = !empty($item['image']) ? $item['image'] : ''; ?>
                                            <?php if($img): ?>
                                                <img src="<?= BASE_URL ?>/uploads/<?= $img ?>" class="cart-thumb me-3">
                                            <?php else: ?>
                                                <div class="cart-thumb me-3 bg-light d-flex align-items-center justify-content-center text-muted">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($item['name']) ?></h6>
                                                <small class="text-muted">ID: <?= $item['id'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-muted">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                            <?= $item['qty'] ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold text-pink" style="color: #d63384;">
                                        Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= BASE_URL ?>/cart/remove/<?= $item['id'] ?>" class="btn-trash" title="Hapus Item">
                                            <i class="bi bi-trash-fill fs-5"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/home" class="btn btn-outline-pink">
                        <i class="bi bi-arrow-left me-2"></i> Lanjut Belanja
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-cart p-4">
                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Total Item</span>
                        <span><?= array_sum(array_column($cartItems, 'qty')) ?> pcs</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                    </div>
                    <hr class="text-muted opacity-25">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold h5 mb-0">Total</span>
                        <span class="fw-bold h5 mb-0" style="color: #d63384;">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?= BASE_URL ?>/order/checkout" class="btn btn-pink w-100 py-3 shadow-sm">
                            <i class="bi bi-credit-card-2-front me-2"></i> Checkout Sekarang
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/auth/login" class="btn btn-warning w-100 py-2 text-white fw-bold">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login untuk Checkout
                        </a>
                        <div class="text-center mt-2 small text-muted">
                            Anda harus login untuk memproses pesanan.
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-3 text-center">
                        <small class="text-muted"><i class="bi bi-shield-lock me-1"></i> Transaksi Aman & Terpercaya</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>