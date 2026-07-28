<?php
require_once __DIR__ . '/koneksi.php';
require_permission('tiket_saya');

$tickets = db()->prepare(
    'SELECT t.*, c.name AS category_name, l.name AS location_name, tech.name AS technician_name
     FROM tickets t
     LEFT JOIN categories c ON t.category_id = c.id
     LEFT JOIN locations l ON t.location_id = l.id
     LEFT JOIN users tech ON t.technician_id = tech.id
     WHERE t.user_id = :user_id
     ORDER BY t.created_at DESC'
);
$tickets->execute([':user_id' => current_user()['id']]);
$tickets = $tickets->fetchAll();

render_header('Tiket Saya');
?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
        <div>
            <h5 class="mb-0">Daftar Tiket Saya</h5>
            <small class="text-muted">Semua tiket yang Anda buat.</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="dashboard.php" class="btn btn-sm btn-outline-secondary no-print"><i class="fas fa-arrow-left me-1"></i> Kembali ke Dasbor</a>
            <a href="buat-tiket.php" class="btn btn-sm btn-primary no-print"><i class="fas fa-plus me-1"></i> Buat Tiket Baru</a>
        </div>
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
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($tickets)): ?>
                    <tr><td colspan="7" class="text-center py-4">Anda belum memiliki tiket.</td></tr>
                <?php else: ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?= htmlspecialchars($ticket['id']) ?></td>
                            <td><a href="detail-tiket.php?id=<?= urlencode($ticket['id']) ?>"><?= htmlspecialchars($ticket['title']) ?></a></td>
                            <td><?= htmlspecialchars($ticket['category_name']) ?></td>
                            <td><?= htmlspecialchars($ticket['location_name']) ?></td>
                            <td><span class="badge bg-<?= $ticket['status'] === 'Selesai' ? 'success' : ($ticket['status'] === 'Diproses' ? 'warning' : ($ticket['status'] === 'Ditolak' ? 'danger' : 'info')) ?>"><?= htmlspecialchars($ticket['status']) ?></span></td>
                            <td><?= htmlspecialchars($ticket['technician_name'] ?? 'Belum') ?></td>
                            <td><a href="detail-tiket.php?id=<?= urlencode($ticket['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
render_footer();
