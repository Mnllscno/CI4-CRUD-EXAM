<?= $this->extend('layouts/main'); ?>
<?= $this->section('content'); ?>

<!-- Page Head -->
<div class="page-head">
    <div>
        <h1>User Management</h1>
        <p>Manage all portal users and their assigned roles.</p>
    </div>
    <div class="page-head-actions">
        <button class="btn btn-primary btnAdd" data-bs-toggle="modal" data-bs-target="#formUserModal">
            <i class="bi bi-person-plus-fill"></i> New User
        </button>
    </div>
</div>

<!-- Stats Row -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;">
    <?php
    $roleCounts = [];
    foreach ($Users as $u) {
        $r = $u['role_name'] ?? 'Unknown';
        $roleCounts[$r] = ($roleCounts[$r] ?? 0) + 1;
    }
    $stats = [
        ['bi-people-fill',      'Total Users',   count($Users),                    '#22c55e'],
        ['bi-shield-fill',      'Admins',        $roleCounts['Administrator'] ?? $roleCounts['admin'] ?? 0, '#0ea5e9'],
        ['bi-person-workspace', 'Teachers',      $roleCounts['Teacher'] ?? $roleCounts['teacher'] ?? 0,     '#f59e0b'],
        ['bi-mortarboard-fill', 'Students',      $roleCounts['Student'] ?? $roleCounts['student'] ?? 0,     '#059669'],
    ];
    foreach ($stats as [$icon, $label, $count, $color]):
    ?>
    <div style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-xs);">
        <div style="width:42px;height:42px;border-radius:11px;background:<?= $color ?>18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi <?= $icon ?>" style="font-size:18px;color:<?= $color ?>;"></i>
        </div>
        <div>
            <div style="font-size:22px;font-weight:800;color:var(--text-1);line-height:1;"><?= $count ?></div>
            <div style="font-size:11px;color:var(--text-3);font-weight:500;margin-top:3px;"><?= $label ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Two-column layout -->
<div style="display:grid;grid-template-columns:1fr 300px;gap:16px;align-items:start;">

    <!-- Users Table -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-people-fill"></i> All Users</span>
            <div style="display:flex;align-items:center;gap:8px;">
                <div class="search-bar" style="min-width:200px;">
                    <i class="bi bi-search" style="font-size:12px;flex-shrink:0;"></i>
                    <input type="text" id="userSearch" placeholder="Search users..." oninput="filterUsers(this.value)">
                </div>
            </div>
        </div>
        <div class="data-table-wrap">
            <table class="data-table" id="userTable">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th style="width:100px;text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($Users as $u): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;border-radius:8px;background:var(--green-mid);color:var(--green-dark);font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <?= strtoupper(substr($u['fullname'], 0, 1)) ?>
                                </div>
                                <span style="font-weight:600;color:var(--text-1);"><?= esc($u['fullname']) ?></span>
                            </div>
                        </td>
                        <td style="color:var(--text-2);font-size:12px;"><?= esc($u['username']) ?></td>
                        <td><span class="badge badge-green"><?= esc($u['role_name']) ?></span></td>
                        <td style="color:var(--text-3);font-size:12px;"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <div style="display:flex;gap:4px;justify-content:center;">
                                <button class="btn btn-primary btn-xs btnEdit"
                                    data-bs-toggle="modal" data-bs-target="#formUserModal"
                                    data-id="<?= $u['userID'] ?>"
                                    data-fullname="<?= esc($u['fullname']) ?>"
                                    data-username="<?= esc($u['username']) ?>"
                                    data-role="<?= $u['role'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if ($u['username'] != session()->get('username')): ?>
                                <form action="<?= base_url('users/delete-user/' . $u['userID']) ?>" method="post" class="d-inline"
                                      onsubmit="return confirm('Delete <?= esc($u['username']) ?>?')">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-danger btn-xs"><i class="bi bi-trash"></i></button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Roles Panel -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-shield-fill"></i> Roles</span>
            <button class="btn btn-primary btn-xs btnAddRole" data-bs-toggle="modal" data-bs-target="#formRoleModal">
                <i class="bi bi-plus-lg"></i> New
            </button>
        </div>
        <div style="padding:8px;">
            <?php foreach ($UserRole as $r): ?>
            <div style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;margin-bottom:4px;border:1px solid var(--border);background:var(--bg);">
                <div style="width:32px;height:32px;border-radius:8px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-shield-fill" style="font-size:13px;color:var(--green-dark);"></i>
                </div>
                <span style="font-size:13px;font-weight:600;color:var(--text-1);flex:1;"><?= esc($r['role_name']) ?></span>
                <div style="display:flex;gap:4px;">
                    <a href="<?= base_url('users/role-access?role=' . $r['id']) ?>" class="btn btn-secondary btn-xs" title="Access Menu">
                        <i class="bi bi-key"></i>
                    </a>
                    <button class="btn btn-primary btn-xs btnEditRole"
                        data-bs-toggle="modal" data-bs-target="#formRoleModal"
                        data-id="<?= $r['id'] ?>" data-role="<?= esc($r['role_name']) ?>">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form action="<?= base_url('users/delete-role/' . $r['id']) ?>" method="post" class="d-inline">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger btn-xs"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?= $this->include('widgets/users/user_form_modal') ?>
<?= $this->include('widgets/users/role_form_modal') ?>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script>
function filterUsers(q) {
    document.querySelectorAll('#userTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
    });
}
$(document).ready(function() {
    $(".btnAdd").click(function() {
        $('#formUserModalLabel').html('Create New User');
        $('.modal-footer button[type=submit]').html('Save User');
        $('#userID').val(''); $('#inputFullname').val(''); $('#inputUsername').val(''); $('#inputRole').val('');
    });
    $(".btnEdit").click(function() {
        $('#formUserModalLabel').html('Edit User');
        $('.modal-footer button[type=submit]').html('Update User');
        $('.modal-content form').attr('action', '<?= base_url('users/update-user') ?>');
        $('#userID').val($(this).data('id'));
        $('#inputFullname').val($(this).data('fullname'));
        $('#inputUsername').val($(this).data('username')).attr('readonly', true);
        $('#inputPassword').attr('required', false);
        $('#inputRole').val($(this).data('role'));
    });
    $(".btnAddRole").click(function() {
        $('#formRoleModalLabel, #modalTitle').html('Create New Role');
        $('.modal-content form').attr('action', '<?= base_url('users/create-role') ?>');
        $('.modal-footer button[type=submit]').html('Save Role');
        $('#roleID').val(''); $('#inputRoleName').val('');
    });
    $(".btnEditRole").click(function() {
        $('#modalTitle').html('Update Role');
        $('.modal-footer button[type=submit]').html('Update Role');
        $('.modal-content form').attr('action', '<?= base_url('users/update-role') ?>');
        $('#roleID').val($(this).data('id'));
        $('#inputRoleName').val($(this).data('role'));
    });
});
</script>
<?= $this->endSection() ?>
