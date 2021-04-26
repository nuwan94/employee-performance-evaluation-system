<div class="col-lg-3" style="padding: 15px;">
    <div class="list-group">

        <a class="list-group-item list-group-item-action <?= ($active_page == 'home') ? "active" : "" ?>" href="./">
            <em class="fa fa-fw fa-home mr-2"></em> Home</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'calendar') ? "active" : "" ?>" href="./calendar.php">
            <em class="fa fa-fw fa-calendar mr-2"></em> Calendar</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'employee-details') ? "active" : "" ?>" href="./employee-details.php">
            <em class="fa fa-fw fa-users mr-2"></em> Manage Employees</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'performance-schedule') ? "active" : "" ?>" href="./performance-schedule.php">
            <em class="fa fa-fw fa-calendar-plus-o mr-2"></em> Performance Interview Schedule</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'increment') ? "active" : "" ?>" href="./increment.php">
            <em class="fa fa-fw fa-signal mr-2"></em> Manage Increment</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'improvement-plan') ? "active" : "" ?>" href="./improvement-plan.php">
            <em class="fa fa-fw fa-level-up mr-2"></em> Improvements Plan</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'employee-performance') ? "active" : "" ?>" href="./employee-performance.php">
            <em class="fa fa-fw fa-line-chart mr-2"></em> Employee Performance Details</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'department-performance') ? "active" : "" ?>" href="./department-performance.php">
            <em class="fa fa-fw fa-pie-chart mr-2"></em> Department Performance</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'applications') ? "active" : "" ?>" href="./applications.php">
            <em class="fa fa-fw fa-address-book-o mr-2"></em> Applications</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'events') ? "active" : "" ?>" href="./events.php">
            <em class="fa fa-fw fa-bookmark-o mr-2"></em> Events Manage</a>

        <a class="list-group-item list-group-item-action <?= (strpos($active_page, 'r') === 0) ? "active" : "" ?>" data-toggle="collapse" <?= strpos($active_page, 'report') === 0 ? "" : "href='#collapseExample'" ?>>
            <em class="fa fa-fw fa-print mr-2"></em> Reports <em class="fa fa-fw fa-caret-right mt-1 pull-right"></em></a>

        <div class="list-group rounded-0 ml-3 collapse <?= strpos($active_page, 'r') === 0 ? "show" : "" ?> " id="collapseExample">
            <a href="./report_scores.php" class="list-group-item list-group-item-action <?= ($active_page == 'rScores') ? "active" : "" ?>">
                <em class="fa fa-fw fa-sort-numeric-desc mr-2"></em>
                Final Scores
            </a>
            <a href="./report_increment.php" class="list-group-item list-group-item-action <?= ($active_page == 'rIncrements') ? "active" : "" ?>">
                <em class="fa fa-fw fa-money mr-2"></em>
                Employee Increments
            </a>
            <a href="./report_performance-plan.php" class="list-group-item list-group-item-action <?= ($active_page == 'rPerformance') ? "active" : "" ?>">
                <em class="fa fa-fw fa-rocket mr-2"></em>
                Performance Improvement Plan
            </a>
            <a href="./report_resignation.php" class="list-group-item list-group-item-action <?= ($active_page == 'rResign') ? "active" : "" ?>">
                <em class="fa fa-fw fa-archive mr-2"></em>
                Resignation
            </a>
            <a href="./report_promotion.php" class="list-group-item list-group-item-action <?= ($active_page == 'rPromotions') ? "active" : "" ?>">
                <em class="fa fa-fw fa-user-plus mr-2"></em>
                Promotion Applicants
            </a>
        </div>


    </div>
</div>