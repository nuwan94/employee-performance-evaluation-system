<?php

require_once('./common/db_connection.php');
$title = "Self Evaluation";
require_once('./common/header.php');
$active_page = 'self-evaluation';


$session_empId = $_SESSION['user']['empId'];
$success_message = '';
$error_message = '';

if (isset($_POST['submitSelfEvaluation'])) {
    $rating_sum = 0;
    for ($i = 1; $i < 11; $i++) {
        $rating_sum += $_POST['r' . $i];
    }
    $score = $rating_sum / 50 * 100;
    $year = $_POST['year'];
    $quarter = $_POST['quarter'];

    $sql_add_self_evaluation = "INSERT INTO `self_evaluation`(`emp_id`, `score`, `year`, `quarter`) VALUES ('$session_empId', $score, '$year', '$quarter') ON DUPLICATE KEY UPDATE `score` = $score";

    if (mysqli_query($conn, $sql_add_self_evaluation)) {
        $success_message = 'Self evaluation added successfully.';
        $sql_add_performance_evaluation = "INSERT INTO `performance_evaluation`(`emp_id`, `year`, `quarter`, `self_score`) VALUES ('$session_empId', '$year', '$quarter', $score) ON DUPLICATE KEY UPDATE `self_score` = $score";
        mysqli_query($conn, $sql_add_performance_evaluation);
    } else {
        $error_message = $conn->error;
    }
}

// Get existing details
$sql_get_employee_details = mysqli_query($conn, "SELECT * FROM `employee` WHERE `emp_id`='$session_empId'");
$employee_details_result = mysqli_fetch_assoc($sql_get_employee_details);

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
                <?php
                if ($success_message != '') {
                    echo '<div class="alert alert-success" role="alert">' . $success_message . '</div>';
                }
                if ($error_message != '') {
                    echo '<div class="alert alert-danger" role="alert">' . $error_message . '</div>';
                }
                ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Self Evaluations</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" onsubmit="return confirm('Confirm your self-evaluation submission?');">
                            <div class="table-responsive table-borderless">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>Name</td>
                                            <td><input class="form-control" type="text" readonly="" value="<?php echo $employee_details_result['name_with_initials'] ?>">
                                            </td>
                                            <td>Employee ID</td>
                                            <td><input class="form-control" type="text" readonly="" value="<?php echo $employee_details_result['emp_id'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td><input class="form-control" type="text" readonly="" value="<?php echo $meta_departments[$employee_details_result['department']]['name'] ?>">
                                            </td>
                                            <td>EPF Number</td>
                                            <td><input class="form-control" type="text" readonly="" value="<?php echo $employee_details_result['epf_no'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Year</td>
                                            <td>
                                                <!-- <input class="form-control" type="year" name="periodStart">
                                                 -->

                                                <?php
                                                echo '<select class="form-control" name="year" required>' . PHP_EOL;
                                                echo '<option></option>' . PHP_EOL;
                                                for ($i = date("Y") - 4; $i < date("Y") + 1; $i++) {
                                                    echo '<option value="' . $i . '">' . $i . '</option>' . PHP_EOL;
                                                }
                                                echo '</select>';
                                                ?>
                                            </td>
                                            <td>Quarter</td>
                                            <td>
                                                <!-- <input class="form-control" type="month" name="periodEnd"> -->
                                                <select class="form-control" name="quarter" required>
                                                    <option></option>
                                                    <option value="1">Q1 (Jan 01 - Mar 31)</option>
                                                    <option value="2">Q2 (Apr 01 - Jun 30)</option>
                                                    <option value="3">Q3 (Jul 01 - Sep 30)</option>
                                                    <option value="4">Q4 (Oct 01 - Dec 31)</option>
                                                </select>

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive table-borderless">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Performance Factor</th>
                                            <th class="text-center" style="width: 105px;">Very Bad</th>
                                            <th class="text-center" style="width: 105px;">Bad</th>
                                            <th class="text-center" style="width: 105px;">Moderate</th>
                                            <th class="text-center" style="width: 105px;">Good</th>
                                            <th class="text-center" style="width: 105px;">Very Good</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($meta_eval_factors as $i => $factor) {
                                            echo '<tr>';
                                            echo '<td>' . ($i + 1) . '</td>';
                                            echo '<td>' . $factor . '</td>';
                                            echo '<td><input type="radio" name="r' . ($i + 1) . '" value="1" required></td>';
                                            echo '<td><input type="radio" name="r' . ($i + 1) . '" value="2" required></td>';
                                            echo '<td><input type="radio" name="r' . ($i + 1) . '" value="3" required></td>';
                                            echo '<td><input type="radio" name="r' . ($i + 1) . '" value="4" required></td>';
                                            echo '<td><input type="radio" name="r' . ($i + 1) . '" value="5" required></td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-row" style="margin: 10px 0;">
                                <div class="col">
                                    <button class="btn btn-info btn-block" style="height: 50px;" type="reset">Reset</button>
                                </div>
                                <div class="col">
                                    <button class="btn btn-success btn-block" style="height: 50px;" type="submit" name="submitSelfEvaluation">Proceed</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <?php
            require_once('./sidebar-right.php');
            ?>
        </div>
    </div>
    <?php
    require_once('./common/footer.php');
    ?>
</body>

</html>