<?= view('templates/sidebar') ?>

<style>
.course-badge { font-size:.7rem; padding:3px 10px; border-radius:30px; }
.book-suggest-card { border-radius:12px; border:1.5px solid #eef0fd; transition:transform .2s,box-shadow .2s; }
.book-suggest-card:hover { transform:translateY(-2px); box-shadow:0 8px 22px rgba(0,0,0,.08); }
</style>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-info h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-journal-bookmark fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Books Issued</div>
                    <div class="fw-bold fs-3"><?= $issuedCount ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-warning h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small">Overdue</div>
                    <div class="fw-bold fs-3 <?= $overdueCount > 0 ? 'text-danger' : '' ?>"><?= $overdueCount ?></div>
                    <?php if ($overdueCount > 0): ?>
                    <a href="<?= base_url('transactions/history') ?>" class="btn btn-sm btn-warning rounded-pill px-2 mt-1" style="font-size:.7rem;"><i class="bi bi-eye me-1"></i>View</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-primary h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-lightbulb-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Courses Assigned</div>
                    <div class="fw-bold fs-3"><?= count($courses) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 p-md-4 stat-card border-start border-4 border-danger h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 p-md-3 flex-shrink-0">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small">Unpaid Fines</div>
                    <div class="fw-bold fs-3 text-danger">PKR <?= number_format($liveFinePKR, 2) ?></div>
                    <?php if ($liveFinePKR > 0): ?>
                    <a href="<?= base_url('fines') ?>" class="btn btn-sm btn-danger rounded-pill px-2 mt-1" style="font-size:.7rem;"><i class="bi bi-eye me-1"></i>View</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course-Based Book Suggestions -->
<div class="glass-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-lightbulb-fill me-2" style="color:#4361ee;"></i>Reference Books for Your Courses</h5>
            <small class="text-muted">Books matched to your assigned courses: 
                <?php foreach ($courses as $i => $c): ?>
                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary"><?= esc($c['course_code']) ?> <?= esc($c['course_name']) ?></span>
                <?php endforeach; ?>
            </small>
        </div>
        <a href="<?= base_url('catalog') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Browse All</a>
    </div>

    <?php if (empty($suggestedBooks)): ?>
        <div class="text-center py-4">
            <i class="bi bi-book text-muted fs-1"></i>
            <p class="text-muted mt-2">No books found for your assigned courses yet. Browse the catalog.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($suggestedBooks as $b):
                $isAvail = $b['status'] === 'available';
            ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="book-suggest-card p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary" style="font-size:.7rem;"><?= esc($b['course_code']) ?></span>
                        <span class="badge rounded-pill" style="background:<?= $isAvail ? '#2b934822' : '#ef233c22' ?>;color:<?= $isAvail ? '#2b9348' : '#ef233c' ?>;font-size:.7rem;">
                            <span style="width:7px;height:7px;border-radius:50%;background:<?= $isAvail ? '#2b9348' : '#ef233c' ?>;display:inline-block;vertical-align:middle;margin-right:3px;"></span>
                            <?= $isAvail ? 'Available' : 'Borrowed' ?>
                        </span>
                    </div>
                    <div class="fw-semibold small mb-1"><?= esc($b['title']) ?></div>
                    <div class="text-muted" style="font-size:.75rem;"><i class="bi bi-person me-1"></i><?= esc($b['author']) ?></div>
                    <?php if (!empty($b['description'])): ?>
                        <div class="text-muted mt-2" style="font-size:.72rem;"><?= esc(substr($b['description'],0,80)) ?>...</div>
                    <?php endif; ?>
                    <a href="<?= base_url('catalog?query='.urlencode($b['title'])) ?>" class="btn btn-sm btn-brand w-100 mt-2 rounded-pill" style="font-size:.78rem;">
                        <i class="bi bi-search me-1"></i>Find in Catalog
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Active Transactions -->
<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Currently Issued Books</h6>
        <a href="<?= base_url('transactions/history') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Full History</a>
    </div>
    <?php if (empty($activeTxns)): ?>
        <p class="text-muted text-center py-3 small">No books currently issued.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead class="table-light">
                    <tr><th>Book</th><th>Author</th><th>Due Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($activeTxns as $t):
                        $isOverdue = strtotime($t['due_date']) < time();
                    ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($t['title']) ?></td>
                        <td class="text-muted"><?= esc($t['author'] ?? '') ?></td>
                        <td><?= date('d M Y', strtotime($t['due_date'])) ?></td>
                        <td>
                            <span class="badge rounded-pill <?= $isOverdue ? 'bg-danger' : 'bg-success' ?>">
                                <?= $isOverdue ? 'Overdue' : 'On Time' ?>
                            </span>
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
