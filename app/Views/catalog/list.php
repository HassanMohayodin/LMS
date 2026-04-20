<?= view('templates/sidebar') ?>

<style>
.book-card { border-radius: 16px; transition: transform .2s, box-shadow .2s; cursor: pointer; }
.book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,.1); }
.status-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
/* Modal */
.modal-book-cover { height: 160px; border-radius: 12px; background: linear-gradient(135deg,#eef0fd,#f8f9fc); display: flex; align-items: center; justify-content: center; }
@media (max-width: 576px) {
    .filters-sidebar { display: none; }
    .filters-toggle { display: block !important; }
    #filterCollapse { margin-bottom: 1rem; }
}
</style>

<!-- Page Header -->
<div class="row align-items-center mb-4 flex-wrap gap-2">
    <div class="col">
        <h3 class="fw-bold mb-0">Book Catalog</h3>
        <p class="text-muted mb-0 small">Browse and search for resources</p>
    </div>
    <div class="col-12 col-md-5">
        <div class="input-group shadow-sm border-0 rounded-pill bg-white overflow-hidden p-1">
            <input type="text" id="liveSearchInput" class="form-control border-0 shadow-none bg-transparent"
                   placeholder="Search by Title, Author, ISBN..." value="<?= esc($search_query) ?>" autocomplete="off">
            <button id="searchBtn" class="btn btn-brand rounded-pill px-3" type="button"><i class="bi bi-search"></i></button>
        </div>
    </div>
</div>

<!-- Mobile filter toggle -->
<button class="btn btn-outline-secondary rounded-pill mb-3 d-md-none filters-toggle" style="display:none;"
        data-bs-toggle="collapse" data-bs-target="#filterCollapse">
    <i class="bi bi-funnel me-1"></i>Filters
</button>

<div class="row g-4">
    <!-- Filters Sidebar -->
    <div class="col-md-3 filters-sidebar">
        <div class="glass-card p-4 sticky-top" style="top:20px;">
            <h5 class="fw-bold mb-3"><i class="bi bi-funnel me-2" style="color:var(--brand-color);"></i>Filters</h5>
            <form action="<?= base_url('catalog') ?>" method="get">
                <input type="hidden" name="query" value="<?= esc($search_query) ?>">
                <div class="mb-3">
                    <label class="form-label fw-medium text-muted small">Course Code</label>
                    <input type="text" class="form-control" name="course_code" placeholder="e.g. CS101"
                           value="<?= esc($filters['course_code'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium text-muted small">Degree Program</label>
                    <select class="form-select" name="degree_program">
                        <option value="">All Programs</option>
                        <option value="BSCS" <?= ($filters['degree_program'] ?? '') == 'BSCS' ? 'selected' : '' ?>>BSCS</option>
                        <option value="BSSE" <?= ($filters['degree_program'] ?? '') == 'BSSE' ? 'selected' : '' ?>>BSSE</option>
                        <option value="BBA"  <?= ($filters['degree_program'] ?? '') == 'BBA'  ? 'selected' : '' ?>>BBA</option>
                    </select>
                </div>
                <hr class="text-muted">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="css" value="1" id="cssFilter" <?= !empty($filters['css']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="cssFilter">CSS Books</label>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="gat" value="1" id="gatFilter" <?= !empty($filters['gat']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="gatFilter">GAT Books</label>
                </div>
                <button type="submit" class="btn btn-outline-primary w-100 mb-2">Apply Filters</button>
                <a href="<?= base_url('catalog') ?>" class="btn btn-light w-100">Clear All</a>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="col-12 col-md-9" id="resultsWrapper">
        <?php if (empty($books)): ?>
            <div class="glass-card p-5 text-center" id="noResultsMsg">
                <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
                <h5 class="fw-bold">No books found</h5>
                <p class="text-muted">Try adjusting your search criteria or removing some filters.</p>
            </div>
        <?php else: ?>
            <div class="row g-3 g-md-4" id="booksGrid">
                <?php foreach ($books as $book):
                    $isAvail  = $book['status'] === 'available';
                    $reqType  = $requestMap[$book['id']] ?? null;
                ?>
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden book-card position-relative"
                         data-bs-toggle="modal" data-bs-target="#bookModal<?= $book['id'] ?>">
                        <!-- Status badge top-right -->
                        <span class="position-absolute top-0 end-0 m-3 badge rounded-pill px-3 py-2 shadow-sm"
                              style="background:<?= $isAvail ? '#2b934822' : '#ef233c22' ?>;color:<?= $isAvail ? '#2b9348' : '#ef233c' ?>;">
                            <span class="status-dot me-1" style="background:<?= $isAvail ? '#2b9348' : '#ef233c' ?>;"></span>
                            <?= $isAvail ? 'Available' : 'Borrowed' ?>
                        </span>

                        <div class="card-body p-4">
                            <div class="modal-book-cover mb-3">
                                <i class="bi bi-book text-muted opacity-40" style="font-size:3.5rem;"></i>
                            </div>
                            <h6 class="fw-bold mb-1 text-truncate" title="<?= esc($book['title']) ?>"><?= esc($book['title']) ?></h6>
                            <p class="text-muted small mb-2"><i class="bi bi-person me-1"></i><?= esc($book['author']) ?></p>
                            <div class="d-flex gap-1 flex-wrap mb-3">
                                <?php if ($book['course_code']): ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2" style="font-size:.7rem;"><?= esc($book['course_code']) ?></span>
                                <?php endif; ?>
                                <?php if ($book['css']): ?><span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2" style="font-size:.7rem;">CSS</span><?php endif; ?>
                                <?php if ($book['gat']): ?><span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2" style="font-size:.7rem;">GAT</span><?php endif; ?>
                            </div>
                            <small class="text-muted">ISBN: <?= esc($book['isbn'] ?: 'N/A') ?></small>
                        </div>
                    </div>
                </div>

                <!-- Book Modal -->
                <div class="modal fade" id="bookModal<?= $book['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 rounded-4 shadow-lg">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold"><?= esc($book['title']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="modal-book-cover mb-3" style="height:200px;">
                                            <i class="bi bi-journal-text text-muted opacity-30" style="font-size:5rem;"></i>
                                        </div>
                                        <span class="d-block text-center badge rounded-pill px-4 py-2 fs-6 shadow-sm"
                                              style="background:<?= $isAvail ? '#2b934822' : '#ef233c22' ?>;color:<?= $isAvail ? '#2b9348' : '#ef233c' ?>;">
                                            <i class="bi bi-circle-fill me-2" style="font-size:.5rem;vertical-align:middle;"></i>
                                            <?= $isAvail ? '✅ Available' : '🔴 Currently Borrowed' ?>
                                        </span>
                                    </div>
                                    <div class="col-md-8">
                                        <p class="text-muted mb-1"><i class="bi bi-person me-1"></i><strong>Author:</strong> <?= esc($book['author']) ?></p>
                                        <p class="text-muted mb-1"><i class="bi bi-upc me-1"></i><strong>ISBN:</strong> <?= esc($book['isbn'] ?: 'N/A') ?></p>
                                        <?php if ($book['course_code']): ?><p class="text-muted mb-1"><i class="bi bi-journal-code me-1"></i><strong>Course:</strong> <?= esc($book['course_code']) ?></p><?php endif; ?>
                                        <?php if ($book['degree_program']): ?><p class="text-muted mb-3"><i class="bi bi-mortarboard me-1"></i><strong>Program:</strong> <?= esc($book['degree_program']) ?></p><?php endif; ?>

                                        <?php if (!empty($book['description'])): ?>
                                            <div class="p-3 bg-light rounded-3 mb-3">
                                                <small class="fw-bold text-muted text-uppercase d-block mb-1" style="letter-spacing:.8px;">About this book</small>
                                                <p class="mb-0 small"><?= esc($book['description']) ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Action Button: only for Borrowed books -->
                                        <?php if (!$isAvail): ?>
                                            <?php if ($reqType === 'preissue'): ?>
                                                <button class="btn btn-warning rounded-pill px-4" disabled>
                                                    <i class="bi bi-check-circle me-1"></i>On Waitlist ✓
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-outline-warning rounded-pill px-4 req-btn-preissue"
                                                        data-book-id="<?= $book['id'] ?>"
                                                        data-url="<?= base_url('books/preissue/'.$book['id']) ?>">
                                                    <i class="bi bi-bell me-1"></i>Request Pre-Issue
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <a href="<?= base_url('catalog/details/'.$book['id']) ?>" class="btn btn-light rounded-pill px-3 ms-2">Full Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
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
        e.stopPropagation();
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
                    self.innerHTML = '<i class="bi bi-check-circle me-1"></i>On Waitlist ✓';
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

// ── Live Search ──
(function() {
    const input   = document.getElementById('liveSearchInput');
    const wrapper = document.getElementById('resultsWrapper');
    const searchBtn = document.getElementById('searchBtn');
    if (!input) return;

    // Search button click — navigate to catalog with query param
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            const q = input.value.trim();
            window.location.href = '<?= base_url('catalog') ?>?query=' + encodeURIComponent(q);
        });
    }

    // Press Enter key in search box
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const q = this.value.trim();
            window.location.href = '<?= base_url('catalog') ?>?query=' + encodeURIComponent(q);
        }
    });

    if (!wrapper) return;
    let timer;
    input.addEventListener('input', function() {
        clearTimeout(timer);
        const q = this.value.trim();
        timer = setTimeout(() => {
            const url = '<?= base_url('catalog') ?>?query=' + encodeURIComponent(q) + '&_ajax=1';
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc    = parser.parseFromString(html, 'text/html');
                    const newWrapper = doc.getElementById('resultsWrapper');
                    if (newWrapper) {
                        wrapper.innerHTML = newWrapper.innerHTML;
                        attachPreIssueListeners();
                    }
                })
                .catch(console.error);
        }, 300);
    });

    function attachPreIssueListeners() {
        document.querySelectorAll('.req-btn-preissue').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const url = this.dataset.url;
                const self = this;
                fetch(url, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': '<?= csrf_hash() ?>' } })
                    .then(r => r.json()).then(data => {
                        const toast    = document.getElementById('reqToast');
                        const toastMsg = document.getElementById('toastMsg');
                        if (toast && toastMsg) {
                            toastMsg.textContent = data.message;
                            toast.classList.remove('bg-success','bg-danger');
                            toast.classList.add(data.success ? 'bg-success' : 'bg-danger');
                            new bootstrap.Toast(toast,{delay:4000}).show();
                        }
                        if (data.success) {
                            self.disabled = true;
                            self.innerHTML = '<i class="bi bi-check-circle me-1"></i>On Waitlist ✓';
                            self.classList.remove('btn-outline-warning');
                            self.classList.add('btn-warning');
                        }
                    });
            });
        });
    }
})();
</script>

</div><!-- .content -->
</div><!-- .wrapper -->
