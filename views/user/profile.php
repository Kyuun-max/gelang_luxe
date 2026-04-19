<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<?php
    $role = strtolower($user['role_name'] ?? 'user'); 
    
    // Default (User Biasa)
    $badgeClass = 'bg-light text-muted border';
    $roleIcon   = '<i class="bi bi-person-heart"></i>';
    $roleLabel  = 'Member Setia';
    $headerColor = 'linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%)'; // Abu lembut

    // Jika Superadmin
    if ($role === 'superadmin') {
        $badgeClass = 'bg-warning text-dark shadow-sm border-warning'; 
        $roleIcon   = '<i class="bi bi-crown-fill"></i>';
        $roleLabel  = 'Super Owner';
        $headerColor = 'linear-gradient(135deg, #FFD700 0%, #FFA500 100%)'; // Emas
    } 
    // Jika Admin
    elseif ($role === 'admin') {
        $badgeClass = 'bg-info text-white shadow-sm border-info'; 
        $roleIcon   = '<i class="bi bi-shop"></i>';
        $roleLabel  = 'Admin Toko';
        $headerColor = 'linear-gradient(135deg, #0dcaf0 0%, #0d6efd 100%)'; // Biru
    }
?>

<style>
    .card-profile {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        background: white;
        transition: transform 0.3s;
    }
    .card-profile:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(214, 51, 132, 0.1);
    }
    
    /* Header Dekoratif */
    .profile-cover {
        height: 120px;
        background: <?= $headerColor ?>;
        position: relative;
    }
    /* Khusus User Biasa pakai Pink default */
    <?php if($role === 'user'): ?>
    .profile-cover { background: linear-gradient(135deg, #d63384 0%, #c21b6c 100%); }
    <?php endif; ?>

    .avatar-container {
        position: relative;
        width: 110px;
        height: 110px;
        margin: -60px auto 15px auto; /* Naik ke atas cover */
    }
    
    .avatar-circle {
        width: 100%; height: 100%;
        background-color: white;
        color: #d63384;
        font-size: 3rem;
        display: flex; 
        align-items: center; justify-content: center;
        border-radius: 50%;
        border: 5px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }
    
    .role-badge {
        font-size: 0.75rem;
        padding: 6px 16px;
        border-radius: 30px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: -15px; /* Nempel ke avatar */
        position: relative;
        z-index: 2;
        background-color: white; /* Fallback */
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 15px;
        border: 1px solid #eee;
        background-color: #fcfcfc;
    }
    .form-control:focus {
        background-color: white;
        border-color: #d63384;
        box-shadow: 0 0 0 4px rgba(214, 51, 132, 0.1);
    }

    .btn-pink {
        background-color: #d63384; color: white; border: none; 
        padding: 12px; font-weight: 600; border-radius: 12px;
        transition: 0.3s;
    }
    .btn-pink:hover { background-color: #b02a6b; color: white; transform: translateY(-2px); }
</style>

<div class="container my-5">
    
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php 
                if($_GET['msg']=='updated') echo "Profil berhasil diperbarui!";
                elseif($_GET['msg']=='2fa_enabled') echo "Keamanan 2FA Berhasil Diaktifkan!";
                elseif($_GET['msg']=='2fa_disabled') echo "Keamanan 2FA telah dimatikan.";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        
        <div class="col-lg-7">
            <div class="card card-profile h-100">
                
                <div class="profile-cover"></div>

                <div class="card-body px-4 pb-5 text-center">
                    
                    <div class="avatar-container">
                        <div class="avatar-circle">
                            <?= strtoupper(substr($user['username'], 0, 1)) ?>
                        </div>
                    </div>
                    
                    <span class="role-badge <?= $badgeClass ?>">
                        <?= $roleIcon ?> <?= $roleLabel ?>
                    </span>

                    <h5 class="fw-bold text-dark mt-3 mb-1"><?= htmlspecialchars($user['username']) ?></h5>
                    <p class="text-muted small mb-4"><?= htmlspecialchars($user['email']) ?></p>

                    <hr class="mb-4 mx-auto w-75 opacity-25">

                    <form action="<?= BASE_URL ?>/user/update" method="POST" class="text-start px-md-3">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold ms-1">NAMA LENGKAP</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                            </div>
                        </div>
                        
                        <?php if($role === 'admin' || $role === 'superadmin'): ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold ms-1">NAMA TOKO</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shop"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0 bg-light" value="<?= htmlspecialchars($user['store_name'] ?? '-') ?>" readonly>
                            </div>
                            <small class="text-muted fst-italic ms-1" style="font-size: 0.75rem">*Hubungi Superadmin untuk ubah nama toko</small>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold ms-1">EMAIL LOGIN</label>
                            <input type="email" class="form-control bg-light text-muted" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold ms-1">GANTI PASSWORD</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="new-password">
                            <small class="text-muted ms-1" style="font-size: 0.75rem">Biarkan kosong jika tidak ingin mengubah password.</small>
                        </div>

                        <button type="submit" class="btn btn-pink w-100 shadow-sm">
                            <i class="bi bi-save2-fill me-2"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-profile h-100">
                <div class="profile-cover d-flex align-items-center ps-4" style="background: linear-gradient(135deg, #212529 0%, #343a40 100%); height: 80px;">
                    <h5 class="mb-0 text-white fw-bold"><i class="bi bi-shield-check me-2"></i> Pusat Keamanan</h5>
                </div>
                
                <div class="card-body p-4 d-flex flex-column justify-content-center text-center">
                    
                    <div class="my-3">
                        <div class="d-inline-block p-4 rounded-circle bg-light mb-3">
                            <i class="bi bi-phone-vibrate-fill text-dark" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Two-Factor Authentication</h5>
                        <p class="text-muted small mx-auto" style="max-width: 80%;">
                            Tambahkan lapisan keamanan ekstra. Kode unik akan diminta dari HP Anda setiap kali login.
                        </p>
                    </div>

                    <div class="card bg-light border-0 rounded-4 p-3 mb-4 text-start">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <small class="text-dark fw-semibold">Melindungi dari pencurian password</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <small class="text-dark fw-semibold">Notifikasi login mencurigakan</small>
                        </div>
                    </div>

                    <div class="mt-auto">
                        <?php if($user['is_2fa_enabled']): ?>
                            <div class="alert alert-success py-2 mb-3 border-0 bg-success bg-opacity-10 text-success fw-bold">
                                <i class="bi bi-shield-fill-check me-2"></i> STATUS: AKTIF
                            </div>
                            <a href="<?= BASE_URL ?>/user/disable2fa" class="btn btn-outline-danger w-100 rounded-pill fw-bold" onclick="return confirm('Yakin ingin mematikan 2FA? Akun Anda akan menjadi kurang aman.')">
                                Matikan 2FA
                            </a>
                        <?php else: ?>
                            <div class="alert alert-secondary py-2 mb-3 border-0 bg-secondary bg-opacity-10 text-muted small">
                                Status: <strong>Tidak Aktif</strong>
                            </div>
                            <a href="<?= BASE_URL ?>/user/setup2fa" class="btn btn-dark w-100 rounded-pill py-2 fw-bold shadow-sm">
                                <i class="bi bi-qr-code-scan me-2"></i> Aktifkan Sekarang
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>