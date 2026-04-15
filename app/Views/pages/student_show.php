<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Back nav -->
<div style="margin-bottom:16px;">
    <a href="/students" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--text-3);transition:color .15s;"
       onmouseover="this.style.color='var(--green-dark)'"
       onmouseout="this.style.color='var(--text-3)'">
        <i class="bi bi-arrow-left"></i> Back to Students
    </a>
</div>

<!-- Full-width Header Card -->
<div style="background:linear-gradient(135deg,#14532d,#16a34a);border-radius:20px;padding:32px 36px;margin-bottom:20px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-50px;right:-50px;width:240px;height:240px;border-radius:50%;border:45px solid rgba(255,255,255,.05);pointer-events:none;"></div>

    <div style="display:flex;align-items:center;gap:24px;position:relative;z-index:1;">
        <!-- Avatar -->
        <div style="width:80px;height:80px;border-radius:20px;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.25);color:#fff;font-size:30px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;backdrop-filter:blur(10px);">
            <?= strtoupper(substr($student['name'] ?? 'S', 0, 1)) ?>
        </div>

        <!-- Info -->
        <div style="flex:1;">
            <div style="font-size:22px;font-weight:800;color:#fff;letter-spacing:-0.4px;margin-bottom:6px;">
                <?= esc($student['name']) ?>
            </div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:12px;">
                <?= esc($student['email']) ?>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <span style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:11px;font-weight:700;padding:4px 12px;border-radius:99px;">
                    <i class="bi bi-book"></i> <?= esc($student['course']) ?>
                </span>
                <span style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:11px;font-weight:700;padding:4px 12px;border-radius:99px;">
                    <i class="bi bi-hash"></i> ID <?= $student['id'] ?>
                </span>
                <span style="background:rgba(34,197,94,.25);border:1px solid rgba(34,197,94,.4);color:#86efac;font-size:11px;font-weight:700;padding:4px 12px;border-radius:99px;">
                    <i class="bi bi-circle-fill" style="font-size:7px;"></i> Active
                </span>
            </div>
        </div>

        <!-- Action buttons -->
        <div style="display:flex;gap:8px;flex-shrink:0;">
            <a href="/student/edit/<?= $student['id'] ?>"
               style="display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.25);color:#fff;font-size:12px;font-weight:600;padding:9px 16px;border-radius:10px;transition:all .15s;"
               onmouseover="this.style.background='rgba(255,255,255,.25)'"
               onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <i class="bi bi-pencil-fill"></i> Edit
            </a>
            <form action="/student/delete/<?= $student['id'] ?>" method="post"
                  onsubmit="return confirm('Permanently delete this student?')">
                <?= csrf_field() ?>
                <button type="submit"
                        style="display:flex;align-items:center;gap:6px;background:rgba(239,68,68,.2);border:1.5px solid rgba(239,68,68,.35);color:#fca5a5;font-size:12px;font-weight:600;padding:9px 16px;border-radius:10px;cursor:pointer;transition:all .15s;font-family:inherit;"
                        onmouseover="this.style.background='rgba(239,68,68,.35)'"
                        onmouseout="this.style.background='rgba(239,68,68,.2)'">
                    <i class="bi bi-trash-fill"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Two-column detail grid -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

    <!-- Student Information -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-person-vcard-fill"></i> Student Information</span>
        </div>
        <div style="padding:0;">
            <?php foreach ([
                ['bi-hash',          'Record ID',  '#' . $student['id']],
                ['bi-person-fill',   'Full Name',  $student['name']],
                ['bi-envelope-fill', 'Email',      $student['email']],
                ['bi-book-fill',     'Course',     $student['course']],
            ] as [$icon, $label, $value]): ?>
            <div style="display:flex;align-items:center;padding:13px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:8px;width:160px;flex-shrink:0;">
                    <div style="width:26px;height:26px;border-radius:6px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                        <i class="bi <?= $icon ?>" style="font-size:11px;color:var(--green-dark);"></i>
                    </div>
                    <span style="font-size:11px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.04em;"><?= $label ?></span>
                </div>
                <span style="font-size:13px;font-weight:600;color:var(--text-1);"><?= esc($value) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Enrollment Timeline -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-calendar3"></i> Enrollment Timeline</span>
        </div>
        <div style="padding:20px;display:flex;flex-direction:column;gap:16px;">

            <!-- Enrolled -->
            <div style="display:flex;gap:14px;align-items:flex-start;">
                <div style="width:36px;height:36px;border-radius:10px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-calendar-plus-fill" style="color:var(--green-dark);font-size:14px;"></i>
                </div>
                <div>
                    <div style="font-size:12px;font-weight:700;color:var(--text-1);">Date Enrolled</div>
                    <div style="font-size:13px;color:var(--text-2);margin-top:2px;">
                        <?= isset($student['created_at']) ? date('F d, Y', strtotime($student['created_at'])) : 'N/A' ?>
                    </div>
                </div>
            </div>

            <div style="width:2px;height:20px;background:var(--border);margin-left:17px;"></div>

            <!-- Last Updated -->
            <div style="display:flex;gap:14px;align-items:flex-start;">
                <div style="width:36px;height:36px;border-radius:10px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-calendar-check-fill" style="color:var(--green-dark);font-size:14px;"></i>
                </div>
                <div>
                    <div style="font-size:12px;font-weight:700;color:var(--text-1);">Last Updated</div>
                    <div style="font-size:13px;color:var(--text-2);margin-top:2px;">
                        <?= isset($student['updated_at']) ? date('F d, Y', strtotime($student['updated_at'])) : 'N/A' ?>
                    </div>
                </div>
            </div>

            <div style="width:2px;height:20px;background:var(--border);margin-left:17px;"></div>

            <!-- Status -->
            <div style="display:flex;gap:14px;align-items:flex-start;">
                <div style="width:36px;height:36px;border-radius:10px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-patch-check-fill" style="color:var(--green-dark);font-size:14px;"></i>
                </div>
                <div>
                    <div style="font-size:12px;font-weight:700;color:var(--text-1);">Status</div>
                    <div style="display:inline-flex;align-items:center;gap:6px;margin-top:4px;background:var(--green-light);border:1px solid var(--green-border);padding:3px 10px;border-radius:99px;">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--green);display:inline-block;"></span>
                        <span style="font-size:11px;font-weight:700;color:var(--green-dark);">Active & Enrolled</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
