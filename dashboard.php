<?php
require_once __DIR__ . '/koneksi.php';
require_permission('dashboard');

$user = current_user();
$isAdmin = is_admin();
$isTeknisi = is_teknisi();
$isUser = is_user();

$where = '';
$params = [];

if ($isTeknisi) {
    $where = 'WHERE t.technician_id = :id';
    $params[':id'] = $user['id'];
} elseif ($isUser) {
    $where = 'WHERE t.user_id = :id';
    $params[':id'] = $user['id'];
}

$totalTickets = db()->prepare("SELECT COUNT(*) FROM tickets t $where");
$totalTickets->execute($params);
$totalTickets = $totalTickets->fetchColumn();

$statusList = ['Baru', 'Diproses', 'Selesai', 'Ditolak'];
$statusCounts = [];
foreach ($statusList as $status) {
    $statusWhere = $where !== '' ? "$where AND t.status = :status" : 'WHERE t.status = :status';
    $stmt = db()->prepare("SELECT COUNT(*) FROM tickets t $statusWhere");
    $stmt->execute(array_merge($params, [':status' => $status]));
    $statusCounts[$status] = $stmt->fetchColumn();
}

$latestStmt = db()->prepare(
    "SELECT t.*, c.name AS category_name, l.name AS location_name, u.name AS requester_name, tech.name AS technician_name
     FROM tickets t
     LEFT JOIN categories c ON t.category_id = c.id
     LEFT JOIN locations l ON t.location_id = l.id
     LEFT JOIN users u ON t.user_id = u.id
     LEFT JOIN users tech ON t.technician_id = tech.id
     $where
     ORDER BY t.created_at DESC
     LIMIT 6"
);
$latestStmt->execute($params);
$latestTickets = $latestStmt->fetchAll();

render_header('Dasbor', false);
?>
<div class="dashboard-page">
    <header class="top-navbar bg-white shadow-sm rounded-4 mb-4">
        <div class="container-fluid px-4 py-3 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 flex-wrap w-100">
                <nav class="nav nav-pills gap-2 flex-wrap">
                    <a class="nav-link rounded-pill px-3 py-2" href="index.php"><i class="fas fa-home me-1"></i> Beranda</a>
                    <a class="nav-link rounded-pill px-3 py-2 active" href="dashboard.php"><i class="fas fa-tachometer-alt me-1"></i> Dasbor</a>
                    <a class="nav-link rounded-pill px-3 py-2" href="buat-tiket.php"><i class="fas fa-plus-circle me-1"></i> Buat Tiket</a>
                    <a class="nav-link rounded-pill px-3 py-2" href="semua-tiket.php"><i class="fas fa-list-alt me-1"></i> Semua Tiket</a>
                    <a class="nav-link rounded-pill px-3 py-2" href="tiket-saya.php"><i class="fas fa-ticket-alt me-1"></i> Tiket Saya</a>
                    <div class="nav-item dropdown">
                        <button class="btn btn-sm btn-outline-secondary rounded-pill dropdown-toggle px-3" type="button" id="masterMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-cogs me-1"></i> Master
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="masterMenu">
                            <li><a class="dropdown-item" href="user.php">Data Pengguna</a></li>
                            <li><a class="dropdown-item" href="teknisi.php">Data Teknisi</a></li>
                            <li><a class="dropdown-item" href="lokasi.php">Data Lokasi</a></li>
                            <li><a class="dropdown-item" href="kategori.php">Data Kategori</a></li>
                        </ul>
                    </div>
                    <a class="nav-link rounded-pill px-3 py-2" href="laporan.php"><i class="fas fa-chart-bar me-1"></i> Laporan</a>
                </nav>
            </div>
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 w-100 w-lg-auto">
                <form class="search-form flex-grow-1" onsubmit="return false;">
                    <div class="input-group input-group-sm shadow-sm rounded-4 overflow-hidden border border-1 border-secondary border-opacity-10">
                        <span class="input-group-text bg-white border-0"><i class="fas fa-search text-secondary"></i></span>
                        <input id="searchBox" type="text" class="form-control border-0" placeholder="Cari tiket...">
                    </div>
                </form>
                <div class="dropdown profile-card rounded-4 shadow-sm bg-white border border-1 border-secondary border-opacity-10 px-3 py-2">
                    <button class="btn dropdown-toggle d-flex align-items-center gap-2 p-0 text-start w-100" type="button" id="profileMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                            <?= strtoupper(substr(htmlspecialchars($user['name'] ?? 'U'), 0, 2)) ?>
                        </div>
                        <div class="d-none d-sm-block text-start flex-grow-1">
                            <div class="fw-semibold mb-0"><?= htmlspecialchars($user['name'] ?? '') ?></div>
                            <small class="text-muted"><?= ucfirst(htmlspecialchars($user['role'] ?? '')) ?></small>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="profileMenuButton">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Edit Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
    <div class="container-fluid px-0">
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card rounded-4 shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <small class="text-uppercase text-muted">Total Tiket</small>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div>
                                <h2 class="mb-1"><?= number_format($totalTickets) ?></h2>
                                <p class="text-muted mb-0">Semua tiket pada sistem</p>
                            </div>
                            <span class="badge bg-primary rounded-pill py-2 px-3">
                                <i class="fas fa-ticket-alt"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card rounded-4 shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <small class="text-uppercase text-muted">Baru</small>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div>
                                <h2 class="mb-1"><?= number_format($statusCounts['Baru'] ?? 0) ?></h2>
                                <p class="text-muted mb-0">Menunggu diproses</p>
                            </div>
                            <span class="badge bg-info rounded-pill py-2 px-3">Baru</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card rounded-4 shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <small class="text-uppercase text-muted">Diproses</small>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div>
                                <h2 class="mb-1"><?= number_format($statusCounts['Diproses'] ?? 0) ?></h2>
                                <p class="text-muted mb-0">Sedang ditangani teknisi</p>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill py-2 px-3">Diproses</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card rounded-4 shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <small class="text-uppercase text-muted">Selesai</small>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div>
                                <h2 class="mb-1"><?= number_format($statusCounts['Selesai'] ?? 0) ?></h2>
                                <p class="text-muted mb-0">Tiket terselesaikan</p>
                            </div>
                            <span class="badge bg-success rounded-pill py-2 px-3">Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="card rounded-4 shadow-sm border-0">
            <div class="card-header bg-white border-0 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 py-3">
                <div>
                    <h5 class="mb-1">Tiket Terbaru</h5>
                    <p class="text-muted mb-0">Daftar tiket terbaru dengan status dan teknisi.</p>
                </div>
                <a href="buat-tiket.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-plus me-1"></i> Buat Tiket</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Teknisi</th>
                            <th>Oleh</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($latestTickets)): ?>
                            <tr><td colspan="8" class="text-center py-4">Belum ada tiket.</td></tr>
                        <?php else: ?>
                            <?php foreach ($latestTickets as $ticket): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ticket['id']) ?></td>
                                    <td><?= htmlspecialchars($ticket['title']) ?></td>
                                    <td><?= htmlspecialchars($ticket['category_name']) ?></td>
                                    <td><?= htmlspecialchars($ticket['location_name']) ?></td>
                                    <td><span class="badge rounded-pill bg-<?= $ticket['status'] === 'Selesai' ? 'success' : ($ticket['status'] === 'Diproses' ? 'warning text-dark' : ($ticket['status'] === 'Ditolak' ? 'danger' : 'info text-dark')) ?> py-2 px-3"><?= htmlspecialchars($ticket['status']) ?></span></td>
                                    <td><?= htmlspecialchars($ticket['technician_name'] ?? 'Belum') ?></td>
                                    <td><?= htmlspecialchars($ticket['requester_name']) ?></td>
                                    <td><a href="detail-tiket.php?id=<?= urlencode($ticket['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; background: #f1f4fb; }
    .dashboard-page { min-height: 100vh; }
    .top-navbar { border: 1px solid rgba(15, 23, 42, 0.06); }
    .brand-box { background: #ffffff; }
    .nav-link { color: #4b5563; }
    .nav-link.active, .nav-link:hover { color: #1d4ed8; background: rgba(59, 130, 246, 0.12); }
    .search-form .form-control { min-height: 44px; border: 0; }
    .profile-card { width: 100%; max-width: 320px; }
    .profile-card .avatar { font-size: 0.9rem; }
    .card { border: 1px solid rgba(15, 23, 42, 0.06); }
    .card-header { border-bottom: 1px solid rgba(15, 23, 42, 0.08); }
    .table thead th { border-bottom: 2px solid rgba(15, 23, 42, 0.08); }
    .table tbody tr:hover { background: rgba(15, 23, 42, 0.04); }
    .badge { font-size: 0.8rem; }
    .form-control-sm { min-height: 44px; }
    .btn-primary, .btn-outline-primary { min-width: 130px; }
    @media (max-width: 991px) {
        .top-navbar { padding: 1rem; }
        .profile-card { max-width: 100%; }
    }
</style>

<script>
    document.getElementById('searchBox')?.addEventListener('input', function(e){
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('table.table tbody tr').forEach(tr => {
            tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>

<?php
render_footer();
?>
