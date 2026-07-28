<?php
// Sidebar partial - include inside pages after render_header()
// Usage: include __DIR__ . '/sidebar.php';
?>
<aside class="app-sidebar d-flex flex-column p-3">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-headset fa-lg me-2"></i>
        <span class="fs-5 fw-semibold">Helpdesk IT</span>
    </a>
    <hr class="text-secondary my-3">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) === 'dashboard.php') ? 'active bg-secondary' : 'text-white' ?>">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="buat-tiket.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) === 'buat-tiket.php') ? 'active bg-secondary' : 'text-white' ?>">
                <i class="fas fa-plus-square me-2"></i> Buat Tiket
            </a>
        </li>
        <li>
            <a href="semua-tiket.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) === 'semua-tiket.php') ? 'active bg-secondary' : 'text-white' ?>">
                <i class="fas fa-list-alt me-2"></i> Semua Tiket
            </a>
        </li>
        <li>
            <a href="user.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) === 'user.php') ? 'active bg-secondary' : 'text-white' ?>">
                <i class="fas fa-users-cog me-2"></i> Data Pengguna
            </a>
        </li>
    </ul>

    <div class="mt-auto">
        <div class="d-flex align-items-center gap-2 mb-3">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode(current_user()['name'] ?? 'User') ?>&background=2f3542&color=fff&rounded=true" alt="avatar" class="rounded-circle" width="40" height="40">
            <div>
                <div class="small fw-semibold"><?= htmlspecialchars(current_user()['name'] ?? '') ?></div>
                <div class="small text-muted"><?= ucfirst(htmlspecialchars(current_user()['role'] ?? '')) ?></div>
            </div>
        </div>
        <a href="logout.php" class="btn btn-outline-light w-100"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </div>

    <style>
        /* Sidebar base styles (width moved to CSS for easier control) */
        .app-sidebar { width: 260px; min-height: calc(100vh - 48px); border-radius: .5rem; background: #1e1e2d; color: #fff; position: sticky; top: 24px; align-self: start; }
        .app-sidebar .nav-link { border-radius: .5rem; padding: .65rem .9rem; color: rgba(255,255,255,0.9); }
        .app-sidebar .nav-link:hover { background: rgba(255,255,255,0.04); color:#fff; }
        .app-sidebar .active { background: rgba(255,255,255,0.06); color:#fff; box-shadow: inset 3px 0 0 rgba(255,255,255,0.06); }
        .app-sidebar hr { border-color: rgba(255,255,255,0.06); }
        .app-sidebar .small.text-muted { color: rgba(255,255,255,0.6); }

        /* When sidebar is hidden (mobile toggle) */
        .app-sidebar.d-none { display: none !important; }

        @media (max-width: 992px) {
            .app-sidebar { position: relative; width: 100%; min-height: auto; top: 0; margin-bottom: 1rem; }
        }
    </style>

<?php return; ?>
