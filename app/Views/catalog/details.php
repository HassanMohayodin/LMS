<?= view('templates/sidebar') ?>

<div class="row align-items-center mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mb-2">
                <li class="breadcrumb-item"><a href="<?= base_url('catalog') ?>" class="text-decoration-none text-muted">Catalog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Book Details</li>
            </ol>
        </nav>
        <h3 class="fw-bold mb-0">Book Details</h3>
    </div>
</div>

<div class="glass-card p-5">
    <div class="row g-5">
        <div class="col-md-4 text-center">
            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center mx-auto mb-4" style="height: 350px; width: 100%; max-width: 280px; box-shadow: inset 0 0 20px rgba(0,0,0,0.05);">
                <i class="bi bi-journal-text text-muted opacity-25" style="font-size: 8rem;"></i>
            </div>
            
            <?php if($book['status'] == 'available'): ?>
                <span class="badge bg-success rounded-pill px-4 py-2 fs-6 mb-3 w-100 shadow-sm"><i class="bi bi-check-circle me-2"></i>Available</span>
            <?php else: ?>
                <span class="badge bg-danger rounded-pill px-4 py-2 fs-6 mb-3 w-100 shadow-sm"><i class="bi bi-x-circle me-2"></i>Currently Issued</span>
            <?php endif; ?>
            
            <?php if(session()->get('role') == 'admin'): ?>
                <a href="<?= base_url('admin/books/edit/'.$book['id']) ?>" class="btn btn-outline-secondary w-100 rounded-pill mb-2">Edit Book</a>
            <?php endif; ?>
        </div>
        
        <div class="col-md-8">
            <h2 class="fw-bold mb-2" style="color: var(--text-dark);"><?= esc($book['title']) ?></h2>
            <h5 class="text-muted mb-4">by <span class="text-brand fw-medium" style="color: var(--brand-color);"><?= esc($book['author']) ?></span></h5>
            
            <div class="d-flex gap-2 flex-wrap mb-5">
                <?php if($book['course_code']): ?>
                    <span class="badge bg-secondary px-3 py-2 fs-6 rounded-pill"><?= esc($book['course_code']) ?></span>
                <?php endif; ?>
                <?php if($book['degree_program']): ?>
                    <span class="badge bg-dark px-3 py-2 fs-6 rounded-pill"><?= esc($book['degree_program']) ?></span>
                <?php endif; ?>
                <?php if($book['css']): ?>
                    <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill">CSS Preparation</span>
                <?php endif; ?>
                <?php if($book['gat']): ?>
                    <span class="badge bg-info text-dark px-3 py-2 fs-6 rounded-pill">GAT Material</span>
                <?php endif; ?>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-bold" style="letter-spacing: 1px;">ISBN Number</small>
                        <span class="fs-5 fw-medium"><?= esc($book['isbn'] ?: 'Not Available') ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase fw-bold" style="letter-spacing: 1px;">Added On</small>
                        <span class="fs-5 fw-medium"><?= date('F j, Y', strtotime($book['added_at'])) ?></span>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-3 mt-auto">
                <?php if($book['status'] === 'available'): ?>
                    <div class="alert alert-success border-0 rounded-3 px-4 py-3 d-flex align-items-center gap-2 mb-0 shadow-sm">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span class="fw-semibold">This book is available at the library counter. Visit to issue it directly.</span>
                    </div>
                <?php else: ?>
                    <?php if($reqType === 'preissue'): ?>
                        <button class="btn btn-warning btn-lg rounded-pill px-5 shadow" disabled>
                            <i class="bi bi-check-circle me-2"></i> On Waitlist ✓
                        </button>
                    <?php else: ?>
                        <button class="btn btn-outline-warning btn-lg rounded-pill px-5 shadow req-btn-preissue"
                                data-book-id="<?= $book['id'] ?>"
                                data-url="<?= base_url('books/preissue/'.$book['id']) ?>">
                            <i class="bi bi-bell me-2"></i> Request Pre-Issue
                        </button>
                    <?php endif; ?>
                    <button class="btn btn-light btn-lg rounded-pill px-4 text-muted border" disabled>
                        <i class="bi bi-bell-slash me-2"></i> Notify me when available
                    </button>
                <?php endif; ?>
            </div>

<!-- Toast notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999;">
    <div id="reqToast" class="toast align-items-center text-white border-0 rounded-3" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMsg"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.req-btn-preissue').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const url  = this.dataset.url;
        const self = this;
        fetch(url, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': '<?= csrf_hash() ?>' } })
            .then(r => r.json()).then(data => {
                const toast    = document.getElementById('reqToast');
                const toastMsg = document.getElementById('toastMsg');
                toastMsg.textContent = data.message;
                toast.classList.remove('bg-success','bg-danger');
                toast.classList.add(data.success ? 'bg-success' : 'bg-danger');
                new bootstrap.Toast(toast, {delay: 4000}).show();
                if (data.success) {
                    self.disabled = true;
                    self.innerHTML = '<i class="bi bi-check-circle me-2"></i>On Waitlist ✓';
                    self.classList.remove('btn-outline-warning');
                    self.classList.add('btn-warning');
                }
            })
            .catch(() => {
                const toast = document.getElementById('reqToast');
                document.getElementById('toastMsg').textContent = 'Request failed. Please try again.';
                toast.classList.add('bg-danger');
                new bootstrap.Toast(toast,{delay:3000}).show();
            });
    });
});
</script>
        </div>
    </div>
</div>

</div> <!-- .content -->
</div> <!-- .wrapper -->
