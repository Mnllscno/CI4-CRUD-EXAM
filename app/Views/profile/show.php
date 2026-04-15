<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$role    = session('user')['role'] ?? 'student';
$initial = strtoupper(substr($user['fullname'] ?? 'U', 0, 1));
?>

<div class="page-head">
    <div>
        <h1>My Profile</h1>
        <p>View and manage your personal information.</p>
    </div>
    <div class="page-head-actions">
        <a href="<?= base_url('profile/edit') ?>" class="btn btn-primary">
            <i class="bi bi-pencil-fill"></i> Edit Profile
        </a>
    </div>
</div>

<div style="display:grid; grid-template-columns: 260px 1fr; gap: 16px; align-items: start;">

    <!-- LEFT: Identity Card -->
    <div style="display:flex; flex-direction:column; gap:16px;">

        <div style="background:#fff; border-radius:16px; overflow:hidden; border:1px solid #d1fae5; box-shadow:0 2px 8px rgba(5,46,22,.06);">
            <div style="height:5px; background:linear-gradient(90deg, #16a34a, #4ade80);"></div>

            <div style="padding:28px 20px 20px; display:flex; flex-direction:column; align-items:center; text-align:center;">
                <?php if (!empty($user['profile_image'])): ?>
                    <img src="<?= base_url('uploads/profiles/' . esc($user['profile_image'])) ?>"
                         alt="Profile"
                         style="width:88px; height:88px; border-radius:50%; object-fit:cover;
                                border:3px solid #16a34a; box-shadow:0 0 0 4px rgba(22,163,74,.15);
                                margin-bottom:16px;">
                <?php else: ?>
                    <div style="width:88px; height:88px; border-radius:50%;
                                background:linear-gradient(135deg,#16a34a,#4ade80);
                                color:#fff; font-size:32px; font-weight:700;
                                display:flex; align-items:center; justify-content:center;
                                border:3px solid rgba(22,163,74,.3);
                                box-shadow:0 0 0 4px rgba(22,163,74,.1);
                                margin-bottom:16px;">
                        <?= $initial ?>
                    </div>
                <?php endif; ?>

                <div style="font-size:16px; font-weight:700; color:#052e16; letter-spacing:-0.2px; margin-bottom:4px;">
                    <?= esc($user['fullname'] ?? 'User') ?>
                </div>
                <div style="font-size:12px; color:#6b7280; margin-bottom:14px;">
                    <?= esc($user['username'] ?? '') ?>
                </div>

                <span style="display:inline-flex; align-items:center; gap:6px;
                             background:#dcfce7; color:#15803d;
                             border:1px solid #bbf7d0;
                             font-size:11px; font-weight:700; text-transform:uppercase;
                             letter-spacing:0.06em; padding:4px 12px; border-radius:99px;">
                    <i class="bi bi-shield-fill" style="font-size:10px;"></i>
                    <?= esc($role) ?>
                </span>
            </div>

            <div style="border-top:1px solid #d1fae5; padding:14px 20px; display:flex; flex-direction:column; gap:10px;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:11px; color:#6b7280; font-weight:500;">Member since</span>
                    <span style="font-size:12px; color:#052e16; font-weight:600;">
                        <?= isset($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : '—' ?>
                    </span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:11px; color:#6b7280; font-weight:500;">Status</span>
                    <span style="font-size:12px; font-weight:700; color:#16a34a; display:flex; align-items:center; gap:5px;">
                        <span style="width:6px; height:6px; border-radius:50%; background:#16a34a;
                                     box-shadow:0 0 6px rgba(22,163,74,.5); display:inline-block;"></span>
                        Active
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick nav -->
        <div style="background:#fff; border-radius:16px; border:1px solid #d1fae5; padding:8px; box-shadow:0 2px 8px rgba(5,46,22,.06);">
            <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.07em;
                        color:#9ca3af; padding:8px 10px 6px;">Navigation</div>
            <a href="<?= base_url('profile') ?>"
               style="display:flex; align-items:center; gap:10px; padding:9px 10px; border-radius:8px;
                      background:#dcfce7; color:#15803d; font-size:13px; font-weight:600; margin-bottom:2px;">
                <i class="bi bi-person-fill" style="font-size:14px;"></i> Profile
            </a>
            <a href="<?= base_url('profile/edit') ?>"
               style="display:flex; align-items:center; gap:10px; padding:9px 10px; border-radius:8px;
                      color:#6b7280; font-size:13px; font-weight:500; transition:all .15s;"
               onmouseover="this.style.background='#f0fdf4';this.style.color='#052e16'"
               onmouseout="this.style.background='transparent';this.style.color='#6b7280'">
                <i class="bi bi-gear-fill" style="font-size:14px;"></i> Edit Settings
            </a>
            <a href="<?= base_url('logout') ?>"
               style="display:flex; align-items:center; gap:10px; padding:9px 10px; border-radius:8px;
                      color:#e11d48; font-size:13px; font-weight:500; transition:all .15s;"
               onmouseover="this.style.background='#fff1f2'"
               onmouseout="this.style.background='transparent'">
                <i class="bi bi-box-arrow-right" style="font-size:14px;"></i> Sign Out
            </a>
        </div>

    </div>

    <!-- RIGHT: Detail Panels -->
    <div style="display:flex; flex-direction:column; gap:16px;">

        <!-- Academic Info -->
        <div style="background:#fff; border-radius:16px; border:1px solid #d1fae5; overflow:hidden; box-shadow:0 2px 8px rgba(5,46,22,.06);">
            <div style="padding:14px 20px; border-bottom:1px solid #d1fae5; display:flex; align-items:center; gap:10px;">
                <div style="width:30px; height:30px; border-radius:8px;
                             background:#dcfce7; color:#16a34a;
                             display:flex; align-items:center; justify-content:center; font-size:14px;">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <span style="font-size:13px; font-weight:700; color:#052e16;">Academic Information</span>
            </div>

            <div style="padding:4px 0;">
                <?php foreach ([
                    ['bi-person-badge-fill', 'Student ID',  $user['student_id'] ?? null],
                    ['bi-book-fill',          'Course',      $user['course']     ?? null],
                    ['bi-calendar3',          'Year Level',  $user['year_level'] ?? null],
                    ['bi-collection-fill',    'Section',     $user['section']    ?? null],
                ] as [$icon, $label, $value]): ?>
                <div style="display:flex; align-items:center; padding:12px 20px; border-bottom:1px solid #f0fdf4;">
                    <div style="display:flex; align-items:center; gap:8px; width:180px; flex-shrink:0;">
                        <i class="bi <?= $icon ?>" style="font-size:13px; color:#16a34a;"></i>
                        <span style="font-size:12px; font-weight:600; color:#6b7280;
                                     text-transform:uppercase; letter-spacing:0.04em;"><?= $label ?></span>
                    </div>
                    <?php if ($value): ?>
                        <span style="font-size:13px; font-weight:600; color:#052e16;"><?= esc($value) ?></span>
                    <?php else: ?>
                        <span style="font-size:12px; color:#d1d5db; font-style:italic;">Not set</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Contact Info -->
        <div style="background:#fff; border-radius:16px; border:1px solid #d1fae5; overflow:hidden; box-shadow:0 2px 8px rgba(5,46,22,.06);">
            <div style="padding:14px 20px; border-bottom:1px solid #d1fae5; display:flex; align-items:center; gap:10px;">
                <div style="width:30px; height:30px; border-radius:8px;
                             background:#dcfce7; color:#16a34a;
                             display:flex; align-items:center; justify-content:center; font-size:14px;">
                    <i class="bi bi-person-lines-fill"></i>
                </div>
                <span style="font-size:13px; font-weight:700; color:#052e16;">Contact Details</span>
            </div>

            <div style="padding:4px 0;">
                <?php foreach ([
                    ['bi-envelope-fill',  'Email',   $user['username'] ?? $user['email'] ?? null],
                    ['bi-telephone-fill', 'Phone',   $user['phone']    ?? null],
                    ['bi-geo-alt-fill',   'Address', $user['address']  ?? null],
                ] as [$icon, $label, $value]): ?>
                <div style="display:flex; align-items:flex-start; padding:12px 20px; border-bottom:1px solid #f0fdf4;">
                    <div style="display:flex; align-items:center; gap:8px; width:180px; flex-shrink:0; padding-top:1px;">
                        <i class="bi <?= $icon ?>" style="font-size:13px; color:#16a34a;"></i>
                        <span style="font-size:12px; font-weight:600; color:#6b7280;
                                     text-transform:uppercase; letter-spacing:0.04em;"><?= $label ?></span>
                    </div>
                    <?php if ($value): ?>
                        <span style="font-size:13px; font-weight:600; color:#052e16; line-height:1.5;">
                            <?= nl2br(esc($value)) ?>
                        </span>
                    <?php else: ?>
                        <span style="font-size:12px; color:#d1d5db; font-style:italic;">Not set</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
