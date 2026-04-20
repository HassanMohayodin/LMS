<?= view('templates/sidebar') ?>

<div class="row g-4">
    <div class="col-md-3">
        <div class="glass-card p-4 h-100 border-start border-4 border-primary">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                    <i class="bi bi-book fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Books</h6>
                    <h3 class="fw-bold mb-0"><?= $totalBooks ?? 1245 ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4 h-100 border-start border-4 border-success">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Active Users</h6>
                    <h3 class="fw-bold mb-0"><?= $activeUsers ?? 842 ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4 h-100 border-start border-4 border-danger">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3">
                    <i class="bi bi-exclamation-triangle fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Overdue Books</h6>
                    <h3 class="fw-bold mb-0"><?= $overdueCount ?? 15 ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4 h-100 border-start border-4 border-warning">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 me-3">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Pending Fines</h6>
                    <h3 class="fw-bold mb-0"><?= isset($pendingFines) ? 'PKR '.number_format($pendingFines,0) : '4,500 PKR' ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-8">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2" style="color:var(--brand-color);"></i>Recent Overdue Transactions</h5>
                <a href="<?= base_url('admin/reports') ?>" class="btn btn-sm btn-outline-primary rounded-pill">View Report</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>Book</th><th>Borrower</th><th>Due Date</th><th>Days Late</th></tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($overdueList)): ?>
                            <?php foreach (array_slice($overdueList, 0, 5) as $row): $late = ceil((time()-strtotime($row['due_date']))/86400); ?>
                            <tr>
                                <td class="fw-semibold small"><?= esc($row['title']) ?></td>
                                <td class="small"><?= esc($row['name']) ?></td>
                                <td class="small text-danger"><?= date('d M Y', strtotime($row['due_date'])) ?></td>
                                <td><span class="badge bg-danger rounded-pill"><?= $late ?> day(s)</span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">No overdue books. 🎉</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <h5 class="fw-bold mb-4"><i class="bi bi-trophy-fill me-2 text-warning"></i>Most Issued Books</h5>
            <?php if (!empty($mostIssued)): ?>
                <?php foreach (array_slice($mostIssued, 0, 5) as $i => $row): ?>
                <div class="d-flex align-items-center mb-3 <?= $i < 4 ? 'pb-3 border-bottom' : '' ?>">
                    <h4 class="me-3 fw-bold mb-0" style="color:var(--brand-color);min-width:24px;"><?= $i+1 ?></h4>
                    <div>
                        <h6 class="fw-bold mb-0 small"><?= esc($row['title']) ?></h6>
                        <small class="text-muted">Issued <?= $row['borrow_count'] ?> times</small>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted small">No data yet.</p>
            <?php endif; ?>
            <a href="<?= base_url('admin/reports') ?>" class="btn btn-sm btn-outline-secondary w-100 rounded-pill mt-2">Full Report</a>
        </div>
    </div>
</div>

</div> <!-- .content -->
</div> <!-- .wrapper -->
