<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= SITE_NAME ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        
        /* NAVBAR STYLES */
        .navbar-luxe {
            background-color: #ffffff;
            box-shadow: 0 4px 20px rgba(214, 51, 132, 0.08);
            padding-top: 0.8rem; padding-bottom: 0.8rem;
        }
        .brand-logo {
            color: #d63384 !important; font-weight: 700; font-size: 1.4rem;
        }
        .nav-link-custom {
            color: #555 !important; font-weight: 500; transition: all 0.3s; margin: 0 5px;
        }
        .nav-link-custom:hover, .nav-link-custom.active { color: #d63384 !important; }
        
        /* SEARCH BAR */
        .search-form { width: 100%; max-width: 400px; }
        .search-form .form-control {
            border-radius: 20px 0 0 20px;
            border: 1px solid #ffe6f2;
            background-color: #fff0f5;
            padding-left: 15px;
            font-size: 0.9rem;
        }
        .search-form .form-control:focus {
            background-color: #fff; border-color: #d63384; box-shadow: none;
        }
        .search-form .btn-search {
            border-radius: 0 20px 20px 0;
            background-color: #d63384; color: white; border: 1px solid #d63384;
        }
        .search-form .btn-search:hover { background-color: #b02a6b; }

        /* BUTTONS & BADGES */
        .badge-pink { background-color: #d63384; color: white; }
        .btn-pink-filled {
            background-color: #d63384; color: white; border-radius: 50px;
            padding: 0.4rem 1.2rem; font-weight: 600; border: 2px solid #d63384; transition: all 0.3s;
        }
        .btn-pink-filled:hover { background-color: #b02a6b; border-color: #b02a6b; color: white; }
        
        .dropdown-menu-luxe {
            border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); padding: 10px;
        }
        .dropdown-item:hover { background-color: #fff0f5; color: #d63384; border-radius: 8px; }

        /* --- CSS KHUSUS MOBILE (RESPONSIVE) --- */
        @media (max-width: 991px) {
            .navbar-brand { font-size: 1.2rem; }
            
            /* Search bar full width di mobile */
            .search-form { max-width: 100%; margin: 10px 0; }
            
            /* Tombol login/register jadi block di mobile */
            .nav-item .btn { width: 100%; margin-top: 5px; text-align: center; }
            
            /* Menu dropdown user tampil flat di mobile */
            .dropdown-menu-luxe { box-shadow: none; border: 1px solid #eee; background-color: #fafafa; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<?php if (!isset($hideNavbar) || $hideNavbar === false): ?>

<nav class="navbar navbar-expand-lg navbar-luxe sticky-top">
  <div class="container">
    
    <a class="navbar-brand brand-logo d-flex align-items-center" href="<?= BASE_URL ?>">
        <i class="bi bi-gem me-2"></i> <?= SITE_NAME ?>
    </a>
    
    <div class="d-flex align-items-center order-lg-3 ms-auto">
        <a class="nav-link position-relative me-3 d-lg-none" href="<?= BASE_URL ?>/cart/view" style="color: #555;">
            <i class="bi bi-bag-heart-fill fs-4"></i>
            <?php $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
            <?php if($cartCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-pink" style="font-size: 0.6rem;">
                    <?= $cartCount ?>
                </span>
            <?php endif; ?>
        </a>

        <button class="navbar-toggler border-0 p-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
             <i class="bi bi-list fs-1" style="color: #d63384;"></i>
        </button>
    </div>
    
    <div class="collapse navbar-collapse order-lg-2" id="navbarNav">
      
      <form class="d-flex search-form mx-auto" action="<?= BASE_URL ?>/home" method="GET">
          <input class="form-control" type="search" name="q" placeholder="Cari gelang cantik..." aria-label="Search" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
          <button class="btn btn-search" type="submit"><i class="bi bi-search"></i></button>
      </form>

      <ul class="navbar-nav ms-auto align-items-center mt-2 mt-lg-0">
        
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="<?= BASE_URL ?>/home">Beranda</a>
        </li>

        <li class="nav-item me-2 d-none d-lg-block">
            <a class="nav-link nav-link-custom position-relative" href="<?= BASE_URL ?>/cart/view">
                <i class="bi bi-bag-heart-fill fs-5"></i>
                <?php if($cartCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-pink">
                        <?= $cartCount ?>
                    </span>
                <?php endif; ?>
            </a>
        </li>

        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item dropdown ms-lg-2 w-100 w-lg-auto">
                <a class="nav-link nav-link-custom dropdown-toggle d-flex align-items-center py-2" href="#" role="button" data-bs-toggle="dropdown">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2 text-white" 
                         style="width: 32px; height: 32px; background-color: #d63384; font-size: 0.9rem;">
                         <?= strtoupper(substr($_SESSION['user'], 0, 1)) ?>
                    </div>
                    <?= htmlspecialchars(substr($_SESSION['user'], 0, 10)) ?>
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-luxe slideIn w-100">
                    
                    <?php if($_SESSION['role'] == 'superadmin'): ?>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/superadmin/dashboard"><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard Owner</a></li>
                    <?php endif; ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard"><i class="bi bi-shop text-primary me-2"></i> Dashboard Toko</a></li>
                    <?php endif; ?>

                    <li><hr class="dropdown-divider"></li>
                    
                    <li>
                        <a class="dropdown-item" href="<?= BASE_URL ?>/user/profile">
                            <i class="bi bi-person-circle me-2" style="color: #d63384;"></i> Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= BASE_URL ?>/order/history">
                            <i class="bi bi-clock-history me-2" style="color: #d63384;"></i> Riwayat Pesanan
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item d-flex gap-2 mt-2 mt-lg-0 ms-lg-2">
                <a class="btn btn-outline-secondary btn-sm flex-fill border-0 fw-bold py-2" href="<?= BASE_URL ?>/auth/login" style="color:#d63384">Masuk</a>
                <a class="btn btn-pink-filled btn-sm flex-fill shadow-sm py-2" href="<?= BASE_URL ?>/auth/register">Daftar</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?php endif; ?>

<main class="flex-grow-1">