<div class="col-3" style="padding: 15px;">
    <div class="list-group">
        <a class="list-group-item list-group-item-action <?= ($active_page == 'home') ? "active" : "" ?>" href="./home.php">
            <em class="fa fa-fw fa-home mr-2"></em> Home</a>
        <a class="list-group-item list-group-item-action <?= ($active_page == 'calendar') ? "active" : "" ?>" href="./calendar.php">
            <em class="fa fa-fw fa-calendar mr-2"></em> Calendar</a>
        <a class="list-group-item list-group-item-action <?= ($active_page == 'career-details') ? "active" : "" ?>" href="./career-details.php">
            <em class="fa fa-fw fa-briefcase mr-2"></em> Career Details</a>
        <a class="list-group-item list-group-item-action <?= ($active_page == 'self-evaluation') ? "active" : "" ?>" href="./self-evaluation.php">
            <em class="fa fa-fw fa-question-circle mr-2"></em> Self Evaluation</a>
        <a class="list-group-item list-group-item-action <?= ($active_page == 'performance-comparison') ? "active" : "" ?>" href="./performance-comparison.php">
            <em class="fa fa-fw fa-line-chart mr-2"></em> Performance Comparison</a>
    </div>
</div>