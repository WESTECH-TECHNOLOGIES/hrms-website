<?php

declare(strict_types=1);

$title = "HRMS - My Team's Skills";
$bodyClass = 'myteam-page myteam-skills-page';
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

// Secondary performance-specific tabs (Active on Skills)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php'],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php'],
    ['label' => 'PIP', 'url' => 'myteam_pip.php'],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php'],
    ['label' => 'Skills', 'url' => 'myteam_skills.php', 'active' => true],
    ['label' => 'Reports', 'url' => 'myteam_reports.php'],
];

// Scope Tabs
$scopeTabs = [
    ['label' => 'Direct Reports', 'url' => '#', 'active' => true],
    ['label' => 'Indirect Reports', 'url' => '#'],
];

// Demo Team Data
$teamSkills = [
    ['name' => 'Animesh Das', 'count' => 0, 'active' => true],
    ['name' => 'Ankita Panda', 'count' => 7, 'showUpdate' => true],
    ['name' => 'Arpita Panda', 'count' => 0],
    ['name' => 'Bhasha Mishra', 'count' => 21, 'showUpdate' => true],
    ['name' => 'Bijay Kumar Sahoo', 'count' => 0],
];

ob_start();
?>
<style>
    .skills-header-area { margin-bottom: 20px; }
    .skills-header-area h1 { font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 4px; }
    .skills-header-area p { font-size: 12px; color: #64748b; line-height: 1.5; }

    .skills-scope-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        border-top: 1px solid #f1f5f9;
        padding-top: 20px;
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

    /* Skills Toolbar */
    .skills-toolbar {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px 6px 0 0;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 0;
    }
    .toolbar-left { display: flex; align-items: center; gap: 14px; flex: 1; }
    
    .select-wrap { position: relative; }
    .toolbar-select {
        height: 34px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 0 32px 0 12px;
        background: #fff;
        font-size: 12px;
        color: #334155;
        appearance: none;
        cursor: pointer;
    }
    .select-icon { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 10px; color: #94a3b8; pointer-events: none; }
    
    .search-wrap { position: relative; flex: 1; max-width: 380px; }
    .toolbar-search {
        width: 100%;
        height: 34px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 0 12px 0 36px;
        font-size: 12px;
        background: #fff;
    }
    .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }

    .toolbar-right { display: flex; align-items: center; gap: 10px; }
    .toggle-lbl { font-size: 11px; color: #64748b; font-weight: 600; }
    
    /* Toggle Switch styling */
    .switch {
        position: relative;
        display: inline-block;
        width: 32px;
        height: 18px;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #cbd5e1;
        transition: .3s;
        border-radius: 18px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 14px; width: 14px;
        left: 2px; bottom: 2px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }
    input:checked + .slider { background-color: #6b55bc; }
    input:checked + .slider:before { transform: translateX(14px); }

    /* Accordion List */
    .skills-accordion-wrap { background: #fff; border: 1px solid #e2e8f0; border-top: 0; border-radius: 0 0 6px 6px; overflow: hidden; }
    
    .accordion-item { border-top: 1px solid #f1f5f9; }
    .accordion-item:first-child { border-top: 0; }
    
    .accordion-header {
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .accordion-header:hover { background: #fbfbfc; }
    
    .header-left { display: flex; align-items: center; gap: 14px; }
    .chevron-icon { font-size: 11px; color: #94a3b8; transition: transform 0.2s ease; width: 14px; }
    .chevron-icon.expanded { transform: rotate(180deg); }
    
    .employee-thumb {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 14px;
        overflow: hidden;
    }
    .employee-name { font-size: 12px; font-weight: 700; color: #334155; }
    
    .header-right { display: flex; align-items: center; gap: 24px; }
    .skill-count-lbl { font-size: 11px; font-weight: 600; color: #64748b; }
    .btn-update-skills {
        height: 30px;
        padding: 0 14px;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        color: #6b55bc;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-update-skills:hover { background: #f3f1fa; border-color: #6b55bc; }

    /* Expanded Panel Content */
    .accordion-panel {
        display: none;
        padding: 40px 20px 60px;
        border-top: 1px solid #f1f5f9;
        background: #fff;
    }
    .accordion-panel.active { display: block; }
    
    .empty-skills-view {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .ghost-icon-box { font-size: 48px; color: #e2e8f0; margin-bottom: 20px; }
    .empty-msg { font-size: 13px; color: #64748b; font-weight: 600; }
</style>

<div class="skills-header-area">
    <h1>My team's skills</h1>
    <p>Manage and track your team's skills for growth, development, and optimal performance.</p>
</div>

<div class="skills-scope-bar">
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

<div class="skills-listing-hub">
    <div class="skills-toolbar">
        <div class="toolbar-left">
            <div class="select-wrap">
                <select class="toolbar-select">
                    <option>Employees</option>
                </select>
                <i class="fa-solid fa-chevron-down select-icon"></i>
            </div>
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" class="toolbar-search" placeholder="Search">
            </div>
        </div>
        <div class="toolbar-right">
            <span class="toggle-lbl">Show detailed view</span>
            <label class="switch">
                <input type="checkbox">
                <span class="slider"></span>
            </label>
        </div>
    </div>

    <div class="skills-accordion-wrap">
        <?php foreach ($teamSkills as $ts): ?>
            <div class="accordion-item">
                <div class="accordion-header" onclick="this.nextElementSibling.classList.toggle('active'); this.querySelector('.chevron-icon').classList.toggle('expanded');">
                    <div class="header-left">
                        <i class="fa-solid fa-chevron-down chevron-icon <?= !empty($ts['active']) ? 'expanded' : '' ?>"></i>
                        <div class="employee-thumb"><i class="fa-solid fa-user"></i></div>
                        <span class="employee-name"><?= htmlspecialchars($ts['name']) ?></span>
                    </div>
                    <div class="header-right">
                        <span class="skill-count-lbl">Skills: <?= $ts['count'] ?></span>
                        <?php if (!empty($ts['showUpdate'])): ?>
                            <button class="btn-update-skills">Update all skills</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="accordion-panel <?= !empty($ts['active']) ? 'active' : '' ?>">
                    <div class="empty-skills-view">
                        <div class="ghost-icon-box"><i class="fa-solid fa-face-smile" style="color:#f1f5f9; font-size:60px;"></i></div>
                        <span class="empty-msg">No skills have been assigned to this employee</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
