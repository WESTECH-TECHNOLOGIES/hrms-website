<?php

declare(strict_types=1);

$title = 'HRMS - Reviews';
$bodyClass = 'myteam-page myteam-reviews-page';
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

// Secondary performance-specific tabs (Active on Reviews)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php'],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php'],
    ['label' => 'PIP', 'url' => 'myteam_pip.php'],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php', 'active' => true],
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
    ['name' => 'Animesh Das', 'role' => 'Associate Software Engineer', 'active' => true],
    ['name' => 'Ankita Panda', 'role' => 'Associate Software Engineer'],
    ['name' => 'Arpita Panda', 'role' => 'Associate Software Engineer'],
    ['name' => 'Bhasha Mishra', 'role' => 'Senior Software Engineer'],
    ['name' => 'Bijay Kumar Sahoo', 'role' => 'Business Analyst'],
    ['name' => 'Bimalabati Munda', 'role' => 'Software Engineer'],
];

ob_start();
?>
<style>
    .rev-scope-bar {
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

    .rev-main-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 20px;
    }

    /* Sidebar Roster */
    .rev-sidebar {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .sidebar-lbl-team {
        padding: 10px 16px;
        background: #fff;
        font-size: 9px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #f1f5f8;
    }
    .rev-roster-search { padding: 12px 14px; position: relative; }
    .rev-roster-search-input {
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

    .rev-roster-list { max-height: 500px; overflow-y: auto; }
    .rev-roster-item {
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        border-bottom: 1px solid #f8f9fb;
        transition: background 0.15s ease;
    }
    .rev-roster-item:hover { background: #fbfbfc; }
    .rev-roster-item.active { background: #f3f1fa; border-left: 3px solid #6b55bc; }
    
    .rev-roster-avatar {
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
    }
    .rev-roster-info { flex: 1; min-width: 0; }
    .rev-roster-name { font-size: 11px; font-weight: 700; color: #334155; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .rev-roster-role { font-size: 10px; color: #8a94a6; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Main Review Hub */
    .rev-content-hub {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
        min-height: 580px;
    }
    
    /* Detailed Profile Card */
    .employee-detail-card {
        padding: 20px;
        display: flex;
        gap: 20px;
        border-bottom: 1px solid #f1f5f8;
        background: #fff;
    }
    .detail-card-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .detail-card-main h2 { font-size: 15px; font-weight: 800; color: #334155; margin: 0 0 2px; }
    .detail-card-main p { font-size: 12px; color: #8a94a6; margin: 0 0 16px; font-weight: 500; }
    
    .detail-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(140px, auto));
        gap: 32px;
    }
    .meta-item-lbl { font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px; }
    .meta-item-val { font-size: 12px; font-weight: 600; color: #334155; }

    /* Review Cycle Header */
    .rev-cycle-toolbar {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .rev-cycle-title { font-size: 14px; font-weight: 800; color: #334155; }
    
    .rev-search-cycle { position: relative; width: 220px; }
    .rev-search-cycle-input {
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

    /* Cycle Empty State */
    .cycle-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 80px 20px;
        text-align: center;
    }
    .cycle-ghost-icon { font-size: 52px; color: #e2e8f0; margin-bottom: 20px; }
    .cycle-empty-msg { font-size: 14px; color: #64748b; font-weight: 500; }

    @media (max-width: 1024px) {
        .detail-meta-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
    }
    @media (max-width: 960px) {
        .rev-main-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="rev-scope-bar">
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

<div class="rev-main-grid">
    <!-- Left Roster Sidebar -->
    <aside class="rev-sidebar">
        <div class="sidebar-lbl-team">DIGITAL SERVICES INNOVATION LAB</div>
        <div class="rev-roster-search">
            <input type="text" class="rev-roster-search-input" placeholder="Search">
        </div>
        
        <div class="rev-roster-list">
            <?php foreach ($teamRoster as $person): ?>
                <div class="rev-roster-item <?= !empty($person['active']) ? 'active' : '' ?>">
                    <div class="rev-roster-avatar"><i class="fa-solid fa-user"></i></div>
                    <div class="rev-roster-info">
                        <span class="rev-roster-name"><?= htmlspecialchars($person['name']) ?></span>
                        <span class="rev-roster-role"><?= htmlspecialchars($person['role']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- Main Content Hub -->
    <main class="rev-content-hub">
        <div class="employee-detail-card">
            <div class="detail-card-avatar" style="width:50px; height:50px;"><i class="fa-solid fa-user"></i></div>
            <div class="detail-card-main" style="flex:1;">
                <h2>Animesh Das</h2>
                <p>Associate Software Engineer</p>
                
                <div class="detail-meta-grid">
                    <div>
                        <div class="meta-item-lbl">Department</div>
                        <div class="meta-item-val">Digital Services Innovation Lab</div>
                    </div>
                    <div>
                        <div class="meta-item-lbl">Date of Joining</div>
                        <div class="meta-item-val">02 May 2024</div>
                    </div>
                    <div>
                        <div class="meta-item-lbl">Reporting Manager</div>
                        <div class="meta-item-val">Jitesh Kumar Das</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rev-cycle-toolbar">
            <h3 class="rev-cycle-title">Review Cycles</h3>
            <div class="rev-search-cycle">
                <input type="text" class="rev-search-cycle-input" placeholder="Search Review Cycle">
            </div>
        </div>

        <div class="panel-msg-area" style="padding:0 20px;">
            <div style="font-size:12px; color:#8a94a6; margin-bottom:10px;">
                All the review cycles which are active, upcoming and completed will be shown here.
            </div>
        </div>

        <div class="cycle-empty-state">
            <div class="cycle-ghost-icon"><i class="fa-solid fa-ghost"></i></div>
            <div class="cycle-empty-msg">This employee doesn't have any reviews till now.</div>
        </div>
    </main>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
