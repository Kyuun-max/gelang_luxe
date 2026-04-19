<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<style>
    /* Tombol Pink Utama */
    .btn-pink {
        background-color: #d63384;
        border-color: #d63384;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-pink:hover {
        background-color: #b02a6b;
        border-color: #b02a6b;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.3);
    }
    .btn-outline-pink {
        color: #d63384;
        border: 1px solid #d63384;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-outline-pink:hover {
        background-color: #d63384;
        color: white;
        transform: translateY(-2px);
    }

    /* Card Produk Admin */
    .card-product-admin {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        background: white;
    }
    .card-product-admin:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(214, 51, 132, 0.15); /* Bayangan Pink */
    }

    /* Gambar Produk */
    .product-img-wrapper {
        border-radius: 15px 15px 0 0;
        overflow: hidden;
        position: relative;
        height: 200px;
        background-color: #fff0f5; /* Background pink muda jika gambar loading */
    }
    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .no-image-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d63384;
        background-color: #fff0f5;
        font-size: 0.9rem;
        flex-direction: column;
    }

    /* Modal Styling */
    .modal-header-pink {
        background: linear-gradient(135deg, #d63384 0%, #c21b6c 100%);
        color: white;
        border-radius: 15px 15px 0 0; /* Sesuaikan rounded modal */
    }
    .modal-content {
        border-radius: 15px;
        border: none;
    }
    .form-control:focus {
        border-color: #d63384;
        box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.25);
    }
    
    /* Text Styles */
    .text-price {
        color: #d63384;
        font-weight: 700;
        font-size: 1.1rem;
    }
</style>

<div class="container mt-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Manajemen Produk</h2>
            <p class="text-muted small">Kelola katalog produk gelang Anda di sini.</p>
        </div>
        <button type="button" class="btn btn-pink px-4 py-2 shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </button>
    </div>

    <div class="row">
        <?php if(empty($products)): ?>
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-box-seam text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                </div>
                <h5 class="text-muted">Belum ada produk.</h5>
                <p class="text-muted small">Silakan tambahkan produk pertama Anda.</p>
            </div>
        <?php endif; ?>

        <?php foreach($products as $p): ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-product-admin h-100">
                
                <div class="product-img-wrapper">
                    <?php if(!empty($p['image'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= $p['image'] ?>" 
                             class="product-img" 
                             alt="<?= htmlspecialchars($p['name']) ?>"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="no-image-placeholder" style="display:none;">
                            <i class="bi bi-image mb-2 fs-3"></i>
                            <span>Image Not Found</span>
                        </div>
                    <?php else: ?>
                        <div class="no-image-placeholder">
                            <i class="bi bi-camera mb-2 fs-3"></i>
                            <span>No Image</span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-dark fw-bold text-truncate" title="<?= htmlspecialchars($p['name']) ?>">
                        <?= htmlspecialchars($p['name']) ?>
                    </h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-price">Rp <?= number_format($p['price'], 0, ',', '.') ?></span>
                        <small class="text-muted bg-light px-2 py-1 rounded border">
                            <i class="bi bi-box-seam me-1"></i> <?= $p['stock'] ?>
                        </small>
                    </div>
                    <div class="mt-auto row g-2">
                        
                        <div class="col-6">
                            <a href="<?= BASE_URL ?>/product/edit/<?= $p['id'] ?>" class="btn btn-outline-pink w-100 rounded-pill btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                        </div>
                        
                        <div class="col-6">
                            <a href="<?= BASE_URL ?>/product/delete/<?= $p['id'] ?>" 
                               class="btn btn-outline-danger w-100 rounded-pill btn-sm" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      
      <div class="modal-header modal-header-pink">
        <h5 class="modal-title fw-bold" id="modalLabel">
            <i class="bi bi-plus-circle me-2"></i> Tambah Produk Baru
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>/product/store" method="POST" enctype="multipart/form-data">
          <div class="modal-body p-4">
            
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary small">NAMA PRODUK</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Gelang Emas Mawar" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-secondary small">HARGA (RP)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">Rp</span>
                        <input type="number" name="price" class="form-control" placeholder="0" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-secondary small">STOK AWAL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-boxes"></i></span>
                        <input type="number" name="stock" class="form-control" placeholder="0" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-secondary small">DESKRIPSI</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan detail produk..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-secondary small">FOTO PRODUK</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="form-text text-muted small">Format: JPG, PNG, WEBP. Maks 2MB.</div>
            </div>

          </div>
          
          <div class="modal-footer bg-light border-0">
            <button type="button" class="btn btn-light text-muted" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-pink px-4">
                <i class="bi bi-save me-1"></i> Simpan Produk
            </button>
          </div>
      </form>

    </div>
  </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>