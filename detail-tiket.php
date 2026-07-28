<?php
require_once __DIR__ . '/koneksi.php';
require_permission('detail_tiket');

$ticketId = (int)($_GET['id'] ?? 0);
if ($ticketId <= 0) {
    set_flash('danger', 'Tiket tidak ditemukan.');
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = sanitize($_POST['note'] ?? '');
    $status = sanitize($_POST['status'] ?? '');
    $addNote = !empty($_POST['add_note']);

    if ($addNote && $note !== '') {
        db()->prepare('INSERT INTO ticket_logs (ticket_id, user_id, note, status, created_at) VALUES (:ticket_id, :user_id, :note, :status, NOW())')
            ->execute([
                ':ticket_id' => $ticketId,
                ':user_id' => current_user()['id'],
                ':note' => $note,
                ':status' => $status ?: null,
            ]);
        set_flash('success', 'Catatan berhasil ditambahkan.');
    }

    if (!empty($_POST['update_status'])) {
        $status = sanitize($_POST['status'] ?? '');
        $allowed = ['Baru', 'Diproses', 'Selesai', 'Ditolak'];
        if (in_array($status, $allowed, true)) {
            db()->prepare('UPDATE tickets SET status = :status, updated_at = NOW() WHERE id = :ticket_id')
                ->execute([':status' => $status, ':ticket_id' => $ticketId]);
            set_flash('success', 'Status tiket diperbarui.');
        }
    }
    redirect('detail-tiket.php?id=' . $ticketId);
}

$ticket = db()->prepare(
    'SELECT t.*, c.name AS category_name, l.name AS location_name, u.name AS requester_name, tech.name AS technician_name
     FROM tickets t
     LEFT JOIN categories c ON t.category_id = c.id
     LEFT JOIN locations l ON t.location_id = l.id
     LEFT JOIN users u ON t.user_id = u.id
     LEFT JOIN users tech ON t.technician_id = tech.id
     WHERE t.id = :id LIMIT 1'
);
$ticket->execute([':id' => $ticketId]);
$ticket = $ticket->fetch();

if (!$ticket) {
    set_flash('danger', 'Tiket tidak ditemukan.');
    redirect('dashboard.php');
}

$logs = db()->prepare('SELECT l.*, u.name AS author_name FROM ticket_logs l JOIN users u ON l.user_id = u.id WHERE l.ticket_id = :ticket_id ORDER BY l.created_at DESC');
$logs->execute([':ticket_id' => $ticketId]);
$logs = $logs->fetchAll();

render_header('Detail Tiket');
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?= htmlspecialchars($ticket['title']) ?></h5>
                <span class="badge bg-<?= $ticket['status'] === 'Selesai' ? 'success' : ($ticket['status'] === 'Diproses' ? 'warning' : ($ticket['status'] === 'Ditolak' ? 'danger' : 'info')) ?>"><?= htmlspecialchars($ticket['status']) ?></span>
            </div>
            <div class="card-body">
                <p><strong>Kategori:</strong> <?= htmlspecialchars($ticket['category_name']) ?></p>
                <p><strong>Lokasi:</strong> <?= htmlspecialchars($ticket['location_name']) ?></p>
                <p><strong>Oleh:</strong> <?= htmlspecialchars($ticket['requester_name']) ?></p>
                <p><strong>Teknisi:</strong> <?= htmlspecialchars($ticket['technician_name'] ?? 'Belum ditugaskan') ?></p>
                <p><strong>Deskripsi:</strong></p>
                <p><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
                <?php if ($ticket['attachment']): ?>
                    <p><strong>Lampiran:</strong> <a href="uploads/<?= htmlspecialchars($ticket['attachment']) ?>" target="_blank">Lihat file</a></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0">Riwayat & Catatan Pengerjaan</h6>
            </div>
            <div class="card-body">
                <?php if (empty($logs)): ?>
                    <div class="text-muted">Belum ada catatan pengerjaan.</div>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between">
                                <div><strong><?= htmlspecialchars($log['author_name']) ?></strong></div>
                                <div class="text-muted small"><?= htmlspecialchars($log['created_at']) ?></div>
                            </div>
                            <?php if ($log['status']): ?>
                                <div class="mb-2"><span class="badge bg-info">Status: <?= htmlspecialchars($log['status']) ?></span></div>
                            <?php endif; ?>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($log['note'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0">Tindakan</h6>
            </div>
            <div class="card-body">
                <form method="post" class="mb-3">
                    <div class="mb-3">
                        <label class="form-label">Ubah Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['Baru','Diproses','Selesai','Ditolak'] as $statusOption): ?>
                                <option value="<?= $statusOption ?>" <?= $ticket['status'] === $statusOption ? 'selected' : '' ?>><?= $statusOption ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary w-100">Perbarui Status</button>
                </form>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Tambahkan Catatan</label>
                        <textarea name="note" class="form-control" rows="4" required></textarea>
                    </div>
                    <input type="hidden" name="status" value="<?= htmlspecialchars($ticket['status']) ?>">
                    <button type="submit" name="add_note" class="btn btn-outline-primary w-100">Tambahkan Catatan</button>
                </form>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0">Informasi Lainnya</h6>
            </div>
            <div class="card-body">
                <p><strong>Dibuat:</strong><br><?= htmlspecialchars($ticket['created_at']) ?></p>
                <p><strong>Terakhir diperbarui:</strong><br><?= htmlspecialchars($ticket['updated_at'] ?: $ticket['created_at']) ?></p>
                <a href="semua-tiket.php" class="btn btn-secondary w-100">Kembali ke Semua Tiket</a>
            </div>
        </div>
    </div>
</div>
<?php
render_footer();
