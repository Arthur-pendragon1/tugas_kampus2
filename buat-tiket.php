<?php
require_once __DIR__ . '/koneksi.php';
require_permission('buat_tiket');

$user = current_user();
$categories = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$locations = db()->query('SELECT * FROM locations ORDER BY name')->fetchAll();
$errorMessages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $locationId = (int)($_POST['location_id'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $attachment = upload_file($_FILES['attachment'] ?? []);

    if ($title === '') {
        $errorMessages[] = 'Judul tiket wajib diisi.';
    }
    if ($categoryId <= 0) {
        $errorMessages[] = 'Kategori wajib dipilih.';
    }
    if ($locationId <= 0) {
        $errorMessages[] = 'Lokasi wajib dipilih.';
    }
    if ($description === '') {
        $errorMessages[] = 'Deskripsi masalah wajib diisi.';
    }

    if (empty($errorMessages)) {
        $stmt = db()->prepare('INSERT INTO tickets (title, category_id, location_id, user_id, description, attachment, status, created_at) VALUES (:title, :category, :location, :user, :description, :attachment, :status, NOW())');
        $stmt->execute([
            ':title' => $title,
            ':category' => $categoryId,
            ':location' => $locationId,
            ':user' => $user['id'],
            ':description' => $description,
            ':attachment' => $attachment,
            ':status' => 'Baru',
        ]);

        set_flash('success', 'Tiket berhasil dibuat.');
        redirect('tiket-saya.php');
    }
}

render_header('Buat Tiket', false);
?>
<div class="dashboard-page">
    <div class="container-fluid px-0">
        <div class="py-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="h4 mb-1">Buat Tiket Baru</h2>
                    <p class="text-muted mb-0">Silakan isi data tiket untuk melaporkan masalah IT.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="tiket-saya.php" class="btn btn-outline-secondary btn-sm">Ke Tiket Saya</a>
                    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Kembali ke Dasbor</a>
                </div>
            </div>

            <?php if (!empty($errorMessages)): ?>
                <div class="alert alert-danger rounded-4 shadow-sm">
                    <ul class="mb-0">
                        <?php foreach ($errorMessages as $message): ?>
                            <li><?= htmlspecialchars($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card rounded-4 shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control form-control-lg rounded-3" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select name="category_id" class="form-select rounded-3" required>
                                    <option value="">Pilih kategori</option>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= $c['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lokasi</label>
                                <select name="location_id" class="form-select rounded-3" required>
                                    <option value="">Pilih lokasi</option>
                                    <?php foreach ($locations as $l): ?>
                                        <option value="<?= $l['id'] ?>" <?= (isset($_POST['location_id']) && $_POST['location_id'] == $l['id']) ? 'selected' : '' ?>><?= htmlspecialchars($l['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control rounded-3" rows="8" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Lampiran (opsional)</label>
                            <input type="file" name="attachment" class="form-control rounded-3">
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="tiket-saya.php" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Kirim Tiket</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-page { min-height: 100vh; }
    .card { border: 1px solid rgba(15, 23, 42, 0.06); }
    .form-control, .form-select { border-radius: 1rem; }
</style>

<?php render_footer(); ?>
