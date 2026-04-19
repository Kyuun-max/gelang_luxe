<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>

<style>
    .card-luxe {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(214, 51, 132, 0.1);
    }
    .card-header-pink {
        background: linear-gradient(135deg, #d63384 0%, #b02a6b 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 1.5rem;
    }
    .table-luxe thead th {
        background-color: #fff0f5; /* Pink sangat muda */
        color: #d63384;
        font-weight: 700;
        border-bottom: 2px solid #ffdeeb;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .table-luxe tbody tr:hover {
        background-color: #fffafc; /* Efek hover pink tipis */
    }
    .btn-pink-outline {
        color: #d63384;
        border: 1px solid #d63384;
        transition: all 0.3s;
    }
    .btn-pink-outline:hover {
        background-color: #d63384;
        color: white;
    }
    /* Badge Custom */
    .badge-role {
        background-color: #e2e6ea;
        color: #495057;
        font-weight: 500;
        border: 1px solid #ced4da;
    }
</style>

<div class="container mt-4 mb-5">
    
    <div class="card card-luxe">
        
        <div class="card-header card-header-pink d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2"></i> Manajemen User</h4>
                <p class="mb-0 small text-white-50">Kelola akses dan status pengguna sistem.</p>
            </div>
            <a href="<?= BASE_URL ?>/superadmin/dashboard" class="btn btn-light text-pink fw-bold shadow-sm" style="color: #d63384;">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-luxe table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status Akun</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td class="ps-4 text-muted">#<?= $u['id'] ?></td>
                            
                            <td class="fw-bold text-dark">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($u['username']) ?>&background=random&size=32" class="rounded-circle me-2" width="32" height="32">
                                <?= htmlspecialchars($u['username']) ?>
                            </td>
                            
                            <td class="text-secondary">
                                <?= htmlspecialchars($u['email']) ?>
                            </td>
                            
                            <td>
                                <span class="badge badge-role rounded-pill px-3 py-2">
                                    <?= ucfirst($u['role_name']) ?>
                                </span>
                            </td>
                            
                            <td>
                                <?php if($u['is_blocked_until'] && strtotime($u['is_blocked_until']) > time()): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">
                                        <i class="bi bi-lock-fill me-1"></i> Blocked
                                    </span>
                                    <div class="small text-danger mt-1" style="font-size: 0.7rem;">
                                        Until: <?= date('d M H:i', strtotime($u['is_blocked_until'])) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                        <i class="bi bi-check-circle-fill me-1"></i> Active
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="text-end pe-4">
                                <?php if($u['is_blocked_until'] && strtotime($u['is_blocked_until']) > time()): ?>
                                    <a href="<?= BASE_URL ?>/superadmin/unblockUser/<?= $u['id'] ?>" 
                                       class="btn btn-sm btn-outline-success" 
                                       title="Buka Blokir">
                                        <i class="bi bi-unlock-fill"></i> Unblock
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/superadmin/blockUser/<?= $u['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Yakin ingin memblokir user ini selama 100 tahun?');"
                                       title="Blokir User">
                                        <i class="bi bi-ban"></i> Block
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($users)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data user lain.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-muted small ps-4 py-3 border-top-0 rounded-bottom-4">
            Total User: <strong><?= count($users) ?></strong>
        </div>
    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>