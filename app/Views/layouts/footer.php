<footer style="padding:12px 24px; border-top:1px solid var(--border); background:var(--white);
               font-size:12px; color:var(--text-3); display:flex; align-items:center; justify-content:space-between; flex-shrink:0;">
    <span>
        &copy; <?= date('Y') ?>
        <a href="<?= base_url() ?>" style="color:var(--green-dark);font-weight:700;">MNL Portal</a>.
        All rights reserved.
    </span>
    <div style="display:flex;align-items:center;gap:8px;">
        <span style="width:6px;height:6px;border-radius:50%;background:var(--green);display:inline-block;box-shadow:0 0 6px rgba(34,197,94,.5);"></span>
        <span style="font-size:11px;font-weight:600;color:var(--green-dark);"><?= ucfirst(ENVIRONMENT) ?></span>
    </div>
</footer>
