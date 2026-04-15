<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$profileImg = $user['profile_image'] ?? null;
$initials   = strtoupper(substr($user['fullname'] ?? 'S', 0, 2));
$hour       = (int) date('H');
$greeting   = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
?>

<!-- Full-width Profile Banner -->
<div style="background:linear-gradient(135deg,#14532d 0%,#15803d 50%,#22c55e 100%);border-radius:20px;padding:0;margin-bottom:24px;overflow:hidden;position:relative;">

    <!-- decorative circles -->
    <div style="position:absolute;top:-60px;right:-60px;width:280px;height:280px;border-radius:50%;border:50px solid rgba(255,255,255,.05);pointer-events:none;"></div>
    <div style="position:absolute;bottom:-40px;left:200px;width:180px;height:180px;border-radius:50%;border:35px solid rgba(255,255,255,.04);pointer-events:none;"></div>

    <!-- Top section: avatar + name -->
    <div style="padding:32px 36px 24px;display:flex;align-items:center;gap:24px;position:relative;z-index:1;">
        <?php if ($profileImg): ?>
            <img src="<?= base_url('uploads/profiles/' . $profileImg) ?>"
                 style="width:88px;height:88px;border-radius:20px;object-fit:cover;border:3px solid rgba(255,255,255,.3);box-shadow:0 8px 24px rgba(0,0,0,.2);flex-shrink:0;"
                 alt="Profile">
        <?php else: ?>
            <div style="width:88px;height:88px;border-radius:20px;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.25);color:#fff;font-size:28px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;backdrop-filter:blur(10px);">
                <?= $initials ?>
            </div>
        <?php endif; ?>

        <div style="flex:1;">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.6);margin-bottom:6px;">
                <?= $greeting ?>
            </div>
            <div style="font-size:26px;font-weight:800;color:#fff;letter-spacing:-0.5px;margin-bottom:6px;">
                <?= esc($user['fullname'] ?? 'Student') ?>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <span style="font-size:12px;color:rgba(255,255,255,.7);"><?= esc($user['username'] ?? '') ?></span>
                <?php if (!empty($user['student_id'])): ?>
                <span style="width:4px;height:4px;border-radius:50%;background:rgba(255,255,255,.4);display:inline-block;"></span>
                <span style="font-size:12px;color:#86efac;font-weight:600;">ID: <?= esc($user['student_id']) ?></span>
                <?php endif; ?>
                <span style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;padding:3px 10px;border-radius:99px;">
                    <i class="bi bi-mortarboard-fill" style="font-size:9px;"></i> Student
                </span>
            </div>
        </div>

        <a href="<?= base_url('profile/edit') ?>"
           style="display:flex;align-items:center;gap:7px;background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.25);color:#fff;font-size:13px;font-weight:600;padding:10px 20px;border-radius:10px;transition:all .15s;flex-shrink:0;backdrop-filter:blur(10px);"
           onmouseover="this.style.background='rgba(255,255,255,.25)'"
           onmouseout="this.style.background='rgba(255,255,255,.15)'">
            <i class="bi bi-pencil-fill"></i> Edit Profile
        </a>
    </div>

    <!-- Bottom strip: quick stats -->
    <div style="background:rgba(0,0,0,.15);padding:16px 36px;display:flex;gap:32px;border-top:1px solid rgba(255,255,255,.1);">
        <?php foreach ([
            ['Course',     $user['course']     ?? '—'],
            ['Year Level', $user['year_level'] ?? '—'],
            ['Section',    $user['section']    ?? '—'],
        ] as [$lbl, $val]): ?>
        <div>
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(255,255,255,.5);margin-bottom:3px;"><?= $lbl ?></div>
            <div style="font-size:15px;font-weight:700;color:#fff;"><?= esc($val) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Two-column grid -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

    <!-- Academic Info -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-mortarboard-fill"></i> Academic Details</span>
        </div>
        <div style="padding:0;">
            <?php foreach ([
                ['bi-person-badge-fill', 'Student ID',  $user['student_id'] ?? '—'],
                ['bi-book-fill',          'Course',      $user['course']     ?? '—'],
                ['bi-calendar3',          'Year Level',  $user['year_level'] ?? '—'],
                ['bi-collection-fill',    'Section',     $user['section']    ?? '—'],
            ] as [$icon, $label, $value]): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:13px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:28px;height:28px;border-radius:7px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                        <i class="bi <?= $icon ?>" style="font-size:12px;color:var(--green-dark);"></i>
                    </div>
                    <span style="font-size:12px;font-weight:600;color:var(--text-2);"><?= $label ?></span>
                </div>
                <span style="font-size:13px;font-weight:700;color:var(--text-1);"><?= esc($value) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-person-lines-fill"></i> Contact Details</span>
            <a href="<?= base_url('profile/edit') ?>" class="btn btn-secondary btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
        <div style="padding:0;">
            <?php foreach ([
                ['bi-envelope-fill',  'Email',   $user['username'] ?? '—'],
                ['bi-telephone-fill', 'Phone',   $user['phone']    ?? '—'],
                ['bi-geo-alt-fill',   'Address', $user['address']  ?? '—'],
            ] as [$icon, $label, $value]): ?>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;padding:13px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                    <div style="width:28px;height:28px;border-radius:7px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                        <i class="bi <?= $icon ?>" style="font-size:12px;color:var(--green-dark);"></i>
                    </div>
                    <span style="font-size:12px;font-weight:600;color:var(--text-2);"><?= $label ?></span>
                </div>
                <span style="font-size:13px;font-weight:600;color:var(--text-1);text-align:right;max-width:200px;"><?= esc($value) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Account Status -->
    <div class="card" style="padding:20px;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
            <div style="width:40px;height:40px;border-radius:10px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-shield-check-fill" style="color:var(--green-dark);font-size:18px;"></i>
            </div>
            <div>
                <div style="font-size:13px;font-weight:700;color:var(--text-1);">Account Status</div>
                <div style="font-size:11px;color:var(--text-3);">Your current portal access</div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--green-light);border:1px solid var(--green-border);border-radius:10px;">
            <span style="width:8px;height:8px;border-radius:50%;background:var(--green);box-shadow:0 0 6px rgba(34,197,94,.5);display:inline-block;flex-shrink:0;"></span>
            <span style="font-size:12px;font-weight:700;color:var(--green-dark);">Active — Full Access</span>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card" style="padding:20px;">
        <div style="font-size:13px;font-weight:700;color:var(--text-1);margin-bottom:14px;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-lightning-fill" style="color:var(--green);"></i> Quick Actions
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            <a href="<?= base_url('profile/edit') ?>" class="btn btn-primary btn-sm" style="justify-content:flex-start;">
                <i class="bi bi-pencil-fill"></i> Edit My Profile
            </a>
            <a href="<?= base_url('profile') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
                <i class="bi bi-person-fill"></i> View Full Profile
            </a>
            <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm" style="justify-content:flex-start;">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </a>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
