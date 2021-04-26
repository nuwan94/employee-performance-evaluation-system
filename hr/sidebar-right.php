<?php

if (!isset($session_empId)) {
    $session_empId = $_SESSION['user']['empId'];
}

if (!isset($date_utils_imported)) {
    require_once('../utils/date-utils.php');
}

if (!isset($meta_departments)) {
    
}

$sql_get_employee_details_sidebar = mysqli_query($conn, "SELECT * FROM `employee` WHERE `emp_id`='$session_empId'");
$employee_details_result_sidebar = mysqli_fetch_assoc($sql_get_employee_details_sidebar);

?>
<div class="col-lg-3" style="padding: 15px;">

    <?php
    include_once('../components/resignation-form.php');
    ?>

    <div class="card mb-3">
        <div class="card-body">
            <?php
            echo 'Hello ' . $employee_details_result_sidebar['first_name'] . ' ' . $employee_details_result_sidebar['last_name'] . '!<br><br><h3>' . greeting_msg() . '</h3>';
            ?>
        </div>
    </div>
    <div class="list-group">

        <a class="list-group-item list-group-item-action <?= ($active_page == 'chat') ? "active" : "" ?>"
            href="./chat.php">
            <span><em class="fa fa-fw fa-comments mr-2"></em> Messages</span>
            <!-- <span class="badge badge-success badge-pill">0</span> -->
        </a>
        <a class="list-group-item list-group-item-action  <?= ($active_page == 'settings') ? "active" : "" ?>" href="./settings.php">
            <em class="fa fa-fw fa-cog mr-2"></em> Settings</a>

        <a class="list-group-item list-group-item-action" data-target="#modal-deactivate" data-toggle="modal" href="#">
            <em class="fa fa-fw fa-trash mr-2"></em> Deactivate</a>

        <a class="list-group-item list-group-item-action" href="../logout.php"
            onclick="return confirm('Are you sure?')">
            <em class="fa fa-fw fa-sign-out mr-2"></em> Logout</a>
    </div>

    <div class="mt-3 small text-secondary text-center">
        Need help? See <a href="#">troubleshooting guide</a> or provide specific feedback by reporting an issue to the administrator.
    </div>
</div>