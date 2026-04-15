<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $user = session('user'); ?>
<?php
$hour = (int) date('H');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$firstName = esc(explode(' ', $user['fullname'] ?? 'User')[0]);
?>

<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,#14532d 0%,#16a34a 60%,#22c55e 100%);border-radius:20px;padding:28px 36px;margin-bottom:22px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-50px;right:-50px;width:260px;height:260px;border-radius:50%;border:50px solid rgba(255,255,255,.05);pointer-events:none;"></div>
    <div style="position:absolute;bottom:-30px;right:200px;width:160px;height:160px;border-radius:50%;border:30px solid rgba(255,255,255,.04);pointer-events:none;"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;">
        <div>
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.6);margin-bottom:6px;"><?= $greeting ?></div>
            <div style="font-size:26px;font-weight:800;color:#fff;letter-spacing:-0.5px;margin-bottom:6px;"><?= $firstName ?> 👋</div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);">Here's what's happening at MNL Portal today.</div>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="<?= base_url('students') ?>" class="btn" style="background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.25);color:#fff;font-size:13px;font-weight:600;backdrop-filter:blur(10px);">
                <i class="bi bi-people-fill"></i> Students
            </a>
            <a href="<?= base_url('admin/users') ?>" class="btn" style="background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.25);color:#fff;font-size:13px;font-weight:600;backdrop-filter:blur(10px);">
                <i class="bi bi-person-badge-fill"></i> Users
            </a>
        </div>
    </div>
</div>

<!-- KPI Strip -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;">
    <?php foreach ([
        ['bi-people-fill',       'Total Students', '1,248', '+12%', true,  '#22c55e'],
        ['bi-person-check-fill', 'Active Today',   '342',   '+5%',  true,  '#059669'],
        ['bi-person-plus-fill',  'New This Month', '56',    '-2%',  false, '#f59e0b'],
        ['bi-mortarboard-fill',  'Courses',        '18',    '+1',   true,  '#0ea5e9'],
    ] as [$icon, $label, $val, $delta, $up, $color]): ?>
    <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:20px;box-shadow:var(--shadow-xs);position:relative;overflow:hidden;">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:<?= $color ?>;border-radius:16px 16px 0 0;"></div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <div style="width:38px;height:38px;border-radius:10px;background:<?= $color ?>18;display:flex;align-items:center;justify-content:center;">
                <i class="bi <?= $icon ?>" style="font-size:16px;color:<?= $color ?>;"></i>
            </div>
            <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:<?= $up ? '#dcfce7' : '#fef2f2' ?>;color:<?= $up ? '#15803d' : '#dc2626' ?>;">
                <i class="bi bi-arrow-<?= $up ? 'up' : 'down' ?>-right"></i><?= $delta ?>
            </span>
        </div>
        <div style="font-size:28px;font-weight:800;color:var(--text-1);letter-spacing:-0.5px;line-height:1;"><?= $val ?></div>
        <div style="font-size:12px;color:var(--text-3);font-weight:500;margin-top:4px;"><?= $label ?></div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Main Content: 3-column layout -->
<div style="display:grid;grid-template-columns:1fr 1fr 300px;gap:16px;">

    <!-- Bar Chart -->
    <div class="card" style="grid-column:1/3;">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-bar-chart-fill"></i> Monthly Enrollment</span>
            <div style="display:flex;gap:4px;">
                <button class="btn btn-ghost btn-sm" style="font-size:11px;">Weekly</button>
                <button class="btn btn-secondary btn-sm" style="font-size:11px;">Monthly</button>
                <button class="btn btn-ghost btn-sm" style="font-size:11px;">Yearly</button>
            </div>
        </div>
        <div class="card-body" style="padding:12px 18px 8px;">
            <div id="chart-bar"></div>
        </div>
    </div>

    <!-- Right Panel: Donut + Actions -->
    <div style="display:flex;flex-direction:column;gap:14px;grid-row:1/3;">

        <!-- Donut -->
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="bi bi-pie-chart-fill"></i> User Breakdown</span>
            </div>
            <div class="card-body" style="padding:12px 18px;">
                <div id="chart-donut"></div>
                <div style="display:flex;flex-direction:column;gap:0;">
                    <?php foreach ([
                        ['Students',     '#22c55e', '72%', '900'],
                        ['Teachers',     '#059669', '15%', '187'],
                        ['Coordinators', '#f59e0b', '8%',  '100'],
                        ['Admins',       '#0ea5e9', '5%',  '61'],
                    ] as [$l, $c, $pct, $n]): ?>
                    <div style="display:flex;align-items:center;gap:8px;padding:7px 0;border-bottom:1px solid var(--border);">
                        <span style="width:8px;height:8px;border-radius:2px;background:<?= $c ?>;flex-shrink:0;display:inline-block;"></span>
                        <span style="font-size:12px;color:var(--text-2);font-weight:500;flex:1;"><?= $l ?></span>
                        <span style="font-size:12px;font-weight:700;color:var(--text-1);"><?= $n ?></span>
                        <span style="font-size:11px;color:var(--text-3);width:28px;text-align:right;"><?= $pct ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card" style="padding:18px;">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);margin-bottom:12px;">Quick Actions</div>
            <div style="display:flex;flex-direction:column;gap:7px;">
                <a href="<?= base_url('students') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
                    <i class="bi bi-people-fill"></i> View All Students
                </a>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
                    <i class="bi bi-person-badge-fill"></i> Manage Users
                </a>
                <a href="<?= base_url('admin/roles') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
                    <i class="bi bi-shield-fill"></i> Manage Roles
                </a>
                <button class="btn btn-primary btn-sm" style="justify-content:flex-start;">
                    <i class="bi bi-file-earmark-bar-graph"></i> Generate Report
                </button>
            </div>
        </div>
    </div>

    <!-- Activity Feed -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-clock-history"></i> Recent Activity</span>
            <a href="#" style="font-size:11px;color:var(--green-dark);font-weight:600;">See all</a>
        </div>
        <div style="padding:4px 18px;">
            <?php foreach ([
                ['#22c55e', '<strong>Maria Santos</strong> enrolled in BSIT', '2m ago'],
                ['#059669', '<strong>Teacher Cruz</strong> updated records',   '15m ago'],
                ['#f59e0b', '<strong>New registration</strong> pending',       '1h ago'],
                ['#0ea5e9', '<strong>System</strong> backup completed',        '3h ago'],
                ['#22c55e', '<strong>Juan dela Cruz</strong> profile updated', '5h ago'],
            ] as [$dot, $text, $time]): ?>
            <div class="activity-item">
                <div class="activity-dot" style="background:<?= $dot ?>;"></div>
                <div style="flex:1;">
                    <div class="activity-text"><?= $text ?></div>
                    <div class="activity-time"><?= $time ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Top Courses -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="bi bi-list-ol"></i> Top Courses</span>
            <span class="badge badge-gray">This semester</span>
        </div>
        <div style="padding:0 18px 8px;">
            <?php foreach ([
                ['BSIT', '312', 78],
                ['BSCS', '278', 70],
                ['BSBA', '201', 50],
                ['BSED', '189', 47],
                ['BSHM', '145', 36],
            ] as [$course, $count, $pct]): ?>
            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
                <div style="width:36px;height:36px;border-radius:8px;background:var(--green-mid);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:800;color:var(--green-dark);flex-shrink:0;"><?= $course ?></div>
                <div style="flex:1;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                        <span style="font-size:12px;font-weight:600;color:var(--text-1);"><?= $course ?></span>
                        <span style="font-size:11px;color:var(--text-3);"><?= $count ?> students</span>
                    </div>
                    <div style="height:4px;background:var(--border);border-radius:99px;overflow:hidden;">
                        <div style="height:100%;width:<?= $pct ?>%;background:linear-gradient(90deg,#22c55e,#16a34a);border-radius:99px;"></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js" crossorigin="anonymous"></script>
<script>
new ApexCharts(document.querySelector('#chart-bar'), {
    series: [
        { name: 'Enrolled', data: [820, 932, 901, 1034, 1090, 1130, 1248] },
        { name: 'Active',   data: [280, 310, 295, 320, 335, 342, 342] }
    ],
    chart: { height: 200, type: 'area', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
    colors: ['#22c55e', '#bbf7d0'],
    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.05 } },
    stroke: { curve: 'smooth', width: 2 },
    dataLabels: { enabled: false },
    xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        axisBorder: { show: false }, axisTicks: { show: false },
        labels: { style: { colors: '#94a3b8', fontSize: '11px', fontFamily: 'Plus Jakarta Sans' } }
    },
    yaxis: { labels: { style: { colors: '#94a3b8', fontSize: '11px', fontFamily: 'Plus Jakarta Sans' } } },
    grid: { borderColor: '#e2e8f0', strokeDashArray: 4, padding: { left: 0, right: 0, top: -10 } },
    legend: { position: 'top', horizontalAlign: 'right', fontSize: '12px', fontWeight: 600, fontFamily: 'Plus Jakarta Sans' },
    tooltip: { style: { fontSize: '12px', fontFamily: 'Plus Jakarta Sans' } }
}).render();

new ApexCharts(document.querySelector('#chart-donut'), {
    series: [72, 15, 8, 5],
    chart: { height: 180, type: 'donut', fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
    colors: ['#22c55e', '#059669', '#f59e0b', '#0ea5e9'],
    labels: ['Students', 'Teachers', 'Coordinators', 'Admins'],
    dataLabels: { enabled: false },
    legend: { show: false },
    stroke: { show: true, colors: ['#ffffff'], width: 3 },
    plotOptions: {
        pie: { donut: { size: '68%', labels: { show: true,
            total: { show: true, showAlways: true, label: 'Total', fontSize: '11px', color: '#94a3b8', formatter: () => '1,248' },
            value: { show: true, fontSize: '20px', fontWeight: 700, color: '#0f172a', fontFamily: 'Plus Jakarta Sans' }
        }}}
    },
    tooltip: { style: { fontSize: '12px', fontFamily: 'Plus Jakarta Sans' } }
}).render();
</script>
<?= $this->endSection() ?>
