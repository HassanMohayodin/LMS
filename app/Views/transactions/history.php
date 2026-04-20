<?= view('templates/sidebar') ?>

<div class="row align-items-center mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-0">Transaction History</h3>
        <p class="text-muted mb-0">Books you have issued and returned</p>
    </div>
</div>

<div class="glass-card p-4">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if(empty($transactions)): ?>
        <div class="text-center p-5">
            <i class="bi bi-clock-history fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold">No Transactions Found</h5>
            <p class="text-muted">You haven't issued any books yet.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Book Details</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <?php if(session()->get('role') == 'admin'): ?>
                        <th>Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($transactions as $t): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= esc($t['title']) ?></div>
                                <small class="text-muted">ISBN: <?= esc($t['isbn']) ?></small>
                            </td>
                            <td><?= date('d M, Y', strtotime($t['issue_date'])) ?></td>
                            <td>
                                <?php 
                                    $dueDate = strtotime($t['due_date']);
                                    $isOverdue = time() > $dueDate && $t['status'] == 'issued';
                                ?>
                                <span class="<?= $isOverdue ? 'text-danger fw-bold' : '' ?>">
                                    <?= date('d M, Y', $dueDate) ?>
                                    <?php if($isOverdue): ?>
                                        <i class="bi bi-exclamation-circle ms-1" title="Overdue"></i>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <?= $t['return_date'] ? date('d M, Y', strtotime($t['return_date'])) : '<span class="text-muted">-</span>' ?>
                            </td>
                            <td>
                                <?php if($t['status'] == 'issued'): ?>
                                    <span class="badge bg-warning text-dark border px-3 py-2 rounded-pill">Issued</span>
                                <?php elseif($t['status'] == 'returned'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">Returned</span>
                                <?php endif; ?>
                            </td>
                            <?php if(session()->get('role') == 'admin'): ?>
                            <td>
                                <?php if($t['status'] == 'issued'): ?>
                                    <a href="<?= base_url('transactions/return/'.$t['id']) ?>" class="btn btn-sm btn-primary" onclick="return confirm('Confirm book return?')">Return</a>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</div> <!-- .content -->
</div> <!-- .wrapper -->
