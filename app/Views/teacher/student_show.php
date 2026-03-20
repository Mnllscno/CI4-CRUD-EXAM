<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Back nav -->
<div style="margin-bottom:16px;">
    <a href="<?= base_url('/students') ?>" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--text-3);transition:color .15s;"
       onmouseover="this.style.color='var(--green-dark)'"
       onmouseout="this.style.color='var(--text-3)'">
        <i class="bi bi-arrow-left"></i> Back to Students
    </a>
</div>

<!-- Full-width Header -->
<div style="background:linear-gradient(135deg,#14532d,#16a34a);border-radius:20px;padding:32px 36px;margin-bottom:20px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-50px;right:-50px;width:240px;height:240px;border-radius:50%;border:45px solid rgba(255,255,255,.05);pointer-events:none;"></div>

    <div style="display:flex;align-items:center;gap:24px;position:relative;z-index:1;">
        <?php if (!empty($student['profile_image'])): ?>
            <img src="<?= base_url('uploads/profiles/' . esc($student['profile_image'])) ?>"
                 style="width:88px;height:88px;border-radius:20px;object-fit:cover;border:3px solid rgba(255,255,255,.3);box-shadow:0 8px 24px rgba(0,0,0,.2);flex-shrink:0;" alt="">
        <?php else: ?>
            <div style="width:88px;height:88px;border-radius:20px;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.25);color:#fff;font-size:30px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;backdrop-filter:blur(10px);">
                <?= strtoupper(substr($student['name'] ?? 'S', 0, 1)) ?>
            </div>
        <?php endif; ?>

        <div style="flex:1;">
            <div style="font-size:24px;font-weight:800;color:#fff;letter-spacing:-0.4px;margin-bottom:6px;">
                <?= esc($student['name']) ?>
            </div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:12px;">
                <?= esc($student['email']) ?>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <?php if (!empty($student['course'])): ?>
                <span style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:11px;font-weight:700;padding:4px 12px;border-radius:99px;">
                    <i class="bi bi-book"></i> <?= esc($student['course']) ?>
                </span>
                <?php endif; ?>
                <?php if (!empty($student['student_id'])): ?>
                <span style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:11px;font-weight:700;padding:4px 12px;border-radius:99px;">
                    <i class="bi bi-hash"></i> <?= esc($student['student_id']) ?>
                </span>
                <?php endif; ?>
                <span style="background:rgba(34,197,94,.25);border:1px solid rgba(34,197,94,.4);color:#86efac;font-size:11px;font-weight:700;padding:4px 12px;border-radius:99px;">
                    <i class="bi bi-circle-fill" style="font-size:7px;"></i> Active Student
                </span>
            </div>
        </div>

        <span style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:12px;font-weight:700;padding:8px 16px;border-radius:10px;">
            <i class="bi bi-mortarboard-fill"></i> <?= esc($student['role_label'] ?? 'Student') ?>
        </span>
    </div>
</div>

<!-- Detail Grid -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

    <!-- Academic Info -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-mortarboard-fill"></i> Academic Information</span>
        </div>
        <div style="padding:0;">
            <?php foreach ([
                ['bi-person-badge-fill', 'Student ID',  $student['student_id'] ?? null],
                ['bi-book-fill',          'Course',      $student['course']     ?? null],
                ['bi-layers-fill',        'Year Level',  $student['year_level'] ? 'Year ' . $student['year_level'] : null],
                ['bi-collection-fill',    'Section',     $student['section']    ?? null],
            ] as [$icon, $label, $value]): ?>
            <div style="display:flex;align-items:center;padding:13px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:8px;width:160px;flex-shrink:0;">
                    <div style="width:26px;height:26px;border-radius:6px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                        <i class="bi <?= $icon ?>" style="font-size:11px;color:var(--green-dark);"></i>
                    </div>
                    <span style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.04em;"><?= $label ?></span>
                </div>
                <?php if ($value): ?>
                    <span style="font-size:13px;font-weight:600;color:var(--text-1);"><?= esc($value) ?></span>
                <?php else: ?>
                    <span style="font-size:12px;color:var(--text-3);font-style:italic;">Not set</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-person-lines-fill"></i> Contact Details</span>
        </div>
        <div style="padding:0;">
            <?php foreach ([
                ['bi-person-fill',    'Full Name', $student['name']],
                ['bi-envelope-fill',  'Email',     $student['email']],
                ['bi-telephone-fill', 'Phone',     $student['phone']    ?? null],
                ['bi-geo-alt-fill',   'Address',   $student['address']  ?? null],
            ] as [$icon, $label, $value]): ?>
            <div style="display:flex;align-items:flex-start;padding:13px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:8px;width:160px;flex-shrink:0;padding-top:1px;">
                    <div style="width:26px;height:26px;border-radius:6px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                        <i class="bi <?= $icon ?>" style="font-size:11px;color:var(--green-dark);"></i>
                    </div>
                    <span style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.04em;"><?= $label ?></span>
                </div>
                <?php if ($value): ?>
                    <span style="font-size:13px;font-weight:600;color:var(--text-1);line-height:1.5;"><?= esc($value) ?></span>
                <?php else: ?>
                    <span style="font-size:12px;color:var(--text-3);font-style:italic;">Not set</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Enrollment Info -->
    <div class="card" style="grid-column:1/-1;padding:20px;">
        <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;border-radius:10px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-calendar-plus-fill" style="color:var(--green-dark);font-size:14px;"></i>
                </div>
                <div>
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Enrolled</div>
                    <div style="font-size:13px;font-weight:700;color:var(--text-1);">
                        <?= isset($student['created_at']) ? date('F d, Y', strtotime($student['created_at'])) : 'N/A' ?>
                    </div>
                </div>
            </div>
            <div style="width:1px;height:36px;background:var(--border);"></div>
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;border-radius:10px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-patch-check-fill" style="color:var(--green-dark);font-size:14px;"></i>
                </div>
                <div>
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);">Status</div>
                    <div style="display:inline-flex;align-items:center;gap:6px;background:var(--green-light);border:1px solid var(--green-border);padding:3px 10px;border-radius:99px;margin-top:2px;">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--green);display:inline-block;"></span>
                        <span style="font-size:11px;font-weight:700;color:var(--green-dark);">Active & Enrolled</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
