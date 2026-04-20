<?php echo view('templates/sidebar'); ?>
<?php
$overdueCnt  = count($overdue ?? []);
$issuedCnt   = count($mostIssued ?? []);
$pendingPKR  = number_format($finesSummary['pending'] ?? 0, 2);
$paidPKR     = number_format($finesSummary['paid']    ?? 0, 2);
$totalPKR    = number_format($finesSummary['total']   ?? 0, 2);
?>
<style>
    .stat-pill {
        border-radius: 12px;
        padding: 22px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; flex-shrink: 0;
    }
    .report-section { margin-bottom: 36px; }
    .section-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #2b2d42;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 18px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .rank-badge {
        width: 28px; height: 28px; border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.78rem; font-weight: 700;
    }
</style>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Page Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2" style="color:var(--brand-color);"></i>System Reports</h3>
        <p class="text-muted mb-0">Data-driven insights into library activity</p>
    </div>
    <div class="col-auto">
        <span class="badge bg-primary rounded-pill px-3 py-2">
            <i class="bi bi-clock me-1"></i>Generated: <?= date('d M Y, H:i') ?>
        </span>
    </div>
</div>

<!-- Summary Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="glass-card stat-pill" style="background:linear-gradient(135deg,#eef0fd,#fff);">
            <div class="stat-icon" style="background:#4361ee22;color:#4361ee;">
                <i class="bi bi-book-fill"></i>
            </div>
            <div>
                <div class="fw-bold fs-4" style="color:#4361ee;"><?= $issuedCnt ?></div>
                <div class="text-muted small">Books in Top List</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card stat-pill" style="background:linear-gradient(135deg,#fde8eb,#fff);">
            <div class="stat-icon" style="background:#ef233c22;color:#ef233c;">
                <i class="bi bi-alarm-fill"></i>
            </div>
            <div>
                <div class="fw-bold fs-4" style="color:#ef233c;"><?= $overdueCnt ?></div>
                <div class="text-muted small">Overdue Books</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card stat-pill" style="background:linear-gradient(135deg,#fff3e0,#fff);">
            <div class="stat-icon" style="background:#fb850022;color:#fb8500;">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div>
                <div class="fw-bold fs-4" style="color:#fb8500;"><?= $pendingPKR ?></div>
                <div class="text-muted small">Pending Fines (PKR)</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card stat-pill" style="background:linear-gradient(135deg,#e8f5ec,#fff);">
            <div class="stat-icon" style="background:#2b934822;color:#2b9348;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="fw-bold fs-4" style="color:#2b9348;"><?= $paidPKR ?></div>
                <div class="text-muted small">Fines Collected (PKR)</div>
            </div>
        </div>
    </div>
</div>

<!-- ---- REPORT 1: Most Issued Books ---- -->
<div class="glass-card p-4 report-section">
    <div class="section-title">
        <span><i class="bi bi-trophy-fill me-2" style="color:#fb8500;"></i>Most Issued Books (Top 10)</span>
        <a href="<?= base_url('admin/reports/export/most-issued') ?>"
           class="btn btn-sm btn-brand rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
        </a>
    </div>

    <?php if (empty($mostIssued)): ?>
        <p class="text-muted text-center py-3">No transaction data yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px;">Rank</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Times Borrowed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mostIssued as $i => $book): ?>
                        <?php
                            $rankColor = $i === 0 ? '#FFD700' : ($i === 1 ? '#C0C0C0' : ($i === 2 ? '#CD7F32' : '#e0e0e0'));
                            $rankText  = $i === 0 ? '#7a5200' : ($i < 3 ? '#333' : '#666');
                        ?>
                        <tr>
                            <td>
                                <span class="rank-badge" style="background:<?= $rankColor ?>;color:<?= $rankText ?>;">
                                    <?= $i + 1 ?>
                                </span>
                            </td>
                            <td class="fw-semibold"><?= esc($book['title']) ?></td>
                            <td class="text-muted"><?= esc($book['author']) ?></td>
                            <td><code><?= esc($book['isbn'] ?? '—') ?></code></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;max-width:80px;">
                                        <div class="progress-bar" style="width:<?= min(100, ($book['borrow_count'] / max(1, $mostIssued[0]['borrow_count'])) * 100) ?>%;background:var(--brand-color);"></div>
                                    </div>
                                    <strong><?= $book['borrow_count'] ?></strong>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- ---- REPORT 2: Overdue Books ---- -->
<div class="glass-card p-4 report-section">
    <div class="section-title">
        <span><i class="bi bi-alarm-fill me-2" style="color:#ef233c;"></i>Overdue Books
            <?php if ($overdueCnt > 0): ?>
                <span class="badge bg-danger ms-2"><?= $overdueCnt ?></span>
            <?php endif; ?>
        </span>
        <a href="<?= base_url('admin/reports/export/overdue') ?>"
           class="btn btn-sm btn-danger rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
        </a>
    </div>

    <?php if (empty($overdue)): ?>
        <div class="text-center py-4">
            <i class="bi bi-check-circle-fill text-success fs-1"></i>
            <p class="text-muted mt-2">No overdue books — great job!</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Email</th>
                        <th>Due Date</th>
                        <th>Days Late</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($overdue as $row): ?>
                        <?php $daysLate = ceil((time() - strtotime($row['due_date'])) / 86400); ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($row['title']) ?></td>
                            <td><?= esc($row['name']) ?></td>
                            <td><small class="text-muted"><?= esc($row['email']) ?></small></td>
                            <td><?= date('d M Y', strtotime($row['due_date'])) ?></td>
                            <td>
                                <span class="badge bg-danger rounded-pill px-3">
                                    <?= $daysLate ?> day<?= $daysLate != 1 ? 's' : '' ?> late
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- ---- REPORT 3: Fines Summary ---- -->
<div class="glass-card p-4 report-section">
    <div class="section-title">
        <span><i class="bi bi-cash-stack me-2" style="color:#2b9348;"></i>Fines Summary</span>
        <a href="<?= base_url('admin/reports/export/fines-summary') ?>"
           class="btn btn-sm btn-success rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
        </a>
    </div>

    <!-- Fine Stats Cards -->
    <div class="row g-3 mb-4">
        <?php
        $stats = [
            ['label' => 'Total Generated', 'val' => $totalPKR, 'color' => '#4361ee', 'bg' => '#eef0fd', 'icon' => 'bi-graph-up'],
            ['label' => 'Pending',         'val' => $pendingPKR, 'color' => '#ef233c', 'bg' => '#fde8eb', 'icon' => 'bi-hourglass-split'],
            ['label' => 'Collected',       'val' => $paidPKR,  'color' => '#2b9348', 'bg' => '#e8f5ec', 'icon' => 'bi-check2-all'],
            ['label' => 'Waived',          'val' => number_format($finesSummary['waived'] ?? 0, 2), 'color' => '#6c757d', 'bg' => '#f0f0f0', 'icon' => 'bi-shield-check'],
        ];
        foreach ($stats as $s):
        ?>
            <div class="col-md-3">
                <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background:<?= $s['bg'] ?>;">
                    <div style="color:<?= $s['color'] ?>;font-size:1.4rem;"><i class="bi <?= $s['icon'] ?>"></i></div>
                    <div>
                        <div class="fw-bold" style="color:<?= $s['color'] ?>;">PKR <?= $s['val'] ?></div>
                        <div class="text-muted small"><?= $s['label'] ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent Fines Table -->
    <?php if (!empty($recentFines)): ?>
        <p class="fw-semibold text-muted small text-uppercase mb-2" style="letter-spacing:0.8px;">Recent Fine Records</p>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Book</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentFines as $f): ?>
                        <tr>
                            <td><?= esc($f['book_title']) ?></td>
                            <td><?= esc($f['name']) ?></td>
                            <td class="fw-semibold">PKR <?= number_format($f['amount'], 2) ?></td>
                            <td>
                                <?php if ($f['status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif ($f['status'] === 'paid'): ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Waived</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($f['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted text-center py-3">No fine records yet.</p>
    <?php endif; ?>
</div>

</div><!-- .content -->
</div><!-- .wrapper -->
