<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$role = session('user')['role'] ?? 'guest';
$dashboardLink = base_url('dashboard');
if ($role === 'student') $dashboardLink = base_url('student/dashboard');
?>

<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;">
    <div style="text-align:center;max-width:480px;width:100%;">

        <!-- Icon -->
        <div style="width:80px;height:80px;background:linear-gradient(135deg,#16a34a,#22c55e);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 24px rgba(34,197,94,.3);position:relative;">
            <div style="position:absolute;inset:-4px;border-radius:24px;border:2px solid rgba(34,197,94,.2);"></div>
            <i class="bi bi-shield-lock-fill" style="font-size:34px;color:#fff;"></i>
        </div>

        <!-- 403 -->
        <div style="font-size:100px;font-weight:800;line-height:1;letter-spacing:-5px;background:linear-gradient(135deg,#16a34a,#22c55e,#86efac);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:8px;">
            403
        </div>

        <!-- Card -->
        <div style="background:#fff;border:1px solid #d1fae5;border-radius:20px;padding:32px 36px;box-shadow:0 8px 32px rgba(15,23,42,.07);margin-top:16px;">

            <div style="font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-0.3px;margin-bottom:10px;">
                Access Forbidden
            </div>

            <div style="display:inline-flex;align-items:center;gap:6px;background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;padding:4px 14px;border-radius:99px;margin-bottom:16px;">
                <i class="bi bi-person-fill" style="font-size:10px;"></i>
                Role: <?= esc(strtoupper($role)) ?>
            </div>

            <p style="font-size:13px;color:#64748b;line-height:1.7;margin-bottom:24px;">
                Your <strong><?= esc($role) ?></strong> account does not have permission to access this page. Please return to your dashboard or contact your administrator.
            </p>

            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <a href="<?= $dashboardLink ?>"
                   style="display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;padding:10px 22px;text-decoration:none;box-shadow:0 4px 14px rgba(34,197,94,.3);transition:all .15s;"
                   onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(34,197,94,.4)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 14px rgba(34,197,94,.3)'">
                    <i class="bi bi-house-fill"></i> Back to Dashboard
                </a>
                <a href="<?= base_url('logout') ?>"
                   style="display:inline-flex;align-items:center;gap:7px;background:#fff;color:#ef4444;border:1.5px solid #fecaca;border-radius:10px;font-size:13px;font-weight:600;padding:10px 22px;text-decoration:none;transition:all .15s;"
                   onmouseover="this.style.background='#fef2f2'"
                   onmouseout="this.style.background='#fff'">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </a>
            </div>

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0;font-size:11px;color:#94a3b8;">
                If you believe this is an error, contact your system administrator.
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
