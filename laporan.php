<?php
require_once __DIR__ . '/koneksi.php';
require_permission('laporan');

$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$status = $_GET['status'] ?? '';

$query = 'SELECT t.*, c.name AS category_name, l.name AS location_name, u.name AS requester_name, tech.name AS technician_name
          FROM tickets t
          LEFT JOIN categories c ON t.category_id = c.id
          LEFT JOIN locations l ON t.location_id = l.id
          LEFT JOIN users u ON t.user_id = u.id
          LEFT JOIN users tech ON t.technician_id = tech.id
          WHERE 1=1';
$params = [];

if ($startDate) {
    $query .= ' AND t.created_at >= :start_date';
    $params[':start_date'] = $startDate . ' 00:00:00';
}
if ($endDate) {
    $query .= ' AND t.created_at <= :end_date';
    $params[':end_date'] = $endDate . ' 23:59:59';
}
if ($status) {
    $query .= ' AND t.status = :status';
    $params[':status'] = $status;
}

$query .= ' ORDER BY t.created_at DESC';
$tickets = db()->prepare($query);
$tickets->execute($params);
$tickets = $tickets->fetchAll();

render_header('Laporan Tiket');
?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Filter Laporan</h5>
            <small class="text-muted">Pilih rentang tanggal dan status untuk rekap tiket.</small>
        </div>
        <a href="cetak-laporan.php?start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>&status=<?= urlencode($status) ?>" class="btn btn-sm btn-outline-primary">Cetak Laporan</a>
    </div>
    <div class="card-body">
        <form method="get" class="row gx-3 gy-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($startDate) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($endDate) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <?php foreach (['Baru', 'Diproses', 'Selesai', 'Ditolak'] as $statusOption): ?>
                        <option value="<?= $statusOption ?>" <?= $status === $statusOption ? 'selected' : '' ?>><?= $statusOption ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Hasil Rekap</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Teknisi</th>
                    <th>Dibuat</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($tickets)): ?>
                    <tr><td colspan="7" class="text-center py-4">Tidak ada data dengan filter tersebut.</td></tr>
                <?php else: ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?= htmlspecialchars($ticket['id']) ?></td>
                            <td><?= htmlspecialchars($ticket['title']) ?></td>
                            <td><?= htmlspecialchars($ticket['status']) ?></td>
                            <td><?= htmlspecialchars($ticket['category_name']) ?></td>
                            <td><?= htmlspecialchars($ticket['location_name']) ?></td>
                            <td><?= htmlspecialchars($ticket['technician_name'] ?? 'Belum') ?></td>
                            <td><?= htmlspecialchars($ticket['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php render_footer();
