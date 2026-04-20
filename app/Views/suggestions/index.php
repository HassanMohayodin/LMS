<?php echo view('templates/sidebar'); ?>

<?php
// Semester color palette (1-8)
$semColors = [
    1 => ['bg' => '#4361ee', 'light' => '#eef0fd'],
    2 => ['bg' => '#3a86ff', 'light' => '#eef5ff'],
    3 => ['bg' => '#06d6a0', 'light' => '#e8faf5'],
    4 => ['bg' => '#f72585', 'light' => '#fde8f4'],
    5 => ['bg' => '#fb8500', 'light' => '#fff3e0'],
    6 => ['bg' => '#7209b7', 'light' => '#f3e8ff'],
    7 => ['bg' => '#ef233c', 'light' => '#fde8eb'],
    8 => ['bg' => '#2b9348', 'light' => '#e8f5ec'],
];
$color      = $semColors[$activeSem] ?? $semColors[1];
$semLabels  = [
    1 => '1st Semester', 2 => '2nd Semester', 3 => '3rd Semester',
    4 => '4th Semester', 5 => '5th Semester', 6 => '6th Semester',
    7 => '7th Semester', 8 => '8th Semester',
];
?>

<style>
    .sem-btn {
        border: 2px solid #e0e0e0;
        background: #fff;
        border-radius: 12px;
        padding: 10px 18px;
        font-weight: 600;
        color: #555;
        transition: all 0.25s ease;
        font-size: 0.88rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sem-btn:hover {
        border-color: var(--brand-color);
        color: var(--brand-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(67,97,238,0.15);
    }
    .sem-btn.active-sem {
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    .book-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #f0f0f0;
        padding: 20px 22px;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.09);
        border-color: transparent;
    }
    .book-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px;
        height: 100%;
        border-radius: 4px 0 0 4px;
    }
    .course-badge {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 50px;
        letter-spacing: 0.5px;
    }
    .sem-header-card {
        border-radius: 16px;
        padding: 28px 32px;
        color: #fff;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }
    .sem-header-card::after {
        content: '\f18d';
        font-family: 'Bootstrap-icons';
        position: absolute;
        right: 24px; bottom: -10px;
        font-size: 7rem;
        opacity: 0.12;
        line-height: 1;
    }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
</style>

<!-- Page Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <h3 class="fw-bold mb-0"><i class="bi bi-lightbulb-fill me-2" style="color: var(--brand-color);"></i>Book Suggestions</h3>
        <p class="text-muted mb-0">Curated reading list based on your current semester</p>
    </div>
</div>

<!-- Semester Selector -->
<div class="glass-card p-4 mb-4">
    <p class="text-muted small fw-semibold mb-3 text-uppercase" style="letter-spacing:1px;">Select Your Semester</p>
    <div class="d-flex flex-wrap gap-2">
        <?php for ($s = 1; $s <= 8; $s++): ?>
            <?php $c = $semColors[$s]; ?>
            <a href="<?= base_url('suggestions/' . $s) ?>"
               class="sem-btn <?= $s == $activeSem ? 'active-sem' : '' ?>"
               style="<?= $s == $activeSem ? "background:{$c['bg']};" : '' ?>">
                <i class="bi bi-mortarboard-fill"></i>
                Sem <?= $s ?>
                <?php if (isset($counts[$s])): ?>
                    <span class="badge rounded-pill ms-1"
                          style="background:<?= $s == $activeSem ? 'rgba(255,255,255,0.3)' : $c['bg'] ?>;color:#fff;font-size:0.7rem;">
                        <?= $counts[$s] ?>
                    </span>
                <?php endif; ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<!-- Active Semester Banner -->
<div class="sem-header-card mb-4" style="background: linear-gradient(135deg, <?= $color['bg'] ?>, <?= $color['bg'] ?>cc);">
    <div class="d-flex align-items-center gap-3">
        <div style="background:rgba(255,255,255,0.2);border-radius:12px;padding:14px 18px;">
            <i class="bi bi-book-fill fs-2"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1"><?= $semLabels[$activeSem] ?> — Recommended Books</h4>
            <p class="mb-0 opacity-75">
                <?= count($suggestions) ?> book<?= count($suggestions) != 1 ? 's' : '' ?> recommended for this semester
            </p>
        </div>
    </div>
</div>

<!-- Book Suggestion Cards -->
<?php if (empty($suggestions)): ?>
    <div class="glass-card">
        <div class="empty-state">
            <div style="background:<?= $color['light'] ?>;border-radius:50%;width:80px;height:80px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;">
                <i class="bi bi-journal-x" style="font-size:2.2rem;color:<?= $color['bg'] ?>;"></i>
            </div>
            <h5 class="fw-bold">No suggestions yet</h5>
            <p class="text-muted">No book suggestions have been added for this semester.</p>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($suggestions as $i => $book): ?>
            <div class="col-md-6 col-lg-4">
                <div class="book-card h-100" style="border-left: 4px solid <?= $color['bg'] ?>;">
                    <!-- Book Icon + Badge -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div style="background:<?= $color['light'] ?>;border-radius:10px;width:46px;height:46px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-journal-text" style="font-size:1.3rem;color:<?= $color['bg'] ?>;"></i>
                        </div>
                        <span class="course-badge"
                              style="background:<?= $color['light'] ?>;color:<?= $color['bg'] ?>;">
                            <?= esc($book['course_code']) ?>
                        </span>
                    </div>

                    <!-- Book Title -->
                    <h6 class="fw-bold mb-1" style="font-size:0.97rem;line-height:1.4;color:#1a1a2e;">
                        <?= esc($book['title']) ?>
                    </h6>

                    <!-- Author -->
                    <p class="text-muted mb-3" style="font-size:0.85rem;">
                        <i class="bi bi-person me-1"></i><?= esc($book['author'] ?? 'Unknown Author') ?>
                    </p>

                    <!-- Search Catalog Button -->
                    <a href="<?= base_url('catalog?query=' . urlencode($book['title'])) ?>"
                       class="btn btn-sm w-100 fw-semibold"
                       style="background:<?= $color['light'] ?>;color:<?= $color['bg'] ?>;border-radius:8px;border:1px solid <?= $color['bg'] ?>22;transition:all 0.2s;">
                        <i class="bi bi-search me-1"></i>Find in Catalog
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</div><!-- .content -->
</div><!-- .wrapper -->
