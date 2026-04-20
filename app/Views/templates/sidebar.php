<?php
$role = session()->get('role');
$name = session()->get('name');

// Unread notification count for badge (student & teacher only)
$_unreadCount = 0;
if ($role === 'student' || $role === 'teacher') {
    $_notifModel  = new App\Models\NotificationModel();
    $_unreadCount = $_notifModel->getUnreadCount((int)session()->get('id'));
}
?>
<style>
    /* ── Core Layout ── */
    .wrapper  { display:flex; width:100%; min-height:100vh; }
    .sidebar  { width:260px; min-width:260px; background:#fff; box-shadow:2px 0 10px rgba(0,0,0,.05); z-index:1050; transition:transform .3s ease; }
    .content  { flex-grow:1; padding:20px; background:var(--primary-bg); min-width:0; width:calc(100% - 260px); }
    .sidebar .nav-link { color:var(--text-dark); margin:4px 12px; border-radius:8px; font-weight:500; font-size:.9rem; padding:9px 14px; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { background:var(--brand-color); color:#fff; }
    .sidebar-brand { font-size:1.45rem; font-weight:700; color:var(--brand-color); padding:20px; border-bottom:1px solid #eee; display:flex; align-items:center; gap:8px; }
    .top-navbar { background:#fff; padding:12px 20px; box-shadow:0 2px 10px rgba(0,0,0,.05); border-radius:12px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; }
    /* ── Hamburger overlay ── */
    .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:1040; }
    /* ── Responsive ── */
    @media (max-width:991px) {
        .sidebar  { position:fixed; top:0; left:0; height:100%; transform:translateX(-100%); }
        .sidebar.open { transform:translateX(0); }
        .sidebar-overlay.open { display:block; }
        .content  { width:100%; padding:12px; }
        .hamburger-btn { display:flex !important; }
        .top-navbar h5 { font-size:1rem; }
    }
    @media (max-width:576px) {
        .content { padding:10px; }
        .top-navbar { padding:10px 12px; }
        .glass-card { border-radius:12px !important; }
        table { font-size:.82rem; }
    }
</style>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="wrapper">
    <nav class="sidebar" id="mainSidebar">
        <div class="sidebar-brand">
            <i class="bi bi-book-half"></i> LMS
        </div>
        <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                        <i class="bi bi-grid-1x2-fill me-2"></i>Dashboard
                    </a>
                </li>

                <?php if ($role !== 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'catalog') !== false ? 'active' : '' ?>" href="<?= base_url('catalog') ?>">
                        <i class="bi bi-search me-2"></i>Catalog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'transactions') !== false ? 'active' : '' ?>" href="<?= base_url('transactions/history') ?>">
                        <i class="bi bi-clock-history me-2"></i>Transactions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'fines') !== false ? 'active' : '' ?>" href="<?= base_url('fines') ?>">
                        <i class="bi bi-cash-coin me-2"></i>Fines
                    </a>
                </li>
                <!-- Notifications (student & teacher only) -->
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'notifications') !== false ? 'active' : '' ?>" href="<?= base_url('notifications') ?>">
                        <i class="bi bi-bell me-2"></i>Notifications
                        <?php if ($_unreadCount > 0): ?>
                        <span class="badge rounded-pill ms-1" style="background:#ef233c;color:#fff;font-size:.65rem;padding:2px 7px;">
                            <?= $_unreadCount ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'admin/reports') !== false ? 'active' : '' ?>" href="<?= base_url('admin/reports') ?>">
                        <i class="bi bi-bar-chart-fill me-2"></i>Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'reminders') !== false ? 'active' : '' ?>" href="<?= base_url('reminders') ?>">
                        <i class="bi bi-bell-fill me-2"></i>Reminders
                    </a>
                </li>
                <?php endif; ?>

            </ul>
    </nav>

    <div class="content">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <!-- Hamburger (mobile only) -->
                <button class="btn btn-light border-0 rounded-3 p-2 hamburger-btn" id="hamburgerBtn"
                        style="display:none;" onclick="openSidebar()" aria-label="Open menu">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h5 class="mb-0 fw-bold text-truncate"><?= esc($name) ?></h5>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">

                <?php if ($role !== 'admin'): ?>
                <!-- Bell icon with unread badge -->
                <a href="<?= base_url('notifications') ?>" class="btn btn-light border-0 shadow-sm rounded-circle p-2 position-relative"
                   title="Notifications" style="width:38px;height:38px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-bell fs-6 text-muted"></i>
                    <?php if ($_unreadCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                          style="background:#ef233c;font-size:.55rem;padding:2px 5px;min-width:16px;">
                        <?= $_unreadCount > 9 ? '9+' : $_unreadCount ?>
                    </span>
                    <?php endif; ?>
                </a>
                <?php endif; ?>

                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle border-0 shadow-sm rounded-pill px-2 px-md-3"
                            type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle text-muted fs-5 align-middle me-1"></i>
                        <span class="d-none d-sm-inline"><?= esc($name) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li><a class="dropdown-item" href="<?= base_url('profile') ?>"><i class="bi bi-person me-2"></i>My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
