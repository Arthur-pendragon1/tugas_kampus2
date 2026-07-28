<?php
require_once __DIR__ . '/koneksi.php';
require_permission('semua_tiket');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['assign_ticket']) && !empty($_POST['technician_id'])) {
        $stmt = db()->prepare('UPDATE tickets SET technician_id = :tech_id, updated_at = NOW() WHERE id = :ticket_id');
        $stmt->execute([':tech_id' => (int)$_POST['technician_id'], ':ticket_id' => (int)$_POST['assign_ticket']]);
        set_flash('success', 'Tiket berhasil ditugaskan.');
        redirect('semua-tiket.php');
    }
    if (!empty($_POST['status_ticket']) && !empty($_POST['status'])) {
        $status = sanitize($_POST['status']);
        $allowed = ['Baru', 'Diproses', 'Selesai', 'Ditolak'];
        if (in_array($status, $allowed, true)) {
            $stmt = db()->prepare('UPDATE tickets SET status = :status, updated_at = NOW() WHERE id = :ticket_id');
            $stmt->execute([':status' => $status, ':ticket_id' => (int)$_POST['status_ticket']]);
            set_flash('success', 'Status tiket berhasil diperbarui.');
        }
        redirect('semua-tiket.php');
    }
}

$technicians = db()->prepare('SELECT id, name FROM users WHERE role = :role AND status = :status ORDER BY name');
$technicians->execute([':role' => 'teknisi', ':status' => 'active']);
$technicians = $technicians->fetchAll();

$tickets = db()->query(
    'SELECT t.*, c.name AS category_name, l.name AS location_name, u.name AS requester_name, tech.name AS technician_name
     FROM tickets t
     LEFT JOIN categories c ON t.category_id = c.id
     LEFT JOIN locations l ON t.location_id = l.id
     LEFT JOIN users u ON t.user_id = u.id
     LEFT JOIN users tech ON t.technician_id = tech.id
     ORDER BY t.created_at DESC'
)->fetchAll();

render_header('Semua Tiket', false);
?>
<div class="dashboard-page">
    <header class="top-navbar bg-white shadow-sm rounded-4 mb-4">
        <div class="container-fluid px-4 py-3 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 flex-wrap w-100">
                <nav class="nav nav-pills gap-2 flex-wrap">
                    <a class="nav-link rounded-pill px-3 py-2" href="index.php"><i class="fas fa-home me-1"></i> Beranda</a>
                    <a class="nav-link rounded-pill px-3 py-2" href="dashboard.php"><i class="fas fa-tachometer-alt me-1"></i> Dasbor</a>
                    <a class="nav-link rounded-pill px-3 py-2" href="buat-tiket.php"><i class="fas fa-plus-circle me-1"></i> Buat Tiket</a>
                    <a class="nav-link rounded-pill px-3 py-2 active" href="semua-tiket.php"><i class="fas fa-list-alt me-1"></i> Semua Tiket</a>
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
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0">Daftar Semua Tiket</h4>
                    <small class="text-muted">Kelola tiket masuk dan tindakan</small>
                </div>
                <a href="laporan.php" class="btn btn-outline-secondary"><i class="fas fa-file-alt me-1"></i> Laporan</a>
            </div>

            <div class="card rounded-4 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Teknisi</th>
                                <th>Oleh</th>
                                <th>Terakhir</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($tickets)): ?>
                                <tr><td colspan="7" class="text-center py-4">Belum ada tiket.</td></tr>
                            <?php else: ?>
                                <?php foreach ($tickets as $ticket): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($ticket['id']) ?></td>
                                        <td><a href="detail-tiket.php?id=<?= urlencode($ticket['id']) ?>"><?= htmlspecialchars($ticket['title']) ?></a></td>
                                        <td><span class="badge bg-<?= $ticket['status'] === 'Selesai' ? 'success' : ($ticket['status'] === 'Diproses' ? 'warning' : ($ticket['status'] === 'Ditolak' ? 'danger' : 'info')) ?>"><?= htmlspecialchars($ticket['status']) ?></span></td>
                                        <td><?= htmlspecialchars($ticket['technician_name'] ?? 'Belum') ?></td>
                                        <td><?= htmlspecialchars($ticket['requester_name']) ?></td>
                                        <td><?= htmlspecialchars($ticket['updated_at'] ?: $ticket['created_at']) ?></td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="detail-tiket.php?id=<?= urlencode($ticket['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#assignModal" data-ticket="<?= $ticket['id'] ?>">Assign</button>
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
    </main>
</div>

<div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignModalLabel">Tugaskan Teknisi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="assign_ticket" id="assign_ticket_id">
                <div class="mb-3">
                    <label class="form-label">Pilih Teknisi</label>
                    <select name="technician_id" class="form-select" required>
                        <option value="">Pilih teknisi</option>
                        <?php foreach ($technicians as $tech): ?>
                            <option value="<?= $tech['id'] ?>"><?= htmlspecialchars($tech['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tugaskan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const assignModal = document.getElementById('assignModal');
    assignModal?.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const ticketId = button.getAttribute('data-ticket');
        document.getElementById('assign_ticket_id').value = ticketId;
    });
</script>

<?php render_footer(); ?>
