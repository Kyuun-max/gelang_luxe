<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php'; ?>
<?php
// Konversi object Users menjadi array jika yang dikirim adalah object kumpulan data
if (is_object($users) && method_exists($users, 'fetchAll')) {
    $users = $users->fetchAll(PDO::FETCH_ASSOC);
} elseif (is_object($users) && property_exists($users, 'data')) {
    $users = $users->data; // Sesuaikan jika objek Anda membungkus array di dalam properti
} else {
    $users = (array) $users; // Type casting paksa jika objeknya iterable
}
?>
<style>
    .card-dash {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.08);
        transition: transform 0.3s;
    }
    .card-dash:hover {
        transform: translateY(-5px);
    }
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .bg-pink-soft { background-color: #fff0f5; color: #d63384; }
    .bg-purple-soft { background-color: #f3e5f5; color: #9c27b0; }
    
    .table-header-pink {
        background-color: #d63384;
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 1rem 1.5rem;
    }
    
    .table-luxe thead th {
        background-color: #f8f9fa;
        color: #666;
        font-weight: 600;
        border-bottom: 2px solid #eee;
        font-size: 0.85rem;
        text-transform: uppercase;
    }
    
    .log-time {
        font-size: 0.8rem;
        color: #888;
    }
    .ip-badge {
        background-color: #eef2f7;
        color: #555;
        padding: 2px 8px;
        border-radius: 4px;
        font-family: monospace;
        font-size: 0.8rem;
    }
</style>

<div class="container mt-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Dashboard Overview</h2>
            <p class="text-muted small">Selamat datang kembali, Superadmin.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light shadow-sm text-pink"><i class="bi bi-download"></i> Report</button>
            <a href="<?= BASE_URL ?>/superadmin/users" class="btn btn-pink-filled shadow-sm" style="background-color: #d63384; color: white; border-radius: 10px;">
                <i class="bi bi-people-fill me-1"></i> Manage Users
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-dash h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-pink-soft me-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Pengguna</h6>
                        <h3 class="fw-bold mb-0 text-dark">
                            <?= isset($stats['users']) ? $stats['users'] : count($users) ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card card-dash h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-purple-soft me-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Produk</h6>
                        <h3 class="fw-bold mb-0 text-dark">
                            <?= isset($stats['products']) ? $stats['products'] : '-' ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        
        <div class="col-lg-7 mb-4">
            <div class="card card-dash border-0">
                <div class="table-header-pink d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-activity me-2"></i> Audit Logs</h5>
                    <span class="badge bg-white text-pink" style="color:#d63384">10 Terakhir</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-luxe table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Activity</th>
                                    <th>User ID</th>
                                    <th>IP Address</th>
                                    <th class="text-end pe-4">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($logs)): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada log aktivitas.</td></tr>
                                <?php else: ?>
                                    <?php foreach($logs as $log): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-dark">
                                                <?= htmlspecialchars($log['action'] ?? $log['activity'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-light text-dark border">ID: <?= $log['user_id'] ?></span>
                                        </td>
                                        <td>
                                            <span class="ip-badge"><?= $log['ip_address'] ?></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="log-time">
                                                <i class="bi bi-clock me-1"></i>
                                                <?= date('d M, H:i', strtotime($log['created_at'])) ?>
                                            </div>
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

        <div class="col-lg-5 mb-4">
            <div class="card card-dash border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0" style="color: #d63384;">Pengguna Terbaru</h5>
                    <a href="<?= BASE_URL ?>/analytics" class="btn btn-sm shadow-sm text-white" style="background:#d63384; border-radius:8px;">
                        <i class="bi bi-bar-chart-line-fill me-1"></i> Analytics
                    </a>    
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">User</th>
                                    <th>Role</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $previewUsers = array_slice($users, 0, 5); 
                                foreach($previewUsers as $u): 
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($u['username']) ?>&background=random&size=32" class="rounded-circle me-2">
                                            <div>
                                                <div class="fw-bold small"><?= htmlspecialchars($u['username']) ?></div>
                                                <div class="text-muted small" style="font-size: 0.75rem;"><?= htmlspecialchars($u['email']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                        // Pengecekan dimodifikasi agar mendukung role_id (database asli) maupun string role_name
                                        $userRole = $u['role_id'] ?? $u['role_name'] ?? 3;
                                        if($userRole == 1 || $userRole === 'superadmin'): 
                                        ?>
                                            <span class="badge bg-dark">Owner</span>
                                        <?php elseif($userRole == 2 || $userRole === 'admin'): ?>
                                            <span class="badge bg-info text-dark">Seller</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary opacity-50">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="<?= BASE_URL ?>/superadmin/users" class="btn btn-sm btn-light text-muted" title="Detail">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center border-0 py-3">
                    <a href="<?= BASE_URL ?>/superadmin/users" class="text-decoration-none fw-bold" style="color: #d63384;">
                        Lihat Semua User <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>