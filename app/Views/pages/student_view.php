<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Page Head -->
<div class="page-head">
    <div>
        <h1>Students</h1>
        <p><?= count($students ?? []) ?> enrolled students in the directory.</p>
    </div>
    <div class="page-head-actions">
        <div class="search-bar" style="min-width:220px;">
            <i class="bi bi-search" style="font-size:12px;flex-shrink:0;"></i>
            <input type="text" id="cardSearch" placeholder="Search students..." oninput="filterCards(this.value)">
        </div>
        <button class="btn btn-primary" onclick="toggleForm()">
            <i class="bi bi-plus-lg"></i> Add Student
        </button>
    </div>
</div>

<!-- Add / Edit Form -->
<div class="card mb-20" id="studentForm" style="<?= isset($student) ? '' : 'display:none;' ?>;border-top:3px solid var(--green);">
    <div class="card-header">
        <span class="card-title">
            <i class="bi bi-person-plus"></i>
            <?= isset($student) ? 'Edit Student' : 'Add New Student' ?>
        </span>
        <button class="btn btn-ghost btn-sm" onclick="toggleForm()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="card-body">
        <form action="<?= isset($student) ? '/student/update/'.$student['id'] : '/student/store' ?>" method="post">
            <?= csrf_field() ?>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:flex-end;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-input" placeholder="Juan dela Cruz"
                           value="<?= isset($student) ? esc($student['name']) : '' ?>" required>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input" placeholder="student@school.edu"
                           value="<?= isset($student) ? esc($student['email']) : '' ?>" required>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-input" placeholder="e.g. BSIT"
                           value="<?= isset($student) ? esc($student['course']) : '' ?>" required>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> <?= isset($student) ? 'Update' : 'Save' ?>
                    </button>
                    <?php if (isset($student)): ?>
                    <a href="/students" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stats Row -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px;">
    <?php foreach ([
        ['bi-people-fill',      'Total Students', count($students ?? []), 'green'],
        ['bi-book-fill',        'Courses',        count(array_unique(array_column($students ?? [], 'course'))), 'green'],
        ['bi-calendar-check',   'This Month',     count(array_filter($students ?? [], fn($s) => isset($s['created_at']) && date('Y-m', strtotime($s['created_at'])) === date('Y-m'))), 'green'],
    ] as [$icon, $label, $count, $color]): ?>
    <div style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-xs);">
        <div style="width:44px;height:44px;border-radius:12px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi <?= $icon ?>" style="font-size:18px;color:var(--green-dark);"></i>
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
    <?php foreach ($students as $i => $s): ?>
    <div class="student-card" data-name="<?= strtolower(esc($s['name'])) ?>" data-email="<?= strtolower(esc($s['email'])) ?>" data-course="<?= strtolower(esc($s['course'])) ?>"
         style="background:#fff;border:1px solid var(--border);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);transition:all .2s;"
         onmouseover="this.style.boxShadow='0 8px 24px rgba(34,197,94,.12)';this.style.borderColor='var(--green-border)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-xs)';this.style.borderColor='var(--border)';this.style.transform='translateY(0)'">

        <!-- Card top accent -->
        <div style="height:3px;background:linear-gradient(90deg,#22c55e,#16a34a);"></div>

        <div style="padding:20px;">
            <!-- Avatar + Name -->
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;font-size:16px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(34,197,94,.25);">
                    <?= strtoupper(substr($s['name'], 0, 1)) ?>
                </div>
                <div style="min-width:0;">
                    <div style="font-size:14px;font-weight:700;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= esc($s['name']) ?>
                    </div>
                    <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= esc($s['email']) ?>
                    </div>
                </div>
            </div>

            <!-- Course badge + enrolled -->
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <span class="badge badge-green"><i class="bi bi-book"></i> <?= esc($s['course']) ?></span>
                <span style="font-size:11px;color:var(--text-3);">
                    <?= isset($s['created_at']) ? date('M Y', strtotime($s['created_at'])) : '—' ?>
                </span>
            </div>

            <!-- Actions -->
            <div style="display:flex;gap:6px;">
                <a href="/student/show/<?= $s['id'] ?>" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">
                    <i class="bi bi-eye"></i> View
                </a>
                <a href="/student/edit/<?= $s['id'] ?>" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="/student/delete/<?= $s['id'] ?>" method="post"
                      onsubmit="return confirm('Delete <?= esc($s['name']) ?>?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php else: ?>
<div class="card">
    <div class="empty-state">
        <i class="bi bi-people" style="color:var(--green-border);"></i>
        <p>No students found. Add your first student above.</p>
    </div>
</div>
<?php endif; ?>

<!-- No results message -->
<div id="noResults" style="display:none;text-align:center;padding:48px;color:var(--text-3);">
    <i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:12px;color:var(--green-border);"></i>
    <p style="font-size:13px;">No students match your search.</p>
</div>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
function toggleForm() {
    const f = document.getElementById('studentForm');
    f.style.display = f.style.display === 'none' ? '' : 'none';
}
function filterCards(q) {
    const cards = document.querySelectorAll('.student-card');
    let visible = 0;
    cards.forEach(card => {
        const match = (card.dataset.name + card.dataset.email + card.dataset.course).includes(q.toLowerCase());
        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('noResults').style.display = visible === 0 && q ? '' : 'none';
}
</script>
<?= $this->endSection() ?>
