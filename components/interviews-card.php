<div class="card" style="margin-top: 25px;">
    <div class="card-header">
        <h5 class="mb-0">Upcoming Interviews</h5>
    </div>
    <div class="card-body">
        <?php

        // If employee view this page
        $sql_get_interviews_emp = mysqli_query($conn, "SELECT `I`.*, `P`.* FROM `employee` AS `E`, `performance_evaluation` AS `P`, `performance_interview` AS `I` WHERE `P`.`interview_id`=`I`.`interview_id` AND `E`.`emp_id` = `P`.`emp_id` and `P`.`emp_id`='$current_emp_id' AND `I`.`interview_date`> (now() - INTERVAL 10 MINUTE)");

        while ($row = mysqli_fetch_assoc($sql_get_interviews_emp)) {
        ?>
            <div class="card mb-3">
                <div class="card-body">
                    <small class="text-secondary float-right"><?php echo $row['interview_id'] ?></small>
                    <h4 class="card-title">Performance Interview for <?php echo $row['year'] . ' - Q' . $row['quarter'] ?>
                    </h4>
                    <ul class="list-unstyled text-info">
                        <li><em class="fa fa-clock-o"></em>
                            <?php echo date("M d, Y h:i A", strtotime($row['interview_date'])) ?>
                        </li>
                    </ul>
                    <a class="btn btn-dark btn-sm float-right" href="/interview.php?id=<?php echo $row['interview_id'] ?>" target="_blank">View Meeting</a>
                </div>
            </div>
            <?php
        }

        // If evaluator view this page
        $sql_get_interviews_eval = mysqli_query($conn, "SELECT * FROM `performance_evaluation` AS `P`, `performance_interview` AS `I` WHERE `P`.`interview_id`=`I`.`interview_id` AND `I`.`interview_date`> (now() - INTERVAL 10 MINUTE)");
        $eval_interview_count = 0;
        while ($row = mysqli_fetch_assoc($sql_get_interviews_eval)) {
            $json_eval = json_decode($row['evaluators']);
            if (in_array($current_emp_id, $json_eval)) {
                $eval_interview_count += 1;
            ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <small class="text-secondary float-right"><?php echo $row['interview_id'] ?></small>
                        <h4 class="card-title">Performance Interview for <?php echo $row['year'] . ' - Q' . $row['quarter'] ?>
                        </h4>
                        <ul class="list-unstyled text-info">
                            <li><em class="fa fa-clock-o"></em>
                                <?php
                                $interview_date = date("M d, Y h:i A", strtotime($row['interview_date']));
                                echo $interview_date;
                                echo (date("M d, Y h:i A") >= $interview_date) ? '<div class="badge badge-success ml-3">Happening Now</div>' : '';
                                ?>
                            </li>
                        </ul>
                        <a class="btn btn-dark btn-sm float-right" href="/interview.php?id=<?php echo $row['interview_id'] ?>" target="_blank">View Meeting</a>
                    </div>
                </div>
            <?php
            }
        }

        if ((mysqli_num_rows($sql_get_interviews_emp) === 0) && ($eval_interview_count === 0)) {
            ?>
            <div class="alert alert-info" role="alert">
                You don't have any interviews scheduled.
            </div>
        <?php
        }
        ?>
    </div>
</div>