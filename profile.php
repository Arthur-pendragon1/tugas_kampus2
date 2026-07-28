<?php
require_once __DIR__ . '/koneksi.php';
require_login();

$user = current_user();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$name || !$email) {
        $error = 'Nama dan email wajib diisi.';
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1');
        $stmt->execute([':email' => $email, ':id' => $user['id']]);
        if ($stmt->fetch()) {
            $error = 'Email sudah digunakan oleh pengguna lain.';
        } else {
            $query = 'UPDATE users SET name = :name, email = :email';
            $params = [
                ':name' => $name,
                ':email' => $email,
                ':id' => $user['id'],
            ];

            if ($password !== '') {
                $query .= ', password = :password';
                $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $query .= ' WHERE id = :id';
            db()->prepare($query)->execute($params);

            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;

            set_flash('success', 'Profil berhasil diperbarui.');
            redirect('profile.php');
        }
    }
}

$stmt = db()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $user['id']]);
$currentUser = $stmt->fetch();
$currentUser = $currentUser ?: $user;

render_header('Edit Profil', false);
?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title mb-3">Edit Profil</h4>
                <p class="text-muted">Perbarui nama, email, atau password akun Anda.</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php foreach (get_flash_messages() as $type => $messages): ?>
                    <?php foreach ((array)$messages as $message): ?>
                        <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <form method="post" action="profile.php">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? $currentUser['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? $currentUser['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti">
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
render_footer();
