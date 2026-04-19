<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-white p-4 rounded-top-4" style="background: linear-gradient(135deg, #d63384 0%, #c21b6c 100%);">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit Produk</h4>
                    <p class="mb-0 small opacity-75">Perbarui informasi produk Anda</p>
                </div>
                
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/product/update/<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">NAMA PRODUK</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary small">HARGA (RP)</label>
                                <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary small">STOK</label>
                                <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">DESKRIPSI</label>
                            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small">GAMBAR PRODUK</label>
                            <div class="d-flex align-items-center gap-3">
                                <?php if($product['image']): ?>
                                    <img src="<?= BASE_URL ?>/uploads/<?= $product['image'] ?>" class="rounded border" width="80" height="80" style="object-fit: cover;">
                                <?php endif; ?>
                                
                                <div class="flex-grow-1">
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    <div class="form-text text-muted small">Biarkan kosong jika tidak ingin mengubah gambar.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between pt-3 border-top">
                            <a href="<?= BASE_URL ?>/product/index" class="btn btn-light text-muted">Batal</a>
                            <button type="submit" class="btn text-white fw-bold px-4" style="background-color: #d63384;">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>