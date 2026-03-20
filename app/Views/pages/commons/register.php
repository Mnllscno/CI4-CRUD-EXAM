<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account — MNL Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0fdf4;
            -webkit-font-smoothing: antialiased;
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            width: 420px;
            flex-shrink: 0;
            background: linear-gradient(160deg, #16a34a 0%, #15803d 55%, #14532d 100%);
            display: flex;
            flex-direction: column;
            padding: 48px 44px;
            position: relative;
            overflow: hidden;
        }
        .panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                radial-gradient(circle at 15% 85%, rgba(255,255,255,.08) 0%, transparent 50%),
                radial-gradient(circle at 85% 15%, rgba(255,255,255,.05) 0%, transparent 50%);
            pointer-events: none;
        }
        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -80px;
            width: 320px; height: 320px;
            border-radius: 50%;
            border: 50px solid rgba(255,255,255,.04);
            pointer-events: none;
        }

        .left-brand {
            display: flex; align-items: center; gap: 12px;
            position: relative; z-index: 1;
        }
        .left-brand-mark {
            width: 40px; height: 40px;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px; font-weight: 800;
            backdrop-filter: blur(10px);
        }
        .left-brand-name { font-size: 17px; font-weight: 700; color: #fff; }

        .left-content {
            flex: 1; display: flex; flex-direction: column;
            justify-content: center; position: relative; z-index: 1;
        }
        .left-content h2 {
            font-size: 30px; font-weight: 800; color: #fff;
            line-height: 1.25; letter-spacing: -0.5px; margin-bottom: 14px;
        }
        .left-content h2 em { font-style: normal; color: #86efac; }
        .left-content p { font-size: 13px; color: rgba(255,255,255,.7); line-height: 1.7; margin-bottom: 32px; }

        .role-list { display: flex; flex-direction: column; gap: 10px; }
        .role-item {
            display: flex; align-items: center; gap: 12px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 12px; padding: 12px 14px;
            backdrop-filter: blur(10px);
        }
        .role-item-icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            color: #86efac; font-size: 15px; flex-shrink: 0;
        }
        .role-item-name { font-size: 13px; font-weight: 700; color: #fff; }
        .role-item-desc { font-size: 11px; color: rgba(255,255,255,.55); margin-top: 1px; }

        .left-footer {
            position: relative; z-index: 1;
            font-size: 11px; color: rgba(255,255,255,.35);
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            padding: 40px 48px;
            overflow-y: auto;
        }

        .form-wrap { width: 100%; max-width: 400px; }

        .form-eyebrow {
            display: inline-flex; align-items: center; gap: 6px;
            background: #dcfce7; color: #15803d;
            border: 1px solid #bbf7d0;
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; padding: 4px 12px; border-radius: 99px;
            margin-bottom: 16px;
        }
        .form-heading {
            font-size: 24px; font-weight: 800; color: #0f172a;
            letter-spacing: -0.4px; margin-bottom: 6px;
        }
        .form-sub { font-size: 13px; color: #94a3b8; margin-bottom: 28px; }

        /* Role selector */
        .role-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 8px; margin-bottom: 18px;
        }
        .role-card { position: relative; cursor: pointer; }
        .role-card input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .role-label {
            display: flex; align-items: center; gap: 9px;
            padding: 9px 11px;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            cursor: pointer; transition: all .15s; background: #f8fafc;
        }
        .role-label:hover { border-color: #86efac; background: #f0fdf4; }
        .role-card input:checked + .role-label {
            border-color: #22c55e; background: #dcfce7;
            box-shadow: 0 0 0 3px rgba(34,197,94,.12);
        }
        .role-icon {
            width: 30px; height: 30px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
            background: #e2e8f0; color: #64748b; transition: all .15s;
        }
        .role-card input:checked + .role-label .role-icon {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff; box-shadow: 0 2px 8px rgba(34,197,94,.3);
        }
        .role-text-name { font-size: 12px; font-weight: 700; color: #0f172a; }
        .role-text-desc { font-size: 10px; color: #94a3b8; margin-top: 1px; }

        /* Fields */
        .field { margin-bottom: 14px; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px; }
        .field label {
            display: block; font-size: 12px; font-weight: 600;
            color: #334155; margin-bottom: 5px;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 11px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: 13px; pointer-events: none;
        }
        .input-wrap input {
            width: 100%; height: 40px;
            padding: 0 12px 0 34px;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            font-size: 13px; font-family: inherit; color: #0f172a;
            background: #f8fafc; outline: none; transition: all .15s;
        }
        .input-wrap input:focus {
            border-color: #22c55e; background: #fff;
            box-shadow: 0 0 0 3px rgba(34,197,94,.12);
        }
        .input-wrap input::placeholder { color: #cbd5e1; }

        .btn-submit {
            width: 100%; height: 44px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff; border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: all .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 6px;
            box-shadow: 0 4px 14px rgba(34,197,94,.3);
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #16a34a, #15803d);
            box-shadow: 0 6px 20px rgba(34,197,94,.4);
            transform: translateY(-1px);
        }

        .form-footer {
            text-align: center; margin-top: 20px;
            font-size: 13px; color: #94a3b8;
        }
        .form-footer a { color: #16a34a; font-weight: 700; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }

        .alert-box {
            display: flex; align-items: flex-start; gap: 8px;
            padding: 10px 12px; border-radius: 10px;
            font-size: 13px; font-weight: 500; margin-bottom: 16px; border: 1px solid;
        }
        .alert-error   { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }

        @media (max-width: 768px) { .panel-left { display: none; } }
    </style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="panel-left">
    <div class="left-brand">
        <div class="left-brand-mark">MNL</div>
        <span class="left-brand-name">MNL Portal</span>
    </div>

    <div class="left-content">
        <h2>Join the<br><em>MNL community</em><br>today.</h2>
        <p>Create your account and get access to your personalized dashboard based on your role.</p>

        <div class="role-list">
            <div class="role-item">
                <div class="role-item-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div>
                    <div class="role-item-name">Student</div>
                    <div class="role-item-desc">Access your dashboard & profile</div>
                </div>
            </div>
            <div class="role-item">
                <div class="role-item-icon"><i class="bi bi-person-workspace"></i></div>
                <div>
                    <div class="role-item-name">Teacher</div>
                    <div class="role-item-desc">Manage students & records</div>
                </div>
            </div>
            <div class="role-item">
                <div class="role-item-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div>
                    <div class="role-item-name">Coordinator</div>
                    <div class="role-item-desc">Oversee programs & reports</div>
                </div>
            </div>
        </div>
    </div>

    <div class="left-footer">© <?= date('Y') ?> MNL Portal. All rights reserved.</div>
</div>

<!-- RIGHT PANEL -->
<div class="panel-right">
    <div class="form-wrap">
        <div class="form-eyebrow"><i class="bi bi-person-plus-fill"></i> New Account</div>
        <h1 class="form-heading">Create your account</h1>
        <p class="form-sub">Fill in your details to get started.</p>

        <?php if (session()->getFlashdata('notif_error')): ?>
        <div class="alert-box alert-error">
            <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
            <span><?= session()->getFlashdata('notif_error') ?></span>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('register') ?>" method="POST">

            <div class="field">
                <label>Select your role</label>
                <div class="role-grid">
                    <?php
                    $roles = [
                        ['student',     'bi-mortarboard-fill',  'Student',     'Learner'],
                        ['teacher',     'bi-person-workspace',  'Teacher',     'Faculty'],
                        ['coordinator', 'bi-diagram-3-fill',    'Coordinator', 'Program head'],
                        ['admin',       'bi-shield-fill',       'Admin',       'System admin'],
                    ];
                    $selectedRole = old('inputRole', 'student');
                    foreach ($roles as [$val, $icon, $name, $desc]):
                    ?>
                    <label class="role-card">
                        <input type="radio" name="inputRole" value="<?= $val ?>"
                               <?= $selectedRole === $val ? 'checked' : '' ?> required>
                        <div class="role-label">
                            <div class="role-icon"><i class="bi <?= $icon ?>"></i></div>
                            <div>
                                <div class="role-text-name"><?= $name ?></div>
                                <div class="role-text-desc"><?= $desc ?></div>
                            </div>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="field">
                <label>Full name</label>
                <div class="input-wrap">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="inputFullname" placeholder="Juan dela Cruz"
                           value="<?= old('inputFullname') ?>" required autocomplete="name">
                </div>
            </div>

            <div class="field">
                <label>Email address</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="inputEmail" placeholder="you@school.edu"
                           value="<?= old('inputEmail') ?>" required autocomplete="email">
                </div>
            </div>

            <div class="field-row">
                <div class="field" style="margin-bottom:0;">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="inputPassword" placeholder="Min. 6 chars" required>
                    </div>
                </div>
                <div class="field" style="margin-bottom:0;">
                    <label>Confirm</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="inputPassword2" placeholder="Repeat" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-person-check-fill"></i> Create Account
            </button>
        </form>

        <div class="form-footer">
            Already have an account? <a href="<?= base_url('/') ?>">Sign in here</a>
        </div>
    </div>
</div>

</body>
</html>
