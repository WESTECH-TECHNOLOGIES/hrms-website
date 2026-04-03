<?php

declare(strict_types=1);

$title = 'HRMS - My Team Performance';
$bodyClass = 'myteam-page myteam-performance-page';
$brandText = 'TEAMAXIS';
$companyText = 'Gemini Consulting and Services';

// Main top module navigation
$moduleNavItems = [
    ['label' => 'Summary', 'url' => 'myteam_leave_overview.php'],
    ['label' => 'Leave', 'url' => 'myteam_leave_direct.php'],
    ['label' => 'Attendance', 'url' => 'user-attendance.php'],
    ['label' => 'Expenses & Travel', 'url' => 'user-expenses.php'],
    ['label' => 'Timesheet', 'url' => 'timesheet.php'],
    ['label' => 'Profile Changes', 'url' => '#'],
    ['label' => 'Performance', 'url' => 'myteam_performance.php', 'active' => true],
    ['label' => 'Hiring', 'url' => '#'],
];

// Secondary performance-specific tabs (Moved to subNavItems to remove the gap)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php', 'active' => true],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php'],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php'],
    ['label' => 'PIP', 'url' => 'myteam_pip.php'],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php'],
    ['label' => 'Skills', 'url' => 'myteam_skills.php'],
    ['label' => 'Reports', 'url' => 'myteam_reports.php'],
];

// Filter scope tabs
$scopeTabs = [
    ['label' => 'Direct Reports', 'url' => '#', 'active' => true],
    ['label' => 'Indirect Reports', 'url' => '#'],
];

// Metric insight cards
$metricCards = [
    ['label' => 'Employees', 'value' => '28', 'accent' => '#62c4d7'],
    ['label' => 'Department KRAs', 'value' => '0', 'accent' => '#3b82f6'],
    ['label' => 'Departments without kras', 'value' => '1', 'accent' => '#ef4444', 'showView' => true],
    ['label' => 'Departments kras not updated', 'value' => '0', 'accent' => '#cf8ed1'],
];

ob_start();
?>
<style>
    /* Premium Dashboard UI Refinements */
    .perf-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .perf-filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .perf-dropdown-trigger {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        height: 34px;
        padding: 0 14px;
        border: 1px solid #c7b8ef;
        border-radius: 4px;
        background: #f8f5ff;
        color: #4f3c9a;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .perf-dropdown-trigger:hover {
        background: #f1ecff;
        border-color: #b5a4e8;
    }
    .scope-tabs {
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .scope-tab {
        padding: 0 16px;
        height: 32px;
        display: flex;
        align-items: center;
        font-size: 11px;
        font-weight: 500;
        color: #64748b;
        text-decoration: none;
        border-right: 1px solid #e5eaf2;
        transition: all 0.15s ease;
    }
    .scope-tab:last-child { border-right: 0; }
    .scope-tab.active { background: #f1f5f9; color: #1e293b; font-weight: 700; }
    .scope-tab:not(.active):hover { background: #fafbfc; color: #334155; }

    .insights-title {
        font-size: 15px;
        font-weight: 700;
        color: #334155;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .insights-title i { font-size: 13px; color: #94a3b8; cursor: help; }

    .insights-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .insight-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        padding: 20px;
        position: relative;
        min-height: 110px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .insight-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .insight-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 18px;
        bottom: 18px;
        width: 4px;
        border-radius: 0 4px 4px 0;
        background: var(--accent);
    }
    .insight-label { font-size: 12px; font-weight: 500; color: #64748b; margin-bottom: 8px; }
    .insight-value { font-size: 28px; font-weight: 800; color: #1e293b; line-height: 1; }
    .insight-view-btn {
        position: absolute;
        right: 20px;
        bottom: 20px;
        font-size: 11px;
        font-weight: 700;
        color: #6b55bc;
        text-decoration: none;
    }
    .insight-view-btn:hover { text-decoration: underline; }

    .main-grid {
        display: grid;
        grid-template-columns: minmax(0, 3fr) minmax(0, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .content-box {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .box-title {
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 80px 20px;
        color: #94a3b8;
        font-size: 13px;
        background: #fafbfc;
        border-radius: 4px;
        border: 1px dashed #e2e8f0;
    }

    /* Premium Gauge Visuals */
    .gauge-container {
        position: relative;
        width: 160px;
        height: 80px;
        margin: 24px auto 12px;
    }
    .gauge-svg { width: 160px; height: 160px; transform: rotate(-180deg); }
    .gauge-bg { fill: none; stroke: #f1f5f9; stroke-width: 14; }
    .gauge-fill { 
        fill: none; 
        stroke: url(#gaugeGradient); 
        stroke-width: 14; 
        stroke-dasharray: 0 251.2; /* 0% */
        stroke-linecap: round;
        transition: stroke-dasharray 1s ease-out;
    }
    .gauge-text {
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
    }

    .unaligned-card { background: #fff; border: 1px solid #e5eaf2; border-radius: 6px; padding: 20px; margin-top: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .unaligned-value { font-size: 26px; font-weight: 800; color: #1e293b; margin-top: 10px; }

    /* Table Styling */
    .table-container {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
        margin-top: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .table-header {
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f8;
    }
    .table-actions { display: flex; align-items: center; gap: 12px; }
    .search-wrap { position: relative; }
    .search-input {
        width: 240px;
        height: 34px;
        border: 1px solid #e5eaf2;
        border-radius: 4px;
        padding: 0 12px 0 36px;
        font-size: 12px;
        background: #f8fafc;
        transition: all 0.2s ease;
    }
    .search-input:focus { background: #fff; border-color: #6b55bc; outline: none; box-shadow: 0 0 0 3px rgba(107, 85, 188, 0.1); }
    .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }
    
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th {
        background: #f8fafc;
        padding: 12px 20px;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #edf2f7;
    }
    .data-table td { padding: 16px 20px; font-size: 12px; color: #334155; border-bottom: 1px solid #f1f5f8; }
    .progress-bar-wrap { width: 120px; height: 8px; background: #f1f5f9; border-radius: 999px; overflow: hidden; }
    .progress-bar-fill { height: 100%; background: linear-gradient(90deg, #6b55bc, #8b75e0); width: 0%; border-radius: 999px; }

    @media (max-width: 1024px) {
        .insights-grid { grid-template-columns: repeat(2, 1fr); }
        .main-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .insights-grid { grid-template-columns: 1fr; }
        .perf-toolbar { flex-direction: column; align-items: flex-start; }
        .search-input { width: 100%; }
    }
</style>

<!-- Top Gauge SVG Gradient Definition -->
<svg style="width:0;height:0;position:absolute;">
    <defs>
        <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#6b55bc" />
            <stop offset="100%" stop-color="#8b75e0" />
        </linearGradient>
    </defs>
</svg>

<div class="perf-toolbar">
    <div class="perf-filter-group">
        <button class="perf-dropdown-trigger">
            Digital Services In... <i class="fa-solid fa-caret-down"></i>
        </button>
        <div class="scope-tabs">
            <?php foreach ($scopeTabs as $btn): ?>
                <a href="<?= htmlspecialchars($btn['url'], ENT_QUOTES, 'UTF-8') ?>" class="scope-tab <?= !empty($btn['active']) ? 'active' : '' ?>">
                    <?= htmlspecialchars($btn['label'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="perf-filter-group">
        <div style="font-size:12px; color:#64748b; font-weight:600; cursor:pointer;" class="perf-dropdown-trigger">
            Q2-2026 (Old) (01 Apr - 30 Jun) <i class="fa-solid fa-caret-down" style="font-size:10px; margin-left:4px;"></i>
        </div>
    </div>
</div>

<h2 class="insights-title">Department insights <i class="fa-solid fa-circle-info"></i></h2>

<div class="insights-grid">
    <?php foreach ($metricCards as $card): ?>
        <div class="insight-card" style="--accent: <?= $card['accent'] ?>">
            <div class="insight-label"><?= htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="insight-value"><?= htmlspecialchars($card['value'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php if (!empty($card['showView'])): ?>
                <a href="#" class="insight-view-btn">View</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="main-grid">
    <div class="content-box">
        <div class="box-title">Department kras by status</div>
        <div class="empty-state">
            <div style="margin-bottom:12px; font-size:15px; font-weight:600; color:#475569;">No data to show</div>
            <div style="color:#94a3b8; font-size:12px;">There are currently no KRAs updated for this period.</div>
        </div>
    </div>

    <div>
        <div class="content-box">
            <div class="box-title">Department kra progress</div>
            <div class="gauge-container">
                <svg class="gauge-svg" viewBox="0 0 100 100">
                    <circle class="gauge-bg" cx="50" cy="50" r="40"></circle>
                    <circle class="gauge-fill" cx="50" cy="50" r="40" style="stroke-dasharray: 0 251.2"></circle>
                </svg>
                <div class="gauge-text">0%</div>
            </div>
        </div>

        <div class="unaligned-card">
            <div class="box-title">Unaligned department kras <i class="fa-solid fa-circle-info"></i></div>
            <div class="unaligned-value">0</div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <div style="font-size:15px; font-weight:700; color:#1e293b;">Department overview</div>
        <div class="table-actions">
            <div class="scope-tabs" style="height:34px;">
                <a href="#" class="scope-tab active">KRA overview</a>
                <a href="#" class="scope-tab">KPI overview</a>
            </div>
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" class="search-input" placeholder="Search departments...">
            </div>
            <button style="background:transparent; border:0; color:#64748b; font-size:18px; cursor:pointer;" title="Download Report"><i class="fa-solid fa-download"></i></button>
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Total KRAs</th>
                    <th>Unaligned KRAs</th>
                    <th>Not Started</th>
                    <th>On Track</th>
                    <th>Needs Attention</th>
                    <th>At Risk</th>
                    <th>Closed</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight:700; color:#4f3c9a;">Digital Services Innovation Lab</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="progress-bar-wrap"><div class="progress-bar-fill"></div></div>
                            <span style="font-size:11px; color:#64748b; font-weight:700;">0%</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
