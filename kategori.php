<?php
require_once __DIR__ . '/koneksi.php';
require_permission('master_kategori');

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['id'])) {
    db()->prepare('DELETE FROM categories WHERE id = :id')->execute([':id' => (int)$_GET['id']]);
    set_flash('success', 'Kategori berhasil dihapus.');
    redirect('kategori.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if (!$name) {
        set_flash('danger', 'Nama kategori wajib diisi.');
    } else {
        if ($id > 0) {
            db()->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id')
                ->execute([':name' => $name, ':description' => $description, ':id' => $id]);
            set_flash('success', 'Kategori berhasil diperbarui.');
        } else {
            db()->prepare('INSERT INTO categories (name, description, created_at) VALUES (:name, :description, NOW())')
                ->execute([':name' => $name, ':description' => $description]);
            set_flash('success', 'Kategori baru berhasil ditambahkan.');
        }
        redirect('kategori.php');
    }
}

$categoryData = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = db()->prepare('SELECT * FROM categories WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['id']]);
    $categoryData = $stmt->fetch();
}

$categories = db()->query('SELECT * FROM categories ORDER BY created_at DESC')->fetchAll();
render_header('Manajemen Kategori');
?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Kategori</h5>
        <a href="kategori.php?action=create" class="btn btn-sm btn-primary">Tambah Kategori</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="no-print">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= htmlspecialchars($category['id']) ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><?= htmlspecialchars($category['description']) ?></td>
                        <td class="no-print">
                            <a href="kategori.php?action=edit&id=<?= $category['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="kategori.php?action=delete&id=<?= $category['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <?php $data = $categoryData ?: ['id' => 0, 'name' => '', 'description' => '']; ?>
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0"><?= $action === 'edit' ? 'Edit Kategori' : 'Tambah Kategori' ?></h5></div>
        <div class="card-body">
            <form method="post" action="kategori.php">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($data['name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>
                </div>
                <div class="text-end">
                    <a href="kategori.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php render_footer();
