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

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        @media print { .no-print { display: none !important; } }
        body { padding: 20px; }
        .report-header { margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="report-header mb-4">
    <h1 class="h4">Laporan Tiket</h1>
    <p class="text-muted mb-1">Rentang: <?= htmlspecialchars($startDate ?: 'Semua') ?> - <?= htmlspecialchars($endDate ?: 'Semua') ?></p>
    <p class="text-muted">Status: <?= htmlspecialchars($status ?: 'Semua') ?></p>
</div>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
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
            <tr><td colspan="7" class="text-center py-4">Tidak ada data.</td></tr>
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
<div class="no-print mt-4">
    <button class="btn btn-primary" onclick="window.print()">Cetak</button>
    <a href="laporan.php" class="btn btn-secondary">Kembali</a>
</div>
</body>
</html>
