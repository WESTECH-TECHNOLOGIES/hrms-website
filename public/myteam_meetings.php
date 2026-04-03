<?php

declare(strict_types=1);

$title = 'HRMS - 1:1 Meetings';
$bodyClass = 'myteam-page myteam-meetings-page';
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

// Secondary performance-specific tabs (Active on 1:1 Meetings)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php', 'active' => true],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php'],
    ['label' => 'PIP', 'url' => 'myteam_pip.php'],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php'],
    ['label' => 'Skills', 'url' => 'myteam_skills.php'],
    ['label' => 'Reports', 'url' => 'myteam_reports.php'],
];

// Scope Tabs (Direct/Indirect)
$scopeTabs = [
    ['label' => 'Direct Reports', 'url' => '#', 'active' => true],
    ['label' => 'Indirect Reports', 'url' => '#'],
];

ob_start();
?>
<style>
    /* Meetings Premium UI */
    .meetings-container { padding: 0; }
    
    .meetings-scope-bar {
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
        padding: 0 14px;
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

    .meetings-page-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }
    .page-title-group h1 { font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 4px; }
    .page-title-group p { font-size: 12px; color: #64748b; line-height: 1.5; }
    
    .header-actions-group { display: flex; align-items: center; gap: 8px; }
    .btn-schedule {
        background: #6b55bc;
        color: #fff;
        border: 0;
        height: 34px;
        padding: 0 20px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-icon-toggle {
        width: 34px;
        height: 34px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .main-grid-layout {
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 20px;
    }

    /* Team Sidebar */
    .team-sidebar-panel {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
    }
    .sidebar-all-meetings {
        background: #f4f3fb;
        padding: 14px 16px;
        border-bottom: 1px solid #e5eaf2;
    }
    .all-meetings-label { font-size: 11px; font-weight: 700; color: #5d58a8; display: block; margin-bottom: 2px; }
    .all-meetings-sub { font-size: 10px; color: #8a94a6; display: block; }
    
    .sidebar-search-container { padding: 12px 14px; border-bottom: 1px solid #f1f5f8; }
    .input-search-employee {
        width: 100%;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 0 10px 0 32px;
        font-size: 11px;
        background: #f8fafc;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>');
        background-repeat: no-repeat;
        background-position: 10px center;
    }

    .sidebar-section-header {
        padding: 10px 16px;
        font-size: 10px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fff;
        border-bottom: 1px solid #f1f5f8;
        cursor: pointer;
    }
    .sidebar-empty-label { padding: 14px 16px; font-size: 11px; color: #94a3b8; }

    /* Content Area */
    .content-area-panel {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        min-height: 520px;
    }
    .panel-header-tabs {
        display: flex;
        border-bottom: 1px solid #edf2f7;
        padding: 0 12px;
    }
    .panel-header-tab {
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        position: relative;
    }
    .panel-header-tab.active { color: #1e293b; }
    .panel-header-tab.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: #6b55bc;
    }

    .lab-info-header {
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .lab-icon-violet {
        width: 32px;
        height: 32px;
        background: #6b55bc;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }
    .lab-details-group strong { font-size: 13px; font-weight: 700; color: #334155; display: block; }
    .lab-details-group small { font-size: 11px; color: #8a94a6; }

    .central-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 100px 20px;
        text-align: center;
    }
    .empty-icon-ghost { font-size: 40px; color: #e2e8f0; margin-bottom: 16px; }
    .empty-msg-title { font-size: 18px; font-weight: 800; color: #1e293b; margin: 0 0 8px; }
    .empty-msg-desc { font-size: 13px; color: #64748b; margin-bottom: 24px; max-width: 440px; line-height: 1.6; }

    @media (max-width: 960px) {
        .main-grid-layout { grid-template-columns: 1fr; }
    }
</style>

<div class="meetings-scope-bar">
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

<div class="meetings-page-title-row">
    <div class="page-title-group">
        <h1>1:1 Meetings</h1>
        <p>1:1 meetings of digital services innovation lab team with you and others.</p>
    </div>
    <div class="header-actions-group">
        <button class="btn-schedule">Schedule 1:1 meeting</button>
        <button class="btn-icon-toggle"><i class="fa-solid fa-list-ul"></i></button>
        <button class="btn-icon-toggle"><i class="fa-regular fa-calendar"></i></button>
    </div>
</div>

<div class="main-grid-layout">
    <!-- Left Sidebar -->
    <aside class="team-sidebar-panel">
        <div class="sidebar-all-meetings">
            <span class="all-meetings-label">All Meetings</span>
            <span class="all-meetings-sub">Meetings with your digital services innovation lab team</span>
        </div>
        <div class="sidebar-search-container">
            <input type="text" class="input-search-employee" placeholder="Search Employee">
        </div>
        <div class="sidebar-section-wrap">
            <div class="sidebar-section-header">
                SCHEDULED MEETINGS <i class="fa-solid fa-chevron-up" style="font-size:9px;"></i>
            </div>
            <div class="sidebar-empty-label">No employees found</div>
        </div>
        <div class="sidebar-section-wrap">
            <div class="sidebar-section-header" style="border-bottom:0;">
                1:1 NOT SCHEDULED <i class="fa-solid fa-chevron-down" style="font-size:9px;"></i>
            </div>
        </div>
    </aside>

    <!-- Content Panel -->
    <main class="content-area-panel">
        <nav class="panel-header-tabs">
            <a href="#" class="panel-header-tab active">Upcoming Meetings</a>
            <a href="#" class="panel-header-tab">Pending Meetings</a>
            <a href="#" class="panel-tab panel-header-tab">Completed meetings</a>
        </nav>

        <div class="lab-info-header">
            <div class="lab-icon-violet">
                <i class="fa-solid fa-users" style="font-size:14px;"></i>
            </div>
            <div class="lab-details-group">
                <strong>Digital Services Innovation Lab</strong>
                <small>1:1 meetings of digital services innovation lab team with you</small>
            </div>
        </div>

        <div class="central-empty-state">
            <div class="empty-icon-ghost"><i class="fa-solid fa-calendar-check"></i></div>
            <h2 class="empty-msg-title">Setup 1:1 Meeting</h2>
            <p class="empty-msg-desc">You can use these meetings to have regular interactions with your digital services innovation lab team.</p>
            <button class="btn-schedule" style="height:40px; padding:0 28px;">Schedule 1:1 meeting</button>
        </div>
    </main>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
