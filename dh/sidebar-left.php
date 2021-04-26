<div class="col-lg-3" style="padding: 15px;">
    <div class="list-group">
        <a class="list-group-item list-group-item-action <?= ($active_page == 'home') ? "active" : "" ?>" href="./">
            <em class="fa fa-fw fa-home mr-2"></em> Home</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'calendar') ? "active" : "" ?>" href="./calendar.php">
            <em class="fa fa-fw fa-calendar mr-2"></em> Calendar</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'career-details') ? "active" : "" ?>" href="./career-details.php">
            <em class="fa fa-fw fa-briefcase mr-2"></em> Career Details</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'department-head-evaluation') ? "active" : "" ?>" href="./department-head-evaluation.php">
            <em class="fa fa-fw fa-question-circle mr-2"></em> Department Head Evaluations</a>

            <a class="list-group-item list-group-item-action <?= ($active_page == 'employee-details') ? "active" : "" ?>" href="./employee-details.php">
            <em class="fa fa-fw fa-list mr-2"></em> Employee Details</a>

            <a class="list-group-item list-group-item-action <?= ($active_page == 'employee-performance') ? "active" : "" ?>" href="./employee-performance.php">
            <em class="fa fa-fw fa-line-chart mr-2"></em> Employee Performance Details</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'department-performance') ? "active" : "" ?>" href="./department-performance.php">
            <em class="fa fa-fw fa-bar-chart mr-2"></em> Department Performance</a>
    </div>
</div>