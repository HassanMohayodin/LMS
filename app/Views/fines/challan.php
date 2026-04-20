<?= view('templates/sidebar') ?>

<style>
@media print {
    @page { size: A4 portrait; margin: 8mm 10mm; }
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    html, body { width: 210mm; }
    .no-print { display: none !important; }
    .sidebar, nav.sidebar, .sidebar-overlay { display: none !important; }
    .top-navbar { display: none !important; }
    .wrapper { display: block !important; }
    .content { padding: 0 !important; width: 100% !important; }
    .challan-box { border: 1.5px solid #000 !important; box-shadow: none !important;
                   max-width: 100% !important; page-break-inside: avoid; }
    .challan-header { padding: 10px 14px !important; }
    .challan-amount-box { padding: 8px 12px !important; }
    .p-4 { padding: 10px !important; }
    .p-3 { padding: 7px !important; }
    .mb-4, .mb-3 { margin-bottom: 8px !important; }
    .mt-4 { margin-top: 16px !important; }
    .gap-4 { gap: 16px !important; }
    div[style*="font-size:2.8rem"] { font-size: 1.8rem !important; }
    table { font-size: 9px !important; }
    h4 { font-size: 13px !important; }
    h6 { font-size: 10px !important; }
    small, .small { font-size: 8px !important; }
    .shadow { box-shadow: none !important; }
}
.challan-box { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; }
.challan-header { background: linear-gradient(135deg, #1d3557, #457b9d); color: #fff; }
.challan-amount-box { background: linear-gradient(135deg, #fff8f0, #fff3e0); border: 2px dashed #fb8500; border-radius: 12px; }
</style>

<div class="no-print d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0">Fine Challan</h3>
        <p class="text-muted mb-0 small">Printable payment challan — University of Gujrat</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-brand rounded-pill px-4">
            <i class="bi bi-printer me-2"></i>Print Challan
        </button>
        <a href="<?= base_url('fines') ?>" class="btn btn-light rounded-pill px-3 border">
            <i class="bi bi-arrow-left me-1"></i>Back to Fines
        </a>
    </div>
</div>

<!-- Challan Box -->
<div class="challan-box shadow">

    <!-- Header -->
    <div class="challan-header text-center p-4">
        <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
            <i class="bi bi-bank2 fs-1"></i>
            <div class="text-start">
                <h4 class="fw-bold mb-0">University of Gujrat (UOG)</h4>
                <small class="opacity-75">Library Management System — Fine Payment Challan</small>
            </div>
        </div>
        <div class="d-flex justify-content-center gap-4 mt-3">
            <div class="text-center">
                <div class="opacity-75 small">Challan No.</div>
                <div class="fw-bold">#CHN-<?= str_pad($fine['id'], 5, '0', STR_PAD_LEFT) ?></div>
            </div>
            <div class="text-center">
                <div class="opacity-75 small">Issue Date</div>
                <div class="fw-bold"><?= date('d M Y') ?></div>
            </div>
            <div class="text-center">
                <div class="opacity-75 small">Valid Until</div>
                <div class="fw-bold"><?= date('d M Y', strtotime('+7 days')) ?></div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <!-- Student Details + Book Details side by side -->
        <div class="row g-3 mb-4">
            <!-- Student Info -->
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background:#f0f4ff;border:1px solid #c5d0f0;">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-person-badge me-2"></i>Student Information</h6>
                    <table class="table table-sm mb-0" style="font-size:.875rem;">
                        <tr><th class="border-0 text-muted fw-normal" style="width:45%;">Student Name</th><td class="border-0 fw-semibold"><?= esc($fine['user_name']) ?></td></tr>
                        <tr><th class="border-0 text-muted fw-normal">Student ID</th><td class="border-0 fw-semibold"><?= esc($fine['student_id'] ?? 'N/A') ?></td></tr>
                        <tr><th class="border-0 text-muted fw-normal">Email</th><td class="border-0"><?= esc($fine['email']) ?></td></tr>
                    </table>
                </div>
            </div>
            <!-- Book Info -->
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background:#f0fff4;border:1px solid #b2dfdb;">
                    <h6 class="fw-bold mb-3 text-success"><i class="bi bi-book me-2"></i>Book Information</h6>
                    <table class="table table-sm mb-0" style="font-size:.875rem;">
                        <tr><th class="border-0 text-muted fw-normal" style="width:45%;">Book Title</th><td class="border-0 fw-semibold"><?= esc($fine['book_title']) ?></td></tr>
                        <tr><th class="border-0 text-muted fw-normal">ISBN</th><td class="border-0"><?= esc($fine['book_isbn'] ?? 'N/A') ?></td></tr>
                        <tr><th class="border-0 text-muted fw-normal">Due Date</th><td class="border-0 text-danger fw-semibold"><?= date('d M Y', strtotime($fine['due_date'])) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Fine Breakdown -->
        <div class="table-bordered mb-4" style="border:1px solid #dee2e6;border-radius:8px;overflow:hidden;">
            <table class="table table-sm mb-0" style="font-size:.875rem;">
                <thead class="table-light">
                    <tr><th>Description</th><th class="text-end">Detail</th><th class="text-end">Amount</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Library Fine — Overdue Return</td>
                        <td class="text-end text-muted"><?= max(0, (int)ceil((time() - strtotime($fine['due_date'])) / 86400)) ?> days × PKR 2</td>
                        <td class="text-end"><?php $calc = min($fine['live_amount'], 100); echo 'PKR ' . number_format($calc, 2); ?></td>
                    </tr>
                    <?php if ($fine['live_amount'] > 100): ?>
                    <tr class="table-warning">
                        <td colspan="2">Additional fine (exceeds cap)</td>
                        <td class="text-end fw-semibold">PKR <?= number_format($fine['live_amount'] - 100, 2) ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="2" class="text-end">Total Amount Due</th>
                        <th class="text-end">PKR <?= number_format($fine['live_amount'], 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Amount highlight -->
        <div class="challan-amount-box text-center p-4 mb-4">
            <div class="text-muted fw-bold text-uppercase small mb-1" style="letter-spacing:1px;">Total Fine Amount</div>
            <div style="font-size:2.8rem;font-weight:900;color:#ef233c;line-height:1;">
                PKR <?= number_format($fine['live_amount'], 2) ?>
            </div>
            <small class="text-muted mt-1 d-block">
                <?= $fine['live_amount'] >= 100 ? '⚠️ Fine capped at PKR 100 base rate + additional charges' : 'Please clear this fine at the library counter' ?>
            </small>
        </div>

        <!-- Payment Instructions -->
        <div class="p-3 rounded-3 mb-4" style="background:#fff8f0;border:1px solid #fddcb5;">
            <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2 text-warning"></i>Payment Instructions</h6>
            <ol class="mb-0 small" style="padding-left:1.2rem;">
                <li>Present this challan at the <strong>Library Counter, University of Gujrat</strong>.</li>
                <li>Pay the total amount in cash and collect an official receipt.</li>
                <li>This challan is valid for <strong>7 days</strong> from the date of issue.</li>
                <li>Fine must be cleared before borrowing further library resources.</li>
            </ol>
        </div>

        <!-- Signatures -->
        <div class="row mt-4 pt-2">
            <div class="col-4 text-center">
                <div style="border-top:1.5px solid #333;padding-top:6px;margin-top:48px;">
                    <small class="text-muted">Student Signature</small>
                </div>
            </div>
            <div class="col-4 text-center">
                <div style="border-top:1.5px solid #333;padding-top:6px;margin-top:48px;">
                    <small class="text-muted">Accounts Officer</small>
                </div>
            </div>
            <div class="col-4 text-center">
                <div style="border-top:1.5px solid #333;padding-top:6px;margin-top:48px;">
                    <small class="text-muted">Library Stamp & Signature</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center p-3 border-top" style="background:#f8f9fc;font-size:.75rem;color:#888;">
        University of Gujrat (UOG) — Library Management System &nbsp;|&nbsp;
        Generated: <?= date('d M Y, h:i A') ?> &nbsp;|&nbsp;
        Challan Ref: #CHN-<?= str_pad($fine['id'], 5, '0', STR_PAD_LEFT) ?>
    </div>
</div>

</div><!-- .content -->
</div><!-- .wrapper -->
