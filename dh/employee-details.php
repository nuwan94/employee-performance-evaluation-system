<?php

require_once('../common/db_connection.php');
$title = "Employee Details";
require_once('../common/header.php');
require_once('/xampp/htdocs/utils/date-utils.php');
$active_page = 'employee-details';

?>

<body>
    <div class="container-fluid">
        <?php
        require_once('./toolbar.php');
        ?>
        <div class="row">
            <?php
            require_once('./sidebar-left.php');
            ?>
            <div class="col" style="padding: 15px;">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Employee Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact No</th>
                                        <th>Job Title</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $dept = $_SESSION['user']['department'];
                                    $sql_get_employees_details = mysqli_query($conn, "SELECT * FROM `employee` WHERE `department`=$dept AND `emp_id`!='$current_emp_id'");
                                    $no_of_employees = mysqli_num_rows($sql_get_employees_details);
                                    ?>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <em class="fa fa-info-circle text-info fa-2x mr-3"></em>
                                            There are <strong><?php echo str_pad($no_of_employees, 2, '0', STR_PAD_LEFT) ?></strong> employee(s) in the <strong><?php echo $meta_departments[$dept]['name'] ?></strong> department under your supervision.
                                        </div>
                                    </div>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($sql_get_employees_details)) {
                                        if ($current_emp_id != $row['emp_id']) {
                                            echo '<tr>';
                                            echo '<td>' . $row['emp_id'] . '</td>';
                                            echo '<td>' . $row['name_with_initials'] . '</td>';
                                            echo '<td><a class="text-decoration-none" href="tel:' . $row['contact_no'] . '">' . $row['contact_no'] . '</a></td>';
                                            echo '<td>' . $row['job_title'] . '</td>';
                                            echo '<td>' . time_elapsed_string($row['date_joined']) . '</td>';
                                            echo '<td><button class="btn btn-sm btn-light" data-toggle="modal" data-target="#empModal" onclick="setEmployee(\'' . $row['emp_id'] . '\')"><em class="fa fa-eye"></em></button></td>';
                                            echo '</tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            require_once('./sidebar-right.php');
            ?>
        </div>
    </div>
    <?php
    require_once('../common/footer.php');
    include_once('../components/employee-details-modal.php');
    ?>
</body>

</html>