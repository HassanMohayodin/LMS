<div class="main-container d-flex align-items-center justify-content-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="color: var(--brand-color);">
                        <i class="bi bi-book-half me-2"></i>LMS
                    </h2>
                    <p class="text-muted">Login to your account</p>
                </div>
                
                <div class="glass-card p-5">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger shadow-sm border-0 rounded-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($validation)): ?>
                        <div class="alert alert-danger shadow-sm border-0 rounded-3">
                            <?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('login') ?>" method="post">
                        <div class="mb-4">
                            <label for="email" class="form-label fw-medium text-muted">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" value="<?= set_value('email') ?>" required placeholder="Enter your email">
                            </div>
                        </div>
                        <div class="mb-5">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-medium text-muted mb-0">Password</label>
                                <a href="#" class="text-decoration-none small" style="color: var(--brand-color);">Forgot Password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" required placeholder="Enter your password">
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-brand btn-lg">Sign In</button>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-4 text-muted small">
                    &copy; <?= date('Y') ?> Advanced Library Management System
                </div>
            </div>
        </div>
    </div>
</div>
