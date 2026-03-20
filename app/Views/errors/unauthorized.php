<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Access Denied | MNL Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Background blobs */
        body::before {
            content: '';
            position: fixed; top: -120px; right: -120px;
            width: 500px; height: 500px; border-radius: 50%;
            background: radial-gradient(circle, rgba(34,197,94,.12), transparent 70%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed; bottom: -100px; left: -100px;
            width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(22,163,74,.08), transparent 70%);
            pointer-events: none;
        }

        .error-wrap {
            width: 100%;
            max-width: 520px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        /* Big 403 number */
        .error-number {
            font-size: 120px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -6px;
            background: linear-gradient(135deg, #16a34a, #22c55e, #86efac);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            position: relative;
        }

        /* Shield icon */
        .error-icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 24px rgba(34,197,94,.3);
            position: relative;
        }
        .error-icon::before {
            content: '';
            position: absolute; inset: -4px;
            border-radius: 24px;
            border: 2px solid rgba(34,197,94,.2);
        }
        .error-icon i { font-size: 36px; color: #fff; }

        .error-card {
            background: #fff;
            border: 1px solid #d1fae5;
            border-radius: 24px;
            padding: 40px 44px;
            box-shadow: 0 8px 40px rgba(15,23,42,.08);
            margin-top: 24px;
        }

        .error-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            margin-bottom: 10px;
        }

        .error-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .role-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #dcfce7; color: #15803d;
            border: 1px solid #bbf7d0;
            font-size: 12px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.06em;
            padding: 4px 14px; border-radius: 99px;
            margin-bottom: 24px;
        }

        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff; border: none; border-radius: 12px;
            font-size: 14px; font-weight: 700; font-family: inherit;
            padding: 12px 28px; cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(34,197,94,.3);
            transition: all .15s;
        }
        .btn-back:hover {
            background: linear-gradient(135deg, #16a34a, #15803d);
            box-shadow: 0 6px 20px rgba(34,197,94,.4);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-home {
            display: inline-flex; align-items: center; gap: 8px;
            background: transparent; color: #16a34a;
            border: 1.5px solid #bbf7d0; border-radius: 12px;
            font-size: 14px; font-weight: 600; font-family: inherit;
            padding: 12px 28px; cursor: pointer;
            text-decoration: none; margin-left: 10px;
            transition: all .15s;
        }
        .btn-home:hover {
            background: #f0fdf4;
            border-color: #22c55e;
            color: #15803d;
        }

        .mnl-brand {
            display: flex; align-items: center; gap: 10px;
            justify-content: center; margin-bottom: 32px;
        }
        .mnl-mark {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 12px; font-weight: 800;
            box-shadow: 0 4px 10px rgba(34,197,94,.3);
        }
        .mnl-name { font-size: 15px; font-weight: 700; color: #0f172a; }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 24px 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e2e8f0;
        }
        .divider span { font-size: 11px; color: #94a3b8; font-weight: 600; }
    </style>
</head>
<body>

<div class="error-wrap">

    <!-- Brand -->
    <div class="mnl-brand">
        <div class="mnl-mark">MNL</div>
        <span class="mnl-name">MNL Portal</span>
    </div>

    <!-- Icon -->
    <div class="error-icon">
        <i class="bi bi-shield-lock-fill"></i>
    </div>

    <!-- Big number -->
    <div class="error-number">403</div>

    <!-- Card -->
    <div class="error-card">
        <div class="error-title">Access Denied</div>

        <?php
        $role = session('user')['role'] ?? null;
        $dashboardLink = base_url('login');
        if ($role) {
            if ($role === 'student') $dashboardLink = base_url('student/dashboard');
            else $dashboardLink = base_url('dashboard');
        }
        ?>

        <?php if ($role): ?>
        <div class="role-badge">
            <i class="bi bi-person-fill" style="font-size:10px;"></i>
            Logged in as: <?= esc(strtoupper($role)) ?>
        </div>
        <?php endif; ?>

        <p class="error-desc">
            You don't have permission to access this page.
            <?php if ($role): ?>
                Your <strong><?= esc($role) ?></strong> account is not authorized to view this section of MNL Portal.
            <?php else: ?>
                Please sign in with an authorized account to continue.
            <?php endif; ?>
        </p>

        <div>
            <a href="<?= $dashboardLink ?>" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                <?= $role ? 'Back to Dashboard' : 'Go to Login' ?>
            </a>
            <a href="<?= base_url('logout') ?>" class="btn-home">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </a>
        </div>

        <div class="divider"><span>Need help?</span></div>

        <p style="font-size:12px;color:#94a3b8;">
            Contact your system administrator if you believe this is a mistake.
        </p>
    </div>

</div>

</body>
</html>
