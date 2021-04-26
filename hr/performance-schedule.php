<?php

require_once('../common/db_connection.php');
$title = "Performance Schedules";
require_once('../common/header.php');
$active_page = 'performance-schedule';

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
                        <h5 class="mb-0">To Be Scheduled</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="margin-bottom: 20px;">
                            <table class="table table-borderless table-hover">
                                <tbody>
                                    <?php
                                    $sql_get_employees_details = mysqli_query($conn, "SELECT `P`.`year`, `P`.`quarter`, `E`.`emp_id`, `E`.`name_with_initials`, `E`.`department` FROM `performance_evaluation` AS `P`, `employee` AS `E` WHERE `P`.`emp_id` = `E`.`emp_id` AND `P`.`interview_id` IS NULL");
                                    while ($row = mysqli_fetch_assoc($sql_get_employees_details)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $row['year'] . ' - Q' . $row['quarter'] ?></td>
                                            <td><?php echo  $row['emp_id'] . ' - ' . $row['name_with_initials'] ?></td>
                                            <td><?php echo $meta_departments[$row['department']]['name'] ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#scheduleModal" onclick="setSchedule('<?php echo $row['year'] . ',' . $row['quarter'] . ',' . $row['emp_id'] ?>')">
                                                    <i class="fa fa-clock-o mr-2"></i> Schedule</button>
                                                <a class="btn btn-sm btn-success" role="button" href="./chat.php?id=<?php echo $row['emp_id'] ?>" target="_blank"><i class="fa fa-comments mr-2">
                                                    </i> Send Message</a>
                                            </td>
                                        </tr>

                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <?php
                            include_once('../components/interview-schedule-form.php');
                            ?>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Scheduled Interviews</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="margin-bottom: 20px;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Department</th>
                                        <th>Date</th>
                                        <th>Link</th>
                                        <th>Evaluators</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql_get_employees_details = mysqli_query($conn, "SELECT `I`.`interview_id`, `I`.`interview_date`, `I`.`link`, `I`.`evaluators`, `E`.`emp_id`, `E`.`name_with_initials`, `E`.`department` FROM `performance_evaluation` AS `P`, `employee` AS `E`, `performance_interview` AS `I` WHERE `P`.`emp_id` = `E`.`emp_id` AND `I`.`interview_id` = `P`.`interview_id` AND `P`.`interview_id` IS NOT NULL AND `I`.`interview_date` > (now() - INTERVAL 10 MINUTE)");
                                    while ($row = mysqli_fetch_assoc($sql_get_employees_details)) {
                                    ?>
                                        <tr>
                                            <td><?php echo  $row['emp_id'] . ' - ' . $row['name_with_initials'] ?></td>
                                            <td><?php echo $meta_departments[$row['department']]['name'] ?></td>
                                            <td><?php echo  date("Y M, d H:i A", strtotime($row['interview_date']))  ?></td>
                                            <td><a href="/interview.php?id=<?php echo $row['interview_id'] ?>" target="_blank">
                                                    <fa class="fa fa-link"></fa>
                                                </a></td>
                                            <td>
                                                <?php
                                                $evaluators_array = implode("','", json_decode($row['evaluators']));
                                                // var_dump($evaluators_array);

                                                $sql_get_evaluators_name = mysqli_query($conn, "SELECT `emp_id`, `name_with_initials` FROM `employee` WHERE `emp_id` IN ('" . $evaluators_array . "')");
                                                while ($e_row = mysqli_fetch_assoc($sql_get_evaluators_name)) {
                                                    echo $e_row['emp_id'] . ' - ' . $e_row['name_with_initials'] . '<br/>';
                                                }

                                                ?>
                                            </td>
                                            <td>
                                            <form action="/components/interview-schedule-form.php" method="POST">
                                                <input type="hidden" name="interviewId" value="<?php echo $row['interview_id'] ?>">
                                                <button class="btn btn-sm btn-primary" name="cancelInterviewSchedule" type="submit">
                                                    <i class="fa fa-close mr-2"></i> Cancel</button>
                                            </form>
                                            </td>
                                        </tr>

                                    <?php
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
    ?>
    <script>
        $('#emp-select').multiSelect();

        function setSchedule(scheduleObj) {
            let [year, quarter, id] = scheduleObj.split(',');
            $('#empId').val(id);
            $('#period').val(year + '-Q' + quarter);
            $('#year').val(year);
            $('#quarter').val(quarter);
            $('#emp-select option[value="' + id + '"]').remove();
            $('#emp-select').multiSelect('refresh');
        }

        $("#scheduleModal").on("hidden.bs.modal", function() {
            location.reload();
        });
    </script>
</body>

</html>