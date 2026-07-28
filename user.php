<?php
require_once __DIR__ . '/koneksi.php';
require_permission('master_user');

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    db()->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $id]);
    set_flash('success', 'Pengguna berhasil dihapus.');
    redirect('user.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $role = sanitize($_POST['role'] ?? 'user');
    $status = sanitize($_POST['status'] ?? 'active');
    $password = $_POST['password'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $permissions = normalize_permissions($_POST['permissions'] ?? []);

    if ($id === 0 && empty($permissions) && isset(default_permissions_by_role()[strtolower($role)])) {
        $permissions = default_permissions_by_role()[strtolower($role)];
    }

    $permissionsJson = json_encode($permissions, JSON_UNESCAPED_UNICODE);

    if (!$name || !$email) {
        set_flash('danger', 'Nama dan email wajib diisi.');
    } else {
        if ($id > 0) {
            $query = 'UPDATE users SET name = :name, email = :email, role = :role, status = :status, permissions = :permissions';
            $params = [
                ':name' => $name,
                ':email' => $email,
                ':role' => $role,
                ':status' => $status,
                ':permissions' => $permissionsJson,
                ':id' => $id,
            ];
            if ($password !== '') {
                $query .= ', password = :password';
                $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $query .= ' WHERE id = :id';
            db()->prepare($query)->execute($params);
            set_flash('success', 'Pengguna berhasil diperbarui.');
        } else {
            db()->prepare('INSERT INTO users (name, email, password, role, status, permissions, created_at) VALUES (:name, :email, :password, :role, :status, :permissions, NOW())')
                ->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':password' => password_hash($password, PASSWORD_DEFAULT),
                    ':role' => $role,
                    ':status' => $status,
                    ':permissions' => $permissionsJson,
                ]);
            set_flash('success', 'Pengguna baru berhasil ditambahkan.');
        }
        redirect('user.php');
    }
}

$userData = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['id']]);
    $userData = $stmt->fetch();
    if ($userData) {
        $userData['permissions'] = json_decode($userData['permissions'] ?? '[]', true) ?: [];
    }
}

$users = db()->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
render_header('Manajemen Pengguna');
?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pengguna</h5>
        <a href="user.php?action=create" class="btn btn-sm btn-primary">Tambah Pengguna</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="no-print">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $userRow): ?>
                    <tr>
                        <td><?= htmlspecialchars($userRow['id']) ?></td>
                        <td><?= htmlspecialchars($userRow['name']) ?></td>
                        <td><?= htmlspecialchars($userRow['email']) ?></td>
                        <td><?= htmlspecialchars($userRow['role']) ?></td>
                        <td><?= htmlspecialchars($userRow['status']) ?></td>
                        <td class="no-print">
                            <a href="user.php?action=edit&id=<?= $userRow['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="user.php?action=delete&id=<?= $userRow['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <?php
        $data = $userData ?: ['id' => 0, 'name' => '', 'email' => '', 'role' => 'user', 'status' => 'active', 'permissions' => []];
        if (!isset($data['permissions']) || !is_array($data['permissions'])) {
            $data['permissions'] = [];
        }
    ?>
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0"><?= $action === 'edit' ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h5></div>
        <div class="card-body">
            <form method="post" action="user.php">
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
                <div class="row gy-3">
                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="teknisi" <?= $data['role'] === 'teknisi' ? 'selected' : '' ?>>Teknisi</option>
                            <option value="user" <?= $data['role'] === 'user' ? 'selected' : '' ?>>User</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= $data['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $data['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label">Permissions</label>
                    <div class="row row-cols-1 row-cols-md-2 g-2">
                        <?php foreach (get_available_permissions() as $key => $label): ?>
                            <div class="col">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" id="perm_<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($key) ?>" <?= in_array($key, $data['permissions'] ?? [], true) ? 'checked' : '' ?> >
                                    <label class="form-check-label" for="perm_<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($label) ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <small class="text-muted d-block mt-2">Biarkan kosong untuk menggunakan hak akses default berdasarkan role.</small>
                </div>
                <div class="mt-3 text-end">
                    <a href="user.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php render_footer();
