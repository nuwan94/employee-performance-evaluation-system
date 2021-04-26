<div class="col-lg-3" style="padding: 15px;">
    <div class="list-group">

        <a class="list-group-item list-group-item-action <?= ($active_page == 'home') ? "active" : "" ?>" href="./">
            <em class="fa fa-home mr-2"></em> Home</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'calendar') ? "active" : "" ?>" href="./calendar.php">
            <em class="fa fa-calendar mr-2"></em> Calendar</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'employee-details') ? "active" : "" ?>" href="./employee-details.php">
            <em class="fa fa-list mr-2"></em> Employee Details</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'employee-performance') ? "active" : "" ?>" href="./employee-performance.php">
            <em class="fa fa-line-chart mr-2"></em> Employee Performance Details</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'department-performance') ? "active" : "" ?>" href="./department-performance.php">
            <em class="fa fa-pie-chart mr-2"></em> Department Performance</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'applications') ? "active" : "" ?>" href="./applications.php">
            <em class="fa fa-fw fa-address-book-o mr-2"></em> Applications</a>

        <a class="list-group-item list-group-item-action <?= ($active_page == 'successor-details') ? "active" : "" ?>" href="./successor-details.php">
            <em class="fa fa-calendar-plus-o mr-2"></em> Successor Details</a>

    </div>
</div>