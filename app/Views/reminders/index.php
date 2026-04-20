<?php echo view('templates/sidebar'); ?>

<style>
    .action-card {
        border-radius: 16px;
        padding: 24px;
        border: 2px solid transparent;
        transition: all 0.25s ease;
        cursor: default;
    }
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.09);
    }
    .notif-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .log-row:hover { background: #f8f9fc; }
</style>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger border-0 rounded-3 shadow-sm">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<!-- Page Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0"><i class="bi bi-bell-fill me-2" style="color:var(--brand-color);"></i>Reminder Module</h3>
        <p class="text-muted mb-0">Send email reminders and track notification history</p>
    </div>
    <div class="col-auto">
        <span class="badge rounded-pill px-3 py-2" style="background:#eef0fd;color:#4361ee;font-size:0.85rem;">
            <i class="bi bi-envelope me-1"></i><?= $sentToday ?> sent today
        </span>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center gap-3">
            <div style="background:#fde8eb;border-radius:12px;padding:14px;color:#ef233c;font-size:1.5rem;">
                <i class="bi bi-alarm-fill"></i>
            </div>
            <div>
                <div class="fs-3 fw-bold" style="color:#ef233c;"><?= $overdueCount ?></div>
                <div class="text-muted small">Overdue Books</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center gap-3">
            <div style="background:#fff3e0;border-radius:12px;padding:14px;color:#fb8500;font-size:1.5rem;">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="fs-3 fw-bold" style="color:#fb8500;"><?= $dueSoonCount ?></div>
                <div class="text-muted small">Due in ≤ 2 Days</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center gap-3">
            <div style="background:#eef0fd;border-radius:12px;padding:14px;color:#4361ee;font-size:1.5rem;">
                <i class="bi bi-send-fill"></i>
            </div>
            <div>
                <div class="fs-3 fw-bold" style="color:#4361ee;"><?= count($notifications) ?></div>
                <div class="text-muted small">Total Logged Notifications</div>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="action-card glass-card" style="border-color:#ef233c22;background:linear-gradient(135deg,#fde8eb,#fff);">
            <div class="d-flex align-items-start gap-3">
                <div style="background:#ef233c22;border-radius:10px;padding:12px;font-size:1.4rem;color:#ef233c;">
                    <i class="bi bi-alarm-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">Send Overdue Reminders</h6>
                    <p class="text-muted small mb-3">
                        Emails all borrowers whose books are past due date.
                        <strong style="color:#ef233c;"><?= $overdueCount ?> book(s)</strong> currently overdue.
                    </p>
                    <a href="<?= base_url('reminders/send-overdue') ?>"
                       class="btn btn-sm fw-semibold rounded-pill px-4"
                       style="background:#ef233c;color:#fff;"
                       onclick="return confirm('Send overdue reminders to <?= $overdueCount ?> borrower(s)?')">
                        <i class="bi bi-send me-1"></i>Send Now
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="action-card glass-card" style="border-color:#fb850022;background:linear-gradient(135deg,#fff3e0,#fff);">
            <div class="d-flex align-items-start gap-3">
                <div style="background:#fb850022;border-radius:10px;padding:12px;font-size:1.4rem;color:#fb8500;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">Send Due-Soon Reminders</h6>
                    <p class="text-muted small mb-3">
                        Emails borrowers whose books are due within 2 days.
                        <strong style="color:#fb8500;"><?= $dueSoonCount ?> book(s)</strong> due soon.
                    </p>
                    <a href="<?= base_url('reminders/send-due') ?>"
                       class="btn btn-sm fw-semibold rounded-pill px-4"
                       style="background:#fb8500;color:#fff;"
                       onclick="return confirm('Send due-soon reminders to <?= $dueSoonCount ?> borrower(s)?')">
                        <i class="bi bi-send me-1"></i>Send Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Custom Reminder to Students ── -->
<div class="glass-card p-4 mb-4" style="border:1.5px solid #eef0fd;">
    <h6 class="fw-bold mb-3"><i class="bi bi-envelope-paper-fill me-2 text-primary"></i>Send Custom Reminder to Students</h6>
    <form action="<?= base_url('reminders/send-custom') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Recipient</label>
                <select name="user_id" class="form-select rounded-3 border-0 shadow-sm">
                    <option value="0">📢 All Students & Teachers</option>
                    <?php foreach ($students as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= esc($s['name']) ?> — <?= esc($s['email']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Subject</label>
                <input type="text" name="subject" class="form-control rounded-3 border-0 shadow-sm"
                       placeholder="Library Reminder — University of Gujrat"
                       value="Library Reminder — University of Gujrat">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Message</label>
                <textarea name="message" class="form-control rounded-3 border-0 shadow-sm" rows="2"
                          placeholder="Enter your reminder message here...">Please ensure all borrowed books are returned on time to avoid fines.</textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-send-fill me-1"></i>Send Custom Reminder
                </button>
                <small class="text-muted ms-3"><i class="bi bi-info-circle me-1"></i>Emails go to Mailtrap if configured, or fail silently. All sends are logged below.</small>
            </div>
        </div>
    </form>
</div>

<!-- Mailtrap Notice -->
<div class="alert border-0 rounded-3 mb-4 d-flex gap-2 align-items-start"
     style="background:#eef0fd;color:#4361ee;">
    <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
    <div>
        <strong>Mailtrap Mode Active</strong> — Emails are captured in your Mailtrap inbox, not delivered to real addresses.
        Update <code>.env</code> with your Mailtrap credentials (<code>SMTPUser</code> / <code>SMTPPass</code>) to activate email sending.
    </div>
</div>

<!-- Notification Log -->
<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>Notification Log (Latest 100)</h6>
        <span class="badge bg-secondary rounded-pill"><?= count($notifications) ?> records</span>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="text-center py-5">
            <i class="bi bi-bell-slash text-muted" style="font-size:3rem;"></i>
            <p class="text-muted mt-3">No notifications sent yet. Use the buttons above to send reminders.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Type</th>
                        <th>Recipient</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date Sent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notifications as $n): ?>
                        <?php
                            $typeColor = match($n['type']) {
                                'overdue'  => ['bg' => '#ef233c', 'icon' => 'bi-alarm-fill'],
                                'reminder' => ['bg' => '#fb8500', 'icon' => 'bi-clock-history'],
                                default    => ['bg' => '#4361ee', 'icon' => 'bi-bell-fill'],
                            };
                        ?>
                        <tr class="log-row">
                            <td>
                                <span class="notif-badge" style="background:<?= $typeColor['bg'] ?>22;color:<?= $typeColor['bg'] ?>;">
                                    <i class="bi <?= $typeColor['icon'] ?> me-1"></i><?= ucfirst($n['type']) ?>
                                </span>
                            </td>
                            <td class="fw-semibold"><?= esc($n['user_name']) ?></td>
                            <td class="text-muted small"><?= esc($n['email']) ?></td>
                            <td>
                                <span class="small text-muted" style="max-width:300px;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                                      title="<?= esc($n['message']) ?>">
                                    <?= esc($n['message']) ?>
                                </span>
                            </td>
                            <td class="text-muted small">
                                <?= date('d M Y, H:i', strtotime($n['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</div><!-- .content -->
</div><!-- .wrapper -->
