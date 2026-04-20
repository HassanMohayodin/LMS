<?= view('templates/sidebar') ?>

<style>
.live-badge { font-size: .75rem; padding: 4px 10px; border-radius: 30px; }
</style>

<div class="row align-items-center mb-4 flex-wrap gap-2">
    <div class="col">
        <h3 class="fw-bold mb-0">Fine Management</h3>
        <p class="text-muted mb-0 small">Track and pay your library dues</p>
    </div>
    <div class="col-auto">
        <?php
            $totalLive = array_sum(array_column($fines, 'live_amount'));
        ?>
        <div class="d-inline-flex bg-danger bg-opacity-10 rounded-pill py-2 px-4 border border-danger border-opacity-25 shadow-sm">
            <span class="text-danger fw-bold">Total Dues: <span class="ms-1">PKR <?= number_format($totalLive, 2) ?></span></span>
        </div>
    </div>
</div>

<div class="glass-card p-4">
    <?php if (empty($fines)): ?>
        <div class="text-center p-5">
            <div class="bg-success bg-opacity-10 d-inline-flex rounded-circle p-4 mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
            </div>
            <h5 class="fw-bold">All Clear!</h5>
            <p class="text-muted">You have no pending or past fines.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Book</th>
                        <th class="d-none d-sm-table-cell">Due Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fines as $f): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold small"><?= esc($f['title'] ?? 'Transaction #'.$f['transaction_id']) ?></div>
                                <?php if (isset($f['name'])): ?>
                                    <small class="text-muted d-block"><i class="bi bi-person me-1"></i><?= esc($f['name']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="d-none d-sm-table-cell">
                                <small class="text-muted"><?= isset($f['due_date']) ? date('d M Y', strtotime($f['due_date'])) : '-' ?></small>
                            </td>
                            <td>
                                <?php if ($f['live_amount'] > $f['amount'] && $f['status'] === 'pending'): ?>
                                    <del class="text-muted small">PKR <?= number_format($f['amount'],2) ?></del><br>
                                    <span class="fw-bold text-danger">PKR <?= number_format($f['live_amount'],2) ?></span>
                                    <span class="live-badge" style="background:#ef233c22;color:#ef233c;">Live</span>
                                    <?php if (isset($f['due_date'])): ?>
                                        <?php $daysOver = max(0,(int)ceil((time()-strtotime($f['due_date']))/86400)); ?>
                                        <br><small class="text-muted"><?= $daysOver ?> day(s) &times; PKR 2/day</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="fw-bold">PKR <?= number_format($f['live_amount'],2) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($f['status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">Pending</span>
                                <?php elseif ($f['status'] === 'paid'): ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm">Paid</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2 shadow-sm">Waived</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($f['status'] === 'pending'): ?>
                                    <?php if ($f['live_amount'] >= 100): ?>
                                        <a href="<?= base_url('fines/challan/'.$f['id']) ?>" class="btn btn-sm btn-brand rounded-pill px-3 shadow-sm">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>Generate Challan
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border rounded-pill px-3 shadow-sm" disabled
                                                title="Challan available after 50 days overdue (PKR 100)">
                                            <i class="bi bi-cash me-1"></i>Pay at Counter
                                        </button>
                                        <br><small class="text-muted" style="font-size:.7rem;">
                                            Challan unlocks at PKR 100 (<?= max(0, 50 - (isset($f['due_date']) ? (int)ceil((time()-strtotime($f['due_date']))/86400) : 0)) ?> day(s) left)
                                        </small>
                                    <?php endif; ?>
                                    <?php if (session()->get('role') === 'admin'): ?>
                                        <button class="btn btn-sm btn-success rounded-pill mt-1 d-block">Mark Paid</button>
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill mt-1 d-block">Waive</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted small">No action needed</span>
                                <?php endif; ?>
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
