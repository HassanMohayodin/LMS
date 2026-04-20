<?= view('templates/sidebar') ?>

<style>
/* ── Dashboard responsive overrides ── */
.stat-card { border-radius: 16px; transition: transform .2s, box-shadow .2s; }
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,.09); }
.fine-banner { background: linear-gradient(135deg,#fde8eb,#fff3e0); border-left: 4px solid #ef233c; border-radius: 12px; }
.suggest-card { border-radius: 14px; border: 1.5px solid transparent; transition: border-color .2s, transform .2s; }
.suggest-card:hover { border-color: var(--brand-color); transform: translateY(-2px); }
.btn-req { min-width: 120px; font-size: .8rem; }
@media (max-width: 576px) {
    .stat-row .col-md-4 { margin-bottom: .75rem; }
    .btn-req { min-width: 90px; }
}
</style>

<?php
$semNames  = [1=>'1st',2=>'2nd',3=>'3rd',4=>'4th',5=>'5th',6=>'6th',7=>'7th',8=>'8th'];
$semColors = [1=>'#4361ee',2=>'#3a86ff',3=>'#2ec4b6',4=>'#8338ec',5=>'#fb8500',6=>'#ef233c',7=>'#2b9348',8=>'#1d3557'];
$sem       = (int)($semester ?? 5);
$semColor  = $semColors[$sem] ?? '#4361ee';
$semLabel  = ($semNames[$sem] ?? $sem) . ' Semester';
?>



<!-- ── Stats Row ── -->
<div class="row g-3 mb-4 stat-row">
    <div class="col-6 col-md-4">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-primary h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-book fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Books Issued</div>
                    <div class="fw-bold fs-3"><?= $issuedCount ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-warning h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small">Overdue</div>
                    <div class="fw-bold fs-3 <?= $overdueCount > 0 ? 'text-danger' : '' ?>"><?= $overdueCount ?></div>
                    <?php if ($overdueCount > 0): ?>
                    <a href="<?= base_url('transactions/history') ?>" class="btn btn-sm btn-warning rounded-pill px-3 mt-2" style="font-size:.75rem;">
                        <i class="bi bi-eye me-1"></i>View Overdue
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-danger h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small">Unpaid Fines</div>
                    <div class="fw-bold fs-3 text-danger">PKR <?= number_format($liveFinePKR, 2) ?></div>
                    <?php if ($liveFinePKR > 0): ?>
                    <a href="<?= base_url('fines') ?>" class="btn btn-sm btn-danger rounded-pill px-3 mt-2" style="font-size:.75rem;">
                        <i class="bi bi-eye me-1"></i>View Fines
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Main Row ── -->
<div class="row g-4">
    <!-- Book Suggestions (current semester) -->
    <div class="col-lg-8">
        <div class="glass-card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lightbulb-fill me-2" style="color:<?= $semColor ?>"></i>
                        <?= $semLabel ?> — Recommended Books
                    </h5>
                    <small class="text-muted"><?= count($suggestions) ?> books for your current semester</small>
                </div>
                <a href="<?= base_url('suggestions/' . $semester) ?>" class="btn btn-sm btn-outline-primary rounded-pill">See All</a>
            </div>

            <?php if (empty($suggestions)): ?>
                <p class="text-muted text-center py-3">No suggestions for this semester yet.</p>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($suggestions as $s):
                        $bookId  = null; // Suggestions don't tie to Books table by default
                        $reqType = null;
                    ?>
                    <div class="col-12 col-sm-6">
                        <div class="suggest-card glass-card p-3" style="border-color:<?= $semColor ?>22;">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <span class="badge rounded-pill mb-1" style="background:<?= $semColor ?>22;color:<?= $semColor ?>;font-size:.7rem;"><?= esc($s['course_code']) ?></span>
                                    <div class="fw-semibold small"><?= esc($s['title']) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><i class="bi bi-person me-1"></i><?= esc($s['author']) ?></div>
                                </div>
                                <a href="<?= base_url('catalog?query='.urlencode($s['title'])) ?>" class="btn btn-sm btn-brand rounded-pill px-2 btn-req flex-shrink-0" style="font-size:.72rem;">
                                    <i class="bi bi-search me-1"></i>Find
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upcoming Due Dates -->
    <div class="col-lg-4">
        <div class="glass-card p-3 p-md-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-event me-2 text-warning"></i>Active Books & Due Dates</h6>

            <?php if (empty($activeTxns)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                    <p class="text-muted small mt-2">No books currently issued.</p>
                </div>
            <?php else: ?>
                <?php foreach ($activeTxns as $txn):
                    $isOverdue = strtotime($txn['due_date']) < time();
                    $daysLeft  = (int)ceil((strtotime($txn['due_date']) - time()) / 86400);
                    $daysLate  = abs($daysLeft);
                ?>
                <div class="d-flex align-items-start mb-3 pb-3 border-bottom gap-3">
                    <div class="rounded-2 text-center p-2 flex-shrink-0 <?= $isOverdue ? 'bg-danger text-white' : 'bg-light text-dark' ?>" style="min-width:54px;">
                        <strong class="d-block" style="font-size:.65rem;"><?= date('M', strtotime($txn['due_date'])) ?></strong>
                        <span class="fs-5 fw-bold lh-1"><?= date('d', strtotime($txn['due_date'])) ?></span>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-semibold text-truncate small"><?= esc($txn['title']) ?></div>
                        <small class="<?= $isOverdue ? 'text-danger' : 'text-muted' ?>">
                            <i class="bi bi-<?= $isOverdue ? 'exclamation-circle' : 'clock' ?> me-1"></i>
                            <?= $isOverdue ? "{$daysLate} day(s) overdue" : "{$daysLeft} day(s) left" ?>
                        </small>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <a href="<?= base_url('transactions/history') ?>" class="btn btn-sm btn-outline-secondary w-100 rounded-pill mt-2">
                <i class="bi bi-clock-history me-1"></i>Full History
            </a>
        </div>
    </div>
</div>

<!-- ── Catalog Quick Access (Available + Borrowed with Buttons) ── -->
<div class="glass-card p-3 p-md-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-grid-fill me-2" style="color:var(--brand-color)"></i>Currently Issued Books</h6>
        <a href="<?= base_url('catalog') ?>" class="btn btn-sm btn-brand rounded-pill px-3">Browse Catalog</a>
    </div>

    <?php if (empty($activeTxns)): ?>
        <p class="text-muted text-center py-2 small">No books currently issued. Browse the catalog to request books.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Book</th>
                        <th class="d-none d-sm-table-cell">Author</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($activeTxns as $txn):
                    $isOverdue = strtotime($txn['due_date']) < time();
                ?>
                    <tr>
                        <td class="fw-semibold small"><?= esc($txn['title']) ?></td>
                        <td class="text-muted small d-none d-sm-table-cell"><?= esc($txn['author'] ?? '') ?></td>
                        <td class="small"><?= date('d M Y', strtotime($txn['due_date'])) ?></td>
                        <td>
                            <?php if ($isOverdue): ?>
                                <span class="badge bg-danger rounded-pill">Overdue</span>
                            <?php else: ?>
                                <span class="badge bg-success rounded-pill">On Time</span>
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
