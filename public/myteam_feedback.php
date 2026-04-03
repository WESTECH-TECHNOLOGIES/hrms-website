<?php

declare(strict_types=1);

$title = 'HRMS - Feedback';
$bodyClass = 'myteam-page myteam-feedback-page';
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

// Secondary performance-specific tabs (Active on Feedback)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php'],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php', 'active' => true],
    ['label' => 'PIP', 'url' => 'myteam_pip.php'],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php'],
    ['label' => 'Skills', 'url' => 'myteam_skills.php'],
    ['label' => 'Reports', 'url' => 'myteam_reports.php'],
];

// Scope Tabs
$scopeTabs = [
    ['label' => 'Direct Reports', 'url' => '#', 'active' => true],
    ['label' => 'Indirect Reports', 'url' => '#'],
];

// Demo Team Roster
$teamRoster = [
    ['name' => 'Animesh Das', 'role' => 'Associate Software Engineer', 'id' => '1', 'active' => true],
    ['name' => 'Ankita Panda', 'role' => 'Associate Software Engineer', 'id' => '2'],
    ['name' => 'Arpita Panda', 'role' => 'Associate Software Engineer', 'id' => '3'],
    ['name' => 'Bhasha Mishra', 'role' => 'Senior Software Engineer', 'id' => '4'],
    ['name' => 'Bijay Kumar Sahoo', 'role' => 'Business Analyst', 'id' => '5'],
    ['name' => 'Bimalabati Munda', 'role' => 'Software Engineer', 'id' => '6'],
    ['name' => 'Deepak Kumar Gouda', 'role' => 'Associate Software Engineer', 'id' => '7'],
];

ob_start();
?>
<style>
    .fb-scope-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    .scope-pill-group {
        display: flex;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }
    .scope-pill-item {
        padding: 0 16px;
        height: 32px;
        display: flex;
        align-items: center;
        font-size: 11px;
        color: #64748b;
        text-decoration: none;
        border-right: 1px solid #e2e8f0;
    }
    .scope-pill-item:last-child { border-right: 0; }
    .scope-pill-item.active { background: #f8fafc; color: #1e293b; font-weight: 700; }

    .fb-main-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 20px;
    }

    /* Sidebar Roster */
    .fb-sidebar {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .sidebar-header-top {
        padding: 16px;
        border-bottom: 1px solid #f1f5f8;
    }
    .sidebar-header-top strong { font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 2px; }
    .sidebar-header-top small { font-size: 10px; color: #8a94a6; display: block; }

    .sidebar-sub-title {
        padding: 10px 16px;
        background: #fff;
        font-size: 9px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #f1f5f8;
    }

    .roster-search-area { padding: 12px 14px; position: relative; }
    .roster-search-input {
        width: 100%;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding-left: 32px;
        font-size: 11px;
        background: #f8fafc;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>');
        background-repeat: no-repeat;
        background-position: 10px center;
    }

    .roster-list {
        max-height: 500px;
        overflow-y: auto;
    }
    .roster-item {
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        border-bottom: 1px solid #f8f9fb;
        transition: background 0.15s ease;
    }
    .roster-item:hover { background: #fbfbfc; }
    .roster-item.active { background: #f3f1fa; border-left: 3px solid #6b55bc; }
    
    .roster-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #64748b;
        flex-shrink: 0;
        overflow: hidden;
    }
    .roster-avatar img { width: 100%; height: 100%; object-fit: cover; }
    
    .roster-info { flex: 1; min-width: 0; }
    .roster-name { font-size: 11px; font-weight: 700; color: #334155; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .roster-role { font-size: 10px; color: #8a94a6; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Main Area */
    .fb-content-box {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
        min-height: 580px;
    }
    
    .employee-profile-card {
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        border-bottom: 1px solid #f1f5f8;
    }
    .profile-card-info h2 { font-size: 13px; font-weight: 700; color: #334155; margin: 0; }
    .profile-card-info p { font-size: 11px; color: #8a94a6; margin: 2px 0 0; }

    .fb-tabs-row {
        display: flex;
        border-bottom: 1px solid #edf2f7;
        padding: 0 20px;
    }
    .fb-tab {
        padding: 14px 18px;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        position: relative;
    }
    .fb-tab span { color: #8a94a6; margin-left: 4px; font-weight: 500; }
    .fb-tab.active { color: #1e293b; }
    .fb-tab.active::after {
        content: '';
        position: absolute;
        bottom: 0px;
        left: 0;
        right: 0;
        height: 2px;
        background: #6b55bc;
    }

    .fb-panel-body { padding: 24px 30px; }
    .panel-title-text { font-size: 15px; font-weight: 800; color: #334155; margin-bottom: 40px; }

    .empty-feedback-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 60px 20px;
        text-align: center;
    }
    .trophy-icon-box { font-size: 48px; color: #e2e8f0; margin-bottom: 18px; }
    .empty-state-title { font-size: 18px; font-weight: 800; color: #1e293b; margin: 0 0 10px; }
    .empty-state-desc { font-size: 13px; color: #64748b; margin-bottom: 24px; max-width: 440px; line-height: 1.6; }

    .btn-give-praise {
        background: #6b55bc;
        color: #fff;
        border: 0;
        height: 38px;
        padding: 0 24px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-give-praise:hover { background: #5a44a7; }

    @media (max-width: 960px) {
        .fb-main-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="fb-scope-bar">
    <button class="scope-dropdown-btn">
        Digital Services In... <i class="fa-solid fa-caret-down"></i>
    </button>
    <div class="scope-pill-group">
        <?php foreach ($scopeTabs as $st): ?>
            <a href="<?= htmlspecialchars($st['url']) ?>" class="scope-pill-item <?= !empty($st['active']) ? 'active' : '' ?>">
                <?= htmlspecialchars($st['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="fb-main-grid">
    <!-- Left Roster -->
    <aside class="fb-sidebar">
        <div class="sidebar-header-top">
            <strong>All feedback</strong>
            <small>Feedback for your Digital Services Innovation Lab team</small>
        </div>
        
        <div class="sidebar-sub-title">DIGITAL SERVICES INNOVATION LAB</div>
        <div class="roster-search-area">
            <input type="text" class="roster-search-input" placeholder="Search">
        </div>
        
        <div class="roster-list">
            <?php foreach ($teamRoster as $person): ?>
                <div class="roster-item <?= !empty($person['active']) ? 'active' : '' ?>">
                    <div class="roster-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="roster-info">
                        <span class="roster-name"><?= htmlspecialchars($person['name']) ?></span>
                        <span class="roster-role"><?= htmlspecialchars($person['role']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- Main Feedback Hub -->
    <main class="fb-content-box">
        <div class="employee-profile-card">
            <div class="roster-avatar" style="width:40px; height:40px; font-size:18px;">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="profile-card-info">
                <h2>Animesh Das</h2>
                <p>Associate Software Engineer</p>
            </div>
        </div>

        <nav class="fb-tabs-row">
            <a href="#" class="fb-tab active">Praises <span>(0)</span></a>
            <a href="#" class="fb-tab">Feedbacks Received <span>(0)</span></a>
            <a href="#" class="fb-tab">Internal Notes <span>(0)</span></a>
            <a href="#" class="fb-tab">Praise/Feedback Given <span>(0)</span></a>
        </nav>

        <div class="fb-panel-body">
            <h3 class="panel-title-text">Praises</h3>
            
            <div class="empty-feedback-state">
                <div class="trophy-icon-box"><i class="fa-solid fa-trophy"></i></div>
                <h4 class="empty-state-title">No praises received</h4>
                <p class="empty-state-desc">You can start giving praises by clicking on 'Give praise' button.</p>
                <button class="btn-give-praise">Give praise</button>
            </div>
        </div>
    </main>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
