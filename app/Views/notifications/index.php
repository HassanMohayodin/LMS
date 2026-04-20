<?= view('templates/sidebar') ?>

<style>
.notif-card {
    border-radius: 14px;
    border: 1.5px solid #eef0fd;
    transition: box-shadow .2s, transform .2s;
    background: #fff;
}
.notif-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.07); transform: translateY(-1px); }
.notif-card.unread { border-left: 4px solid var(--brand-color); background: #f9f9ff; }
.notif-icon-wrap {
    width: 46px; height: 46px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; font-size: 1.3rem;
}
.time-ago { font-size: .75rem; color: #aaa; }
</style>

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">
            <i class="bi bi-bell-fill me-2" style="color:var(--brand-color);"></i>Notifications
        </h3>
        <p class="text-muted mb-0 small">Messages and reminders from the library</p>
    </div>
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <?php if (!empty($notifications)): ?>
        <span class="badge rounded-pill px-3 py-2" style="background:#eef0fd;color:#4361ee;font-size:.82rem;">
            <?= count($notifications) ?> total notification<?= count($notifications) != 1 ? 's' : '' ?>
        </span>
        <form action="<?= base_url('notifications/clear-all') ?>" method="post" onsubmit="return confirm('Clear all notifications? This cannot be undone.');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                <i class="bi bi-trash me-1"></i>Clear All
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm">
        <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($notifications)): ?>
    <div class="glass-card p-5 text-center">
        <div style="font-size:4rem;margin-bottom:12px;">🔔</div>
        <h5 class="fw-bold mb-1">You're all caught up!</h5>
        <p class="text-muted">No notifications yet. The library will send reminders about books, fines, and availability here.</p>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-brand rounded-pill px-4 mt-2">Back to Dashboard</a>
    </div>

<?php else: ?>

    <div class="d-flex flex-column gap-3">
        <?php foreach ($notifications as $n):
            $isUnread = !$n['is_read']; // will be false since we mark on load, but kept for style
            [$iconBg, $iconColor, $iconClass, $label] = match ($n['type']) {
                'overdue'  => ['#fde8eb', '#ef233c', 'bi-alarm-fill',      'Overdue Alert'],
                'reminder' => ['#eef0fd', '#4361ee', 'bi-bell-fill',       'Reminder'],
                'preissue' => ['#e8f5ec', '#2b9348', 'bi-bookmark-fill',   'Pre-Issue'],
                'request'  => ['#fff3e0', '#fb8500', 'bi-envelope-fill',   'Request'],
                default    => ['#eef0fd', '#4361ee', 'bi-info-circle-fill','Notice'],
            };
            // Human-readable time ago
            $ts   = strtotime($n['created_at']);
            $diff = time() - $ts;
            $ago  = $diff < 60 ? 'Just now'
                  : ($diff < 3600   ? floor($diff/60)   . ' min ago'
                  : ($diff < 86400  ? floor($diff/3600)  . ' hr ago'
                  : ($diff < 604800 ? floor($diff/86400) . ' day(s) ago'
                  : date('d M Y, h:i A', $ts))));
        ?>
        <div class="notif-card p-3 d-flex align-items-start gap-3">
            <!-- Icon -->
            <div class="notif-icon-wrap" style="background:<?= $iconBg ?>;color:<?= $iconColor ?>;">
                <i class="bi <?= $iconClass ?>"></i>
            </div>

            <!-- Content -->
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-1 mb-1">
                    <span class="badge rounded-pill" style="background:<?= $iconBg ?>;color:<?= $iconColor ?>;font-size:.7rem;">
                        <?= $label ?>
                    </span>
                    <span class="time-ago">
                        <i class="bi bi-clock me-1"></i><?= $ago ?>
                    </span>
                </div>
                <p class="mb-0 small" style="color:#2b2d42;line-height:1.5;"><?= esc($n['message']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>

<?php endif; ?>

</div><!-- .content -->
</div><!-- .wrapper -->
