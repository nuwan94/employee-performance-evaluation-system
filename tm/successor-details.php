<?php

require_once('../common/db_connection.php');
$title = "Successor Details";
require_once('../common/header.php');
require_once('../utils/date-utils.php');
$active_page = 'successor-details';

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
                        <h5 class="mb-0">Successor Details</h5>
                    </div>
                    <div class="card-body text-center">
                        <a class="btn btn-info mb-3 pull-right" href="./print/successors.php" target="_blank"><em class="fa fa-print"></em> Print</a>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Joined</th>
                                        <th>Average Score</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $dept = $_SESSION['user']['department'];
                                    $sql_get_employees_details = mysqli_query($conn, "SELECT `E`.*, AVG(`P`.`final_score`) AS `avg` FROM `employee` AS `E`, `performance_evaluation` AS `P` WHERE `E`.`department`!=0 AND `E`.`emp_id` = `P`.`emp_id` GROUP BY `P`.`emp_id`");
                                    $no_of_employees = mysqli_num_rows($sql_get_employees_details);

                                    while ($row = mysqli_fetch_assoc($sql_get_employees_details)) {
                                        if ($current_emp_id != $row['emp_id']) {
                                            echo '<tr>';
                                            echo '<td>' . $row['emp_id'] . '</td>';
                                            echo '<td>' . $row['name_with_initials'] . '</td>';
                                            echo '<td>' . time_elapsed_string($row['date_joined']) . '</td>';
                                            echo '<td>' . number_format($row['avg'], 2) . ' %' . '</td>';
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