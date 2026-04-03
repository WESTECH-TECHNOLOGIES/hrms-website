<?php

declare(strict_types=1);

$title = 'HRMS - Performance Improvement Plan';
$bodyClass = 'myteam-page myteam-pip-page';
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

// Secondary performance-specific tabs (Active on PIP)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php'],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php'],
    ['label' => 'PIP', 'url' => 'myteam_pip.php', 'active' => true],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php'],
    ['label' => 'Skills', 'url' => 'myteam_skills.php'],
    ['label' => 'Reports', 'url' => 'myteam_reports.php'],
];

// Scope Tabs
$scopeTabs = [
    ['label' => 'Direct Reports', 'url' => '#', 'active' => true],
    ['label' => 'Indirect Reports', 'url' => '#'],
];

// PIP Status Tabs
$statusTabs = [
    ['label' => 'In Process', 'active' => true],
    ['label' => 'Completed'],
    ['label' => 'Approval Requests'],
];

ob_start();
?>
<style>
    .pip-scope-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    .scope-dropdown-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 32px;
        padding: 0 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
    }
    .scope-tabs-pill {
        display: flex;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }
    .scope-tab-pill {
        padding: 0 16px;
        height: 30px;
        display: flex;
        align-items: center;
        font-size: 11px;
        color: #64748b;
        text-decoration: none;
        border-right: 1px solid #e2e8f0;
    }
    .scope-tab-pill:last-child { border-right: 0; }
    .scope-tab-pill.active { background: #f8fafc; color: #1e293b; font-weight: 700; }

    .pip-main-box {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        min-height: 540px;
        display: flex;
        flex-direction: column;
    }

    .pip-tabs-header {
        display: flex;
        background: #fcfdfe;
        border-bottom: 1px solid #edf2f7;
        padding: 0 10px;
    }
    .pip-status-tab {
        padding: 16px 20px;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
        position: relative;
        cursor: pointer;
    }
    .pip-status-tab.active { color: #5d58a8; background: #f4f3fb; font-weight: 700; }
    
    .pip-empty-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 60px 20px;
        text-align: center;
    }
    .pip-timer-icon-box { font-size: 44px; color: #cbd5e1; margin-bottom: 16px; }
    .pip-empty-title { font-size: 18px; font-weight: 700; color: #334155; margin: 0 0 10px; }
    .pip-empty-desc { font-size: 13px; color: #94a3b8; margin-bottom: 24px; max-width: 440px; line-height: 1.6; }
    
    .btn-add-pip {
        background: #6b55bc;
        color: #fff;
        border: 0;
        height: 40px;
        padding: 0 28px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(107, 85, 188, 0.15);
        transition: transform 0.2s ease;
    }
    .btn-add-pip:hover { transform: translateY(-1px); background: #5a44a7; }
</style>

<div class="pip-scope-bar">
    <button class="scope-dropdown-btn">
        Digital Services In... <i class="fa-solid fa-caret-down"></i>
    </button>
    <div class="scope-tabs-pill">
        <?php foreach ($scopeTabs as $st): ?>
            <a href="<?= htmlspecialchars($st['url']) ?>" class="scope-tab-pill <?= !empty($st['active']) ? 'active' : '' ?>">
                <?= htmlspecialchars($st['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="pip-main-box">
    <nav class="pip-tabs-header">
        <?php foreach ($statusTabs as $tab): ?>
            <div class="pip-status-tab <?= !empty($tab['active']) ? 'active' : '' ?>">
                <?= htmlspecialchars($tab['label']) ?>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="pip-empty-container">
        <div class="pip-timer-icon-box"><i class="fa-solid fa-gauge"></i></div>
        <h2 class="pip-empty-title">You have not placed anyone in PIP yet</h2>
        <p class="pip-empty-desc">You can start placing employees in PIP from here</p>
        <button class="btn-add-pip">
            <i class="fa-solid fa-plus"></i> Add an employee to PIP
        </button>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
