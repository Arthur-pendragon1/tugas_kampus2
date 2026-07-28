<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Database configuration
const DB_HOST = '127.0.0.1';
const DB_NAME = 'sks1_db';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('Gagal terhubung ke database: ' . $e->getMessage());
}

function db()
{
    global $pdo;
    return $pdo;
}

ensure_permissions_column();

function sanitize($value)
{
    return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function redirect(string $path = 'login.php')
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message)
{
    $_SESSION['flash'][$type][] = $message;
}

function get_flash_messages(): array
{
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function current_role(): ?string
{
    $user = current_user();
    return isset($user['role']) ? strtolower($user['role']) : null;
}

function get_available_permissions(): array
{
    return [
        'dashboard' => 'Akses Dasbor',
        'buat_tiket' => 'Buat Tiket',
        'semua_tiket' => 'Lihat Semua Tiket',
        'tiket_saya' => 'Lihat Tiket Saya',
        'detail_tiket' => 'Lihat Detail Tiket',
        'master_user' => 'Manajemen Pengguna',
        'master_teknisi' => 'Manajemen Teknisi',
        'master_lokasi' => 'Manajemen Lokasi',
        'master_kategori' => 'Manajemen Kategori',
        'laporan' => 'Laporan Tiket',
    ];
}

function default_permissions_by_role(): array
{
    return [
        'admin' => array_keys(get_available_permissions()),
        'teknisi' => ['dashboard', 'semua_tiket', 'detail_tiket'],
        'user' => ['dashboard', 'buat_tiket', 'tiket_saya', 'detail_tiket'],
    ];
}

function normalize_permissions($permissions): array
{
    $allowed = array_keys(get_available_permissions());
    $filled = [];
    foreach ((array)$permissions as $permission) {
        $key = strtolower(trim((string)$permission));
        if ($key !== '' && in_array($key, $allowed, true)) {
            $filled[] = $key;
        }
    }
    return array_values(array_unique($filled));
}

function current_permissions(): array
{
    $user = current_user();
    if (!$user) {
        return [];
    }

    $permissions = [];
    if (isset($user['permissions'])) {
        if (is_array($user['permissions'])) {
            $permissions = normalize_permissions($user['permissions']);
        } elseif (is_string($user['permissions'])) {
            $decoded = json_decode($user['permissions'], true);
            if (is_array($decoded)) {
                $permissions = normalize_permissions($decoded);
            }
        }
    }

    if (empty($permissions)) {
        $role = current_role();
        if ($role && isset(default_permissions_by_role()[$role])) {
            return default_permissions_by_role()[$role];
        }
    }

    return $permissions;
}

function has_permission(string $permission): bool
{
    return in_array(strtolower($permission), current_permissions(), true);
}

function require_permission(string $permission): void
{
    require_login();
    if (!has_permission($permission)) {
        set_flash('danger', 'Akses tidak diizinkan.');
        if (basename($_SERVER['PHP_SELF']) === 'dashboard.php') {
            redirect('login.php');
        }
        redirect('dashboard.php');
    }
}

function ensure_permissions_column(): void
{
    try {
        $stmt = db()->query("SHOW COLUMNS FROM users LIKE 'permissions'");
        if ($stmt->rowCount() === 0) {
            db()->exec("ALTER TABLE users ADD COLUMN permissions TEXT NULL AFTER status");
        }
    } catch (Throwable $e) {
        // ignore if table is not present yet or permissions column cannot be added
    }
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

function is_admin(): bool
{
    return is_logged_in() && current_role() === 'admin';
}

function is_teknisi(): bool
{
    return is_logged_in() && current_role() === 'teknisi';
}

function is_user(): bool
{
    return is_logged_in() && current_role() === 'user';
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_login();
    $role = current_role();
    $normalized = array_map('strtolower', $roles);
    if (!in_array($role, $normalized, true)) {
        set_flash('danger', 'Akses tidak diizinkan.');
        redirect('dashboard.php');
    }
}

function upload_file(array $file): ?string
{
    if (empty($file['name']) || empty($file['tmp_name'])) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed, true)) {
        return null;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return null;
    }

    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $file['name']);
    $target = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $filename;

    return move_uploaded_file($file['tmp_name'], $target) ? $filename : null;
}

function active_nav(string $page): string
{
    return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
}

function render_header(string $title = 'Sistem Helpdesk IT Kampus', bool $showPageHeader = true): void
{
    $user = current_user();
    $flashMessages = get_flash_messages();
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title) ?> - Helpdesk IT Kampus</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous">
        <style>
            body { background: #f4f6f9; }
            .nav-link.active { font-weight: 600; }
            .card-title { margin-bottom: 0; }
            .page-title { margin-bottom: 0; }
            .dropdown-menu {
                opacity: 0;
                transform: translateY(-0.35rem);
                transition: opacity .18s ease, transform .18s ease;
                visibility: hidden;
            }
            .dropdown-menu.show {
                opacity: 1;
                transform: translateY(0);
                visibility: visible;
            }
            .profile-card {
                position: relative;
            }
            .profile-card .dropdown-menu {
                min-width: 14rem;
                border-radius: 1rem;
                box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
                border-color: rgba(15, 23, 42, 0.08);
            }
            .profile-card .btn {
                background: transparent;
                border: 0;
                color: inherit;
                text-align: left;
                width: 100%;
            }
            .profile-card .btn:focus {
                box-shadow: none;
            }
            @media print { .no-print { display: none !important; } }
        </style>
    </head>
    <body>
    <div class="container-fluid p-0">
        <!-- Top-level header removed to use new sidebar-based layout. -->
    </div>
    <div class="container-fluid py-4">
        <?php if ($showPageHeader): ?>
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= htmlspecialchars($title) ?></h1>
                <small class="text-muted">Sistem Helpdesk IT Kampus</small>
            </div>
        <?php endif; ?>

        <?php foreach ($flashMessages as $type => $messages): ?>
            <?php foreach ((array)$messages as $message): ?>
                <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php
}

function render_footer(): void
{
    ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    </body>
    </html>
    <?php
}
