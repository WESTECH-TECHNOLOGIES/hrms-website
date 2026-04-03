<?php

declare(strict_types=1);

$title = 'HRMS - Reports';
$bodyClass = 'myteam-page myteam-reports-page';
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

// Secondary performance-specific tabs (Active on Reports)
$subNavItems = [
    ['label' => 'KRA Insights', 'url' => 'myteam_performance.php'],
    ['label' => 'Team KRAs', 'url' => 'myteam_kras.php'],
    ['label' => '1:1 Meetings', 'url' => 'myteam_meetings.php'],
    ['label' => 'Feedback', 'url' => 'myteam_feedback.php'],
    ['label' => 'PIP', 'url' => 'myteam_pip.php'],
    ['label' => 'Reviews', 'url' => 'myteam_reviews.php'],
    ['label' => 'Skills', 'url' => 'myteam_skills.php'],
    ['label' => 'Reports', 'url' => 'myteam_reports.php', 'active' => true],
];

// Sidebar Categories
$categories = [
    ['label' => 'Reports Home', 'active' => false],
    ['label' => 'Review Reports', 'active' => true],
    ['label' => '1:1 Meeting Reports', 'active' => false],
    ['label' => 'Feedback Reports', 'active' => false],
    ['label' => 'Objectives', 'active' => false],
    ['label' => 'Skill Reports', 'active' => false],
];

// Demo Reports List
$reports = [
    ['title' => 'Assignment of Performance Bands to Employees', 'desc' => 'Assignment of performance bands to employees in a review cycle.'],
    ['title' => 'Competency Matrix Based on Performance Review Ratings', 'desc' => 'Competency matrix based on performance review ratings.'],
    ['title' => 'Competency Rating Report', 'desc' => 'Competency rating report.'],
    ['title' => 'Core Value Matrix Based on Performance Reviews', 'desc' => 'Core value matrix based on performance reviews.'],
    ['title' => 'Core Values Rating Report', 'desc' => 'Core values rating report.'],
    ['title' => 'Distribution of Employees in Performance Bands', 'desc' => 'Distribution of employees in performance bands.'],
    ['title' => 'Employee distribution by competencies for a given rating window', 'desc' => 'This report shows how employees are distributed across various competencies within a specified rating window.'],
    ['title' => 'Employee distribution by ratings for specified competencies', 'desc' => 'This report provides a distribution of employees based on their ratings for specified competencies.'],
    ['title' => 'Employee Review Rating Report', 'desc' => 'Employee review ratings.'],
    ['title' => 'Employee Review Ratings Over Multiple Review Instances', 'desc' => 'Employee review ratings over multiple review instances.'],
    ['title' => 'Employee Review Status Info Report', 'desc' => 'Timesheet status of team for the selected duration.'],
    ['title' => 'Employee trends for a given competency', 'desc' => 'This report analyzes trends in employee performance for a specific competency over time.'],
    ['title' => 'Employee trends of competencies for a given rating window', 'desc' => 'This report tracks trends in employee competencies within a defined rating window.'],
    ['title' => 'Goals Rating Report', 'desc' => 'Rating report for team goals.'],
];

ob_start();
?>
<style>
    .rep-main-grid {
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 20px;
    }

    /* Sidebar Navigation */
    .rep-sidebar {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
    }
    .sidebar-lbl-cats {
        padding: 14px 18px;
        font-size: 11px;
        font-weight: 800;
        color: #334155;
        border-bottom: 1px solid #f1f5f8;
    }
    .cat-list { list-style: none; padding: 10px 0; }
    .cat-item {
        padding: 10px 18px;
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cat-item:hover { background: #fbfbfc; color: #1e293b; }
    .cat-item.active { background: #f3f1fa; color: #5d58a8; font-weight: 700; border-right: 3px solid #6b55bc; }
    
    .cat-scheduled { border-top: 1px solid #f1f5f8; margin-top: 10px; padding-top: 15px; }

    /* Main Dashboard */
    .rep-dashboard {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 6px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 600px;
    }
    
    .rep-dash-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .rep-dash-title { font-size: 14px; font-weight: 800; color: #1e293b; }
    
    .rep-search-box { position: relative; width: 260px; }
    .rep-search-input {
        width: 100%;
        height: 34px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 0 12px 0 36px;
        font-size: 11px;
        background: #fcfdfe;
    }
    .search-mag-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; }

    /* Scrollable Grid of Cards */
    .rep-content-scroll { padding: 20px; height: 600px; overflow-y: auto; }
    .rep-grid-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .report-card {
        background: #fff;
        border: 1px solid #edf2f7;
        border-radius: 6px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .report-card:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-color: #d1d5db; }
    
    .card-txt { flex: 1; padding-right: 15px; }
    .report-name { font-size: 12px; font-weight: 700; color: #1e293b; display: block; margin-bottom: 6px; line-height: 1.4; }
    .report-desc { font-size: 10px; color: #94a3b8; line-height: 1.5; }
    
    .card-opt { font-size: 14px; color: #cbd5e1; cursor: pointer; padding: 4px; }
    .card-opt:hover { color: #94a3b8; }
</style>

<div class="rep-main-grid">
    <!-- Categories Navigation -->
    <aside class="rep-sidebar">
        <div class="sidebar-lbl-cats">Categories</div>
        <div class="cat-list">
            <?php foreach ($categories as $cat): ?>
                <div class="cat-item <?= !empty($cat['active']) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['label']) ?>
                </div>
            <?php endforeach; ?>
            <div class="cat-item cat-scheduled"><i class="fa-solid fa-calendar-alt"></i> Scheduled reports</div>
        </div>
    </aside>

    <!-- Main Reports Hub -->
    <main class="rep-dashboard">
        <header class="rep-dash-header">
            <h2 class="rep-dash-title">Review Reports</h2>
            <div class="rep-search-box">
                <i class="fa-solid fa-magnifying-glass search-mag-icon"></i>
                <input type="text" class="rep-search-input" placeholder="Search in Review Reports">
            </div>
        </header>

        <div class="rep-content-scroll">
            <div class="rep-grid-layout">
                <?php foreach ($reports as $rep): ?>
                    <div class="report-card">
                        <div class="card-txt">
                            <span class="report-name"><?= htmlspecialchars($rep['title']) ?></span>
                            <span class="report-desc"><?= htmlspecialchars($rep['desc']) ?></span>
                        </div>
                        <div class="card-opt"><i class="fa-solid fa-ellipsis-vertical"></i></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</div>

<?php
$pageContent = ob_get_clean();
include __DIR__ . '/includes/myteam-shell.php';
?>
