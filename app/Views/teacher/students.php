<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Page Head -->
<div class="page-head">
    <div>
        <h1>Student Management</h1>
        <p><?= count($students) ?> students enrolled in the system.</p>
    </div>
    <div class="page-head-actions">
        <div class="search-bar" style="min-width:220px;">
            <i class="bi bi-search" style="font-size:12px;flex-shrink:0;"></i>
            <input type="text" id="searchInput" placeholder="Search students..." oninput="filterCards(this.value)">
        </div>
        <span class="badge badge-green" style="padding:6px 12px;font-size:12px;" id="countBadge">
            <?= count($students) ?> records
        </span>
    </div>
</div>

<!-- Stats Strip -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px;">
    <?php
    $courses = array_unique(array_filter(array_column($students, 'course')));
    $withPhoto = count(array_filter($students, fn($s) => !empty($s['profile_image'])));
    ?>
    <?php foreach ([
        ['bi-people-fill',      'Total Students', count($students),  '#22c55e'],
        ['bi-book-fill',        'Courses',        count($courses),   '#0ea5e9'],
        ['bi-person-fill',      'With Photo',     $withPhoto,        '#f59e0b'],
    ] as [$icon, $label, $count, $color]): ?>
    <div style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-xs);">
        <div style="width:42px;height:42px;border-radius:11px;background:<?= $color ?>18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi <?= $icon ?>" style="font-size:18px;color:<?= $color ?>;"></i>
        </div>
        <div>
            <div style="font-size:22px;font-weight:800;color:var(--text-1);line-height:1;"><?= $count ?></div>
            <div style="font-size:11px;color:var(--text-3);font-weight:500;margin-top:3px;"><?= $label ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Student Cards Grid -->
<?php if (!empty($students)): ?>
<div id="studentCards" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;">
    <?php foreach ($students as $s): ?>
    <div class="student-card"
         data-search="<?= strtolower(esc($s['name']) . ' ' . esc($s['email'] ?? '') . ' ' . esc($s['course'] ?? '') . ' ' . esc($s['student_id'] ?? '')) ?>"
         style="background:#fff;border:1px solid var(--border);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);transition:all .2s;"
         onmouseover="this.style.boxShadow='0 8px 24px rgba(34,197,94,.12)';this.style.borderColor='var(--green-border)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-xs)';this.style.borderColor='var(--border)';this.style.transform='translateY(0)'">

        <div style="height:3px;background:linear-gradient(90deg,#22c55e,#16a34a);"></div>

        <div style="padding:20px;">
            <!-- Avatar + Name -->
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                <?php if (!empty($s['profile_image'])): ?>
                    <img src="<?= base_url('uploads/profiles/' . esc($s['profile_image'])) ?>"
                         style="width:46px;height:46px;border-radius:12px;object-fit:cover;border:2px solid var(--green-border);flex-shrink:0;" alt="">
                <?php else: ?>
                    <div style="width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;font-size:17px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(34,197,94,.25);">
                        <?= strtoupper(substr($s['name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <div style="min-width:0;">
                    <div style="font-size:14px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= esc($s['name']) ?>
                    </div>
                    <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= esc($s['email'] ?? '') ?>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px;">
                <?php if (!empty($s['student_id'])): ?>
                <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:var(--text-2);">
                    <i class="bi bi-person-badge-fill" style="color:var(--green);"></i>
                    ID: <strong><?= esc($s['student_id']) ?></strong>
                </div>
                <?php endif; ?>
                <?php if (!empty($s['course'])): ?>
                <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:var(--text-2);">
                    <i class="bi bi-book-fill" style="color:var(--green);"></i>
                    <span class="badge badge-green" style="font-size:10px;"><?= esc($s['course']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($s['year_level']) || !empty($s['section'])): ?>
                <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:var(--text-2);">
                    <i class="bi bi-collection-fill" style="color:var(--green);"></i>
                    <?= $s['year_level'] ? 'Year ' . esc($s['year_level']) : '' ?>
                    <?= (!empty($s['year_level']) && !empty($s['section'])) ? ' — ' : '' ?>
                    <?= !empty($s['section']) ? esc($s['section']) : '' ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- View Button -->
            <a href="<?= base_url('/students/show/' . $s['id']) ?>" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                <i class="bi bi-eye-fill"></i> View Profile
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php else: ?>
<div class="card">
    <div class="empty-state">
        <i class="bi bi-people"></i>
        <p>No students found in the system.</p>
    </div>
</div>
<?php endif; ?>

<div id="noResults" style="display:none;text-align:center;padding:48px;color:var(--text-3);">
    <i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:12px;color:var(--green-border);"></i>
    <p style="font-size:13px;">No students match your search.</p>
</div>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
function filterCards(q) {
    const cards = document.querySelectorAll('.student-card');
    let visible = 0;
    cards.forEach(card => {
        const match = card.dataset.search.includes(q.toLowerCase());
        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('countBadge').textContent = visible + ' records';
    document.getElementById('noResults').style.display = visible === 0 && q ? '' : 'none';
}
</script>
<?= $this->endSection() ?>
