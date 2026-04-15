<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — MNL Portal</title>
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
        }

        /* background blobs */
        body::before {
            content: '';
            position: fixed; top: -120px; right: -120px;
            width: 500px; height: 500px; border-radius: 50%;
            background: radial-gradient(circle, rgba(34,197,94,.15), transparent 70%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed; bottom: -100px; left: -100px;
            width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(22,163,74,.12), transparent 70%);
            pointer-events: none;
        }

        .login-wrap {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15,23,42,.12);
            position: relative;
            z-index: 1;
        }

        /* ── LEFT: Branding ── */
        .login-brand {
            width: 380px;
            flex-shrink: 0;
            background: linear-gradient(160deg, #16a34a 0%, #15803d 50%, #14532d 100%);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        .login-brand::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(255,255,255,.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,.06) 0%, transparent 50%);
        }
        .login-brand::after {
            content: '';
            position: absolute;
            bottom: -60px; right: -60px;
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 40px solid rgba(255,255,255,.05);
        }

        .brand-logo {
            display: flex; align-items: center; gap: 12px;
            position: relative; z-index: 1;
        }
        .brand-icon {
            width: 42px; height: 42px;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; font-weight: 800; color: #fff;
            backdrop-filter: blur(10px);
        }
        .brand-name { font-size: 18px; font-weight: 700; color: #fff; }

        .brand-content {
            flex: 1; display: flex; flex-direction: column;
            justify-content: center; position: relative; z-index: 1;
        }
        .brand-content h2 {
            font-size: 28px; font-weight: 800; color: #fff;
            line-height: 1.25; letter-spacing: -0.5px; margin-bottom: 14px;
        }
        .brand-content h2 em { font-style: normal; color: #86efac; }
        .brand-content p { font-size: 13px; color: rgba(255,255,255,.7); line-height: 1.7; }

        .brand-stats {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; margin-top: 32px;
        }
        .brand-stat {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 12px; padding: 14px;
            backdrop-filter: blur(10px);
        }
        .brand-stat-val { font-size: 22px; font-weight: 800; color: #fff; line-height: 1; }
        .brand-stat-lbl { font-size: 11px; color: rgba(255,255,255,.6); margin-top: 4px; font-weight: 500; }

        .brand-footer {
            position: relative; z-index: 1;
            font-size: 11px; color: rgba(255,255,255,.4);
        }

        /* ── RIGHT: Form ── */
        .login-form-side {
            flex: 1; padding: 48px 44px;
            display: flex; flex-direction: column; justify-content: center;
        }

        .form-eyebrow {
            display: inline-flex; align-items: center; gap: 6px;
            background: #dcfce7; color: #15803d;
            border: 1px solid #bbf7d0;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; padding: 4px 12px; border-radius: 99px;
            margin-bottom: 20px;
        }
        .form-heading {
            font-size: 26px; font-weight: 800; color: #0f172a;
            letter-spacing: -0.5px; margin-bottom: 6px;
        }
        .form-sub { font-size: 13px; color: #94a3b8; margin-bottom: 32px; }

        .field { margin-bottom: 16px; }
        .field label {
            display: block; font-size: 12px; font-weight: 600;
            color: #334155; margin-bottom: 6px;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: 14px; pointer-events: none;
        }
        .input-wrap input {
            width: 100%; height: 42px;
            padding: 0 40px 0 38px;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            font-size: 13px; font-family: inherit; color: #0f172a;
            background: #f8fafc; outline: none; transition: all .15s;
        }
        .input-wrap input:focus {
            border-color: #22c55e;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(34,197,94,.12);
        }
        .input-wrap input::placeholder { color: #cbd5e1; }
        .eye-btn {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; color: #94a3b8;
            cursor: pointer; font-size: 14px; padding: 0; line-height: 1;
            transition: color .15s;
        }
        .eye-btn:hover { color: #16a34a; }

        .btn-login {
            width: 100%; height: 44px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff; border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: all .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 8px;
            box-shadow: 0 4px 14px rgba(34,197,94,.3);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #16a34a, #15803d);
            box-shadow: 0 6px 20px rgba(34,197,94,.4);
            transform: translateY(-1px);
        }

        .form-footer {
            text-align: center; margin-top: 24px;
            font-size: 13px; color: #94a3b8;
        }
        .form-footer a { color: #16a34a; font-weight: 600; }
        .form-footer a:hover { text-decoration: underline; }

        .alert-box {
            display: flex; align-items: flex-start; gap: 8px;
            padding: 10px 12px; border-radius: 10px;
            font-size: 13px; font-weight: 500; margin-bottom: 20px; border: 1px solid;
        }
        .alert-error   { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }

        @media (max-width: 700px) { .login-brand { display: none; } }
    </style>
</head>
<body>

<div class="login-wrap">

    <!-- LEFT BRAND -->
    <div class="login-brand">
        <div class="brand-logo">
            <div class="brand-icon">MNL</div>
            <span class="brand-name">MNL Portal</span>
        </div>

        <div class="brand-content">
            <h2>Your school,<br><em>smarter</em> every day.</h2>
            <p>A unified platform for administrators, teachers, coordinators, and students to collaborate and track academic progress.</p>

            <div class="brand-stats">
                <div class="brand-stat">
                    <div class="brand-stat-val">1,248</div>
                    <div class="brand-stat-lbl">Students enrolled</div>
                </div>
                <div class="brand-stat">
                    <div class="brand-stat-val">18</div>
                    <div class="brand-stat-lbl">Active courses</div>
                </div>
                <div class="brand-stat">
                    <div class="brand-stat-val">4</div>
                    <div class="brand-stat-lbl">User roles</div>
                </div>
                <div class="brand-stat">
                    <div class="brand-stat-val">99%</div>
                    <div class="brand-stat-lbl">Uptime</div>
                </div>
            </div>
        </div>

        <div class="brand-footer">© <?= date('Y') ?> MNL Portal. All rights reserved.</div>
    </div>

    <!-- RIGHT FORM -->
    <div class="login-form-side">
        <div class="form-eyebrow"><i class="bi bi-patch-check-fill"></i> Secure Login</div>
        <h1 class="form-heading">Welcome back!</h1>
        <p class="form-sub">Sign in to your MNL Portal account.</p>

        <?php if (session()->getFlashdata('notif_error')): ?>
        <div class="alert-box alert-error">
            <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
            <span><?= session()->getFlashdata('notif_error') ?></span>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('notif_success')): ?>
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
            <span><?= session()->getFlashdata('notif_success') ?></span>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">
            <div class="field">
                <label for="inputEmail">Email address</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" id="inputEmail" name="inputEmail"
                           placeholder="you@school.edu" required autocomplete="email">
                </div>
            </div>
            <div class="field">
                <label for="inputPassword">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" id="inputPassword" name="inputPassword"
                           placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="eye-btn" onclick="togglePwd()">
                        <i class="bi bi-eye" id="eyeIco"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Sign in to Portal
            </button>
        </form>

        <div class="form-footer">
            Don't have an account? <a href="<?= base_url('register') ?>">Register here</a>
        </div>
    </div>

</div>

<script>
function togglePwd() {
    const p = document.getElementById('inputPassword'), i = document.getElementById('eyeIco');
    p.type = p.type === 'password' ? 'text' : 'password';
    i.className = p.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>
