<?php
require_once __DIR__ . '/koneksi.php';
require_permission('master_teknisi');

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['id'])) {
    db()->prepare('DELETE FROM users WHERE id = :id AND role = :role')->execute([':id' => (int)$_GET['id'], ':role' => 'teknisi']);
    set_flash('success', 'Teknisi berhasil dihapus.');
    redirect('teknisi.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $status = sanitize($_POST['status'] ?? 'active');
    $password = $_POST['password'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if (!$name || !$email) {
        set_flash('danger', 'Nama dan email wajib diisi.');
    } else {
        if ($id > 0) {
            $query = 'UPDATE users SET name = :name, email = :email, status = :status';
            $params = [':name' => $name, ':email' => $email, ':status' => $status, ':id' => $id];
            if ($password !== '') {
                $query .= ', password = :password';
                $params[':password'] = $password;
            }
            $query .= ' WHERE id = :id AND role = :role';
            $params[':role'] = 'teknisi';
            db()->prepare($query)->execute($params);
            set_flash('success', 'Teknisi berhasil diperbarui.');
        } else {
            db()->prepare('INSERT INTO users (name, email, password, role, status, created_at) VALUES (:name, :email, :password, :role, :status, NOW())')
                ->execute([':name' => $name, ':email' => $email, ':password' => $password, ':role' => 'teknisi', ':status' => $status]);
            set_flash('success', 'Teknisi baru berhasil ditambahkan.');
        }
        redirect('teknisi.php');
    }
}

$technicianData = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id AND role = :role');
    $stmt->execute([':id' => (int)$_GET['id'], ':role' => 'teknisi']);
    $technicianData = $stmt->fetch();
}

$technicians = db()->prepare('SELECT * FROM users WHERE role = :role ORDER BY created_at DESC');
$technicians->execute([':role' => 'teknisi']);
$technicians = $technicians->fetchAll();

render_header('Manajemen Teknisi');
?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Teknisi</h5>
        <a href="teknisi.php?action=create" class="btn btn-sm btn-primary">Tambah Teknisi</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="no-print">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($technicians as $tech): ?>
                    <tr>
                        <td><?= htmlspecialchars($tech['id']) ?></td>
                        <td><?= htmlspecialchars($tech['name']) ?></td>
                        <td><?= htmlspecialchars($tech['email']) ?></td>
                        <td><?= htmlspecialchars($tech['status']) ?></td>
                        <td class="no-print">
                            <a href="teknisi.php?action=edit&id=<?= $tech['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="teknisi.php?action=delete&id=<?= $tech['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus teknisi ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <?php $data = $technicianData ?: ['id' => 0, 'name' => '', 'email' => '', 'status' => 'active']; ?>
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0"><?= $action === 'edit' ? 'Edit Teknisi' : 'Tambah Teknisi' ?></h5></div>
        <div class="card-body">
            <form method="post" action="teknisi.php">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($data['name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($data['email']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" <?= $action === 'create' ? 'required' : '' ?> placeholder="Biarkan kosong jika tidak ingin mengganti">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $data['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $data['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="text-end">
                    <a href="teknisi.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php render_footer();
