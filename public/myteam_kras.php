<?php

declare(strict_types=1);

$title = 'HRMS - My Team KRAs';
$bodyClass = 'myteam-page myteam-kras-page';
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

// Secondary performance-specific tabs (Active on Team KRAs)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php', 'active' => true],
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

ob_start();
?>
<style>
    /* KRAs Page Specific UI */
    .kras-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    .kras-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }
    .kras-period-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 14px;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        background: #fff;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
    }

    .kras-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .filter-dropdown {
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
        cursor: pointer;
    }
    .scope-tabs {
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 4px;
        overflow: hidden;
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
    }
    .scope-tab:last-child { border-right: 0; }
    .scope-tab.active { background: #f1f5f9; color: #1e293b; font-weight: 700; }

    .kras-main-box {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        min-height: 400px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin-bottom: 24px;
        opacity: 0.25;
    }
    .empty-state-title {
        font-size: 16px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
        text-align: center;
    }
    .empty-state-description {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 24px;
        text-align: center;
        max-width: 360px;
        line-height: 1.5;
    }
    .add-btn-group {
        display: flex;
        align-items: center;
        overflow: hidden;
        border-radius: 4px;
    }
    .add-kra-btn {
        background: #6b55bc;
        color: #fff;
        border: 0;
        height: 36px;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background 0.2s ease;
    }
    .add-kra-btn:hover { background: #5a44a7; }
    .add-kra-split {
        background: #5a44a7;
        color: #fff;
        border: 0;
        width: 30px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        cursor: pointer;
        border-left: 1px solid rgba(255,255,255,0.1);
    }

    @media (max-width: 640px) {
        .kras-toolbar { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="kras-header">
    <h1 class="kras-title">Team KRAs</h1>
    <button class="kras-period-btn">
        Talent Review 2026 <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
    </button>
</div>

<div class="kras-toolbar">
    <div class="filter-dropdown">
        Digital Services In... <i class="fa-solid fa-caret-down"></i>
    </div>
    <div class="scope-tabs">
        <?php foreach ($scopeTabs as $tab): ?>
            <a href="<?= htmlspecialchars($tab['url'], ENT_QUOTES, 'UTF-8') ?>" class="scope-tab <?= !empty($tab['active']) ? 'active' : '' ?>">
                <?= htmlspecialchars($tab['label'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="kras-main-box">
    <!-- Bullseye SVG Icon -->
    <svg class="empty-state-icon" viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg">
        <path fill="#6b55bc" d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm0-144a56,56,0,1,0,56,56A56.06,56.06,0,0,0,128,72Zm0,96a40,40,0,1,1,40-40A40,40,0,0,1,128,168Zm0-64a24,24,0,1,0,24,24A24,24,0,0,0,128,104Z"/>
    </svg>
    
    <h2 class="empty-state-title">Welcome to KRAs!</h2>
    <p class="empty-state-description">There are no kras available. Add kras to align and track progress.</p>
    
    <div class="add-btn-group">
        <button class="add-kra-btn">
            <i class="fa-solid fa-plus"></i> Add new kra
        </button>
        <button class="add-kra-split">
            <i class="fa-solid fa-chevron-down"></i>
        </button>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
