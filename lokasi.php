<?php
require_once __DIR__ . '/koneksi.php';
require_permission('master_lokasi');

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['id'])) {
    db()->prepare('DELETE FROM locations WHERE id = :id')->execute([':id' => (int)$_GET['id']]);
    set_flash('success', 'Lokasi berhasil dihapus.');
    redirect('lokasi.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if (!$name) {
        set_flash('danger', 'Nama lokasi wajib diisi.');
    } else {
        if ($id > 0) {
            db()->prepare('UPDATE locations SET name = :name, description = :description WHERE id = :id')
                ->execute([':name' => $name, ':description' => $description, ':id' => $id]);
            set_flash('success', 'Lokasi berhasil diperbarui.');
        } else {
            db()->prepare('INSERT INTO locations (name, description, created_at) VALUES (:name, :description, NOW())')
                ->execute([':name' => $name, ':description' => $description]);
            set_flash('success', 'Lokasi baru berhasil ditambahkan.');
        }
        redirect('lokasi.php');
    }
}

$locationData = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = db()->prepare('SELECT * FROM locations WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['id']]);
    $locationData = $stmt->fetch();
}

$locations = db()->query('SELECT * FROM locations ORDER BY created_at DESC')->fetchAll();
render_header('Manajemen Lokasi');
?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Lokasi</h5>
        <a href="lokasi.php?action=create" class="btn btn-sm btn-primary">Tambah Lokasi</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Lokasi</th>
                    <th>Deskripsi</th>
                    <th class="no-print">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($locations as $location): ?>
                    <tr>
                        <td><?= htmlspecialchars($location['id']) ?></td>
                        <td><?= htmlspecialchars($location['name']) ?></td>
                        <td><?= htmlspecialchars($location['description']) ?></td>
                        <td class="no-print">
                            <a href="lokasi.php?action=edit&id=<?= $location['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="lokasi.php?action=delete&id=<?= $location['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus lokasi ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <?php $data = $locationData ?: ['id' => 0, 'name' => '', 'description' => '']; ?>
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0"><?= $action === 'edit' ? 'Edit Lokasi' : 'Tambah Lokasi' ?></h5></div>
        <div class="card-body">
            <form method="post" action="lokasi.php">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($data['name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>
                </div>
                <div class="text-end">
                    <a href="lokasi.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php render_footer();
