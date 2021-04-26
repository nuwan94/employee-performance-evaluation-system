<?php

require_once('../common/db_connection.php');
$title = "Manage Employees";
require_once('../common/header.php');
require_once('../utils/date-utils.php');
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
            <div class="col-6" style="padding: 15px;">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Employee Details</h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-success" type="button" data-target="#modal-add-emp" data-toggle="modal">
                            <i class="fa fa-plus" style="margin-right: 10px;"></i> Add Employee
                        </button>
                        <button class="btn btn-primary" type="button" style="margin-left: 20px;" data-toggle="modal" data-target="#modal-remove-emp">
                            <i class="fa fa-trash-o" style="margin-right: 10px;"></i> Remove Employee
                        </button>
                        <?php
                        include_once('../components/add-employee-form.php');
                        ?>
                        <?php
                        include_once('../components/delete-employee-form.php');
                        ?>
                        <?php
                        $sql_get_employees_details = mysqli_query($conn, "SELECT `E`.* FROM `employee` AS `E`, `login` AS `L` WHERE `E`.`emp_id`=`L`.`emp_id` AND `E`.`department`!=0 AND `L`.`enabled`=1");
                        $no_of_employees = mysqli_num_rows($sql_get_employees_details);
                        echo '<div class="card my-3"><div class="card-body">
                                    <em class="fa fa-info-circle text-info fa-2x mr-3"></em>
                                    There are <strong>' . str_pad($no_of_employees, 2, '0', STR_PAD_LEFT) . '</strong> employee(s) in the company.
                                    </div></div>';
                        ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Contact No</th>
                                        <th>Job Title</th>
                                        <th>Joined</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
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