<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<style>
    /* Hero Section */
    .hero-banner {
        background: linear-gradient(135deg, #fff0f5 0%, #ffdeeb 100%);
        border-radius: 20px;
        color: #5a5a5a;
        box-shadow: 0 10px 30px rgba(214, 51, 132, 0.1);
        padding: 4rem 2rem;
    }
    .hero-title {
        color: #d63384; font-weight: 800; text-shadow: 2px 2px 0px #fff;
    }

    /* Filter Kategori Bulat */
    .filter-scroll-container {
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-filter-pill {
        color: #d63384;
        border: 2px solid #ffdeeb;
        background-color: #fffbfd;
        font-weight: 600;
        border-radius: 50px;
        padding: 0.5rem 1.5rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    .btn-filter-pill:hover, .btn-filter-pill.active {
        background-color: #d63384;
        color: white;
        border-color: #d63384;
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.25);
    }

    /* Product Card */
    .product-card {
        border: none; border-radius: 15px; transition: all 0.3s ease; background: white;
        overflow: hidden;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(214, 51, 132, 0.15);
    }
    
    .product-img-wrapper {
        position: relative; height: 220px; overflow: hidden; background-color: #f8f9fa;
    }
    .product-img {
        height: 100%; width: 100%; object-fit: cover; transition: transform 0.5s ease;
    }
    .product-card:hover .product-img { transform: scale(1.08); }

    /* Typography */
    .price-tag { color: #d63384; font-weight: 700; font-size: 1.1rem; }
    .product-title { font-weight: 600; color: #333; text-decoration: none; }
    
    .desc-truncate {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.85rem;
        color: #6c757d;
        height: 40px;
    }

    /* Buttons */
    .btn-outline-pink {
        color: #d63384; border: 2px solid #d63384; font-weight: 600; border-radius: 10px; transition: all 0.3s;
    }
    .btn-outline-pink:hover {
        background-color: #d63384; color: white; box-shadow: 0 5px 15px rgba(214, 51, 132, 0.3);
    }

    @media (max-width: 768px) {
        .product-img { height: 160px; }
        .card-body { padding: 0.8rem !important; }
        .product-title { font-size: 0.9rem; }
        .price-tag { font-size: 1rem; }
        .btn { font-size: 0.8rem; padding: 5px; }
        /* Di HP container kategori bisa digulir ke samping agar tidak memakan layar ke bawah */
        .filter-scroll-container {
            flex-wrap: nowrap;
            overflow-x: auto;
            justify-content: flex-start;
            padding-bottom: 10px;
            -webkit-overflow-scrolling: touch;
        }
        .btn-filter-pill {
            white-space: nowrap;
        }
    }
</style>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> Produk berhasil ditambahkan ke <strong>Keranjang</strong>!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>

<?php if(!isset($_GET['q'])): ?>
<div class="container mt-4">
    <div class="hero-banner text-center position-relative overflow-hidden">
        <div class="position-relative z-1">
            <div class="mb-3 animate-bounce">
                <i class="bi bi-gem" style="font-size: 3rem; color: #d63384;"></i>
            </div>
            <h1 class="display-4 hero-title mb-3">Koleksi GelangLuxe</h1>
            <p class="lead text-muted mb-4">Sentuhan elegan untuk melengkapi gaya cantikmu setiap hari.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/auth/register" class="btn btn-outline-pink px-4 py-2 shadow-sm">Gabung Member</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="container my-5">
    
    <?php if(!isset($_GET['q']) && isset($categories) && !empty($categories)): ?>
    <div class="mb-5 text-center">
        <p class="text-muted small fw-bold text-uppercase mb-3" style="letter-spacing: 1.5px;">Pilih Kategori Favoritmu</p>
        <div class="filter-scroll-container">
            <a href="<?= BASE_URL ?>/home" 
               class="btn btn-filter-pill <?= !isset($_GET['category_id']) ? 'active' : '' ?>">
               <i class="bi bi-grid-fill me-1"></i> Semua Koleksi
            </a>
            <?php foreach($categories as $cat): ?>
                <a href="<?= BASE_URL ?>/home?category_id=<?= $cat['id'] ?>" 
                   class="btn btn-filter-pill <?= (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'active' : '' ?>">
                   <?= htmlspecialchars($cat['category_name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h3 class="fw-bold text-dark">
            <?php if(isset($_GET['q']) && !empty($_GET['q'])): ?>
                <i class="bi bi-search text-pink" style="color:#d63384"></i> Hasil Pencarian: "<?= htmlspecialchars($_GET['q']) ?>"
            <?php elseif(isset($_GET['category_id'])): ?>
                <i class="bi bi-funnel-fill" style="color:#d63384"></i> Menyaring Produk
            <?php else: ?>
                <i class="bi bi-stars text-warning"></i> Produk Terbaru
            <?php endif; ?>
        </h3>
        <?php if(isset($_GET['q']) || isset($_GET['category_id'])): ?>
            <a href="<?= BASE_URL ?>/home" class="btn btn-sm btn-light border">Reset</a>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-box-seam text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                </div>
                <h5 class="text-muted fw-bold">Produk tidak ditemukan</h5>
                <p class="text-muted small">Coba pilih kategori lain atau kembali lagi nanti.</p>
                <?php if(isset($_GET['q']) || isset($_GET['category_id'])): ?>
                    <a href="<?= BASE_URL ?>/home" class="btn btn-outline-pink mt-2">Lihat Semua Produk</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            
            <?php foreach($products as $p): ?>
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100 product-card shadow-sm">
                    
                    <div class="product-img-wrapper">
                        <?php 
                            if (!empty($p['image']) && file_exists(UPLOAD_PATH . $p['image'])) {
                                $imageSrc = BASE_URL . '/uploads/' . $p['image'];
                            } 
                            else {
                                $imageSrc = BASE_URL . '/img/gelang cutom.png';
                            }
                        ?>
                        <img src="<?= $imageSrc ?>" 
                             class="card-img-top product-img" 
                             alt="<?= htmlspecialchars($p['name']) ?>"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='https://placehold.co/300x300/ffe6f2/d63384?text=No+Image';">
                        
                        <?php if($p['stock'] <= 0): ?>
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                                <span class="badge bg-danger fs-6 px-3 py-2">HABIS</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <small class="text-uppercase text-muted mb-1 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">GELANG</small>
                        
                        <h5 class="card-title product-title mb-2 text-truncate" title="<?= htmlspecialchars($p['name']) ?>">
                            <?= htmlspecialchars($p['name']) ?>
                        </h5>
                        
                        <div class="desc-truncate mb-3">
                            <?= htmlspecialchars($p['description']) ?>
                        </div>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="price-tag">Rp <?= number_format($p['price'], 0, ',', '.') ?></span>
                                <small class="text-muted" style="font-size: 0.8rem;">Stok: <?= $p['stock'] ?></small>
                            </div>

                            <form action="<?= BASE_URL ?>/cart/add" method="POST">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <?php if($p['stock'] > 0): ?>
                                    <button type="submit" class="btn btn-outline-pink w-100">
                                        <i class="bi bi-bag-plus-fill me-1"></i> Beli
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-secondary w-100" disabled>Stok Habis</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>