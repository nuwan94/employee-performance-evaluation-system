<?php

require_once('../common/db_connection.php');
$title = "Department Head Evaluations";
require_once('../common/header.php');
$active_page = 'department-head-evaluation';

$session_empId = $_SESSION['user']['empId'];
$success_message = '';
$error_message = '';

if (isset($_POST['submitDepartmentHeadEvaluation'])) {
    $empId = $_POST['empId'];
    $score = $_POST['score'];
    $comment = $_POST['comment'];
    $year = $_POST['year'];
    $quarter = $_POST['quarter'][1];

    $sql_add_dh_evaluation = "INSERT INTO `department_head_evaluation`(`emp_id`, `department_head_id`, `score`, `year`, `quarter`, `comment`) VALUES ('$empId', '$session_empId', $score, '$year', '$quarter', '$comment') ON DUPLICATE KEY UPDATE `score` = $score";

    if (mysqli_query($conn, $sql_add_dh_evaluation)) {
        $success_message = 'Self evaluation added successfully.';
        $sql_performance_evaluation = "INSERT INTO `performance_evaluation`(`emp_id`, `year`, `quarter`, `dh_score`, `updated_at`) VALUES ('$empId', '$year', '$quarter', $score, now()) ON DUPLICATE KEY UPDATE `dh_score` = $score, `updated_at`=now()";
        mysqli_query($conn, $sql_performance_evaluation);
    } else {
        $error_message = $conn->error;
    }
}

// Get existing details
$sql_get_employee_details = mysqli_query($conn, "SELECT * FROM `employee` WHERE `emp_id`='$session_empId'");
$employee_details_result = mysqli_fetch_assoc($sql_get_employee_details);

// Get remaining performance scores
$dept = $_SESSION['user']['department'];
$sql_get_performance_evaluations = mysqli_query($conn, "SELECT `P`.*, `E`.`name_with_initials`, `E`.`department`, `E`.`epf_no` FROM `performance_evaluation` AS `P`, `employee` AS `E` WHERE `P`.`emp_id` = `E`.`emp_id` AND `P`.`dh_score` IS NULL AND `E`.`department`=$dept");
$performance_evaluations = array();
while ($row =  mysqli_fetch_assoc($sql_get_performance_evaluations)) {
    $performance_evaluations[] = $row;
}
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
                        <h5 class="mb-0">Department Head Evaluation</h5>
                    </div>
                    <div class="card-body">
                        <form id="dhEvaluation" action="" method="POST" onsubmit="return confirm('Confirm your self-evaluation submission?');">
                            <div class="form-row mb-4">
                                <label for="employeeSelect">Select Evaluation</label>
                                <select id="employeeSelect" class="form-control" name="employeeSelect">
                                    <option></option>
                                    <?php

                                    foreach ($performance_evaluations as $i => $v) {
                                        echo '<option value="' . $i . '" data-params="' . htmlspecialchars(json_encode($v)) . '">' . $v['emp_id'] . ' - ' . $v['name_with_initials'] . ' - ' . $v['year'] . '/Q' . $v['quarter'] . '</option>';
                                    }

                                    ?>
                                </select>
                            </div>
                            <hr>
                            <div class="table-responsive table-borderless">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>Name</td>
                                            <td><input class="form-control" name="name" type="text" readonly="" value="">
                                            </td>
                                            <td>Employee ID</td>
                                            <td><input class="form-control" name="empId" type="text" readonly="" value=""></td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td><input class="form-control" name="department" type="text" readonly="" value="">
                                            </td>
                                            <td>EPF Number</td>
                                            <td><input class="form-control" name="epfNo" type="text" readonly="" value=""></td>
                                        </tr>
                                        <tr>
                                            <td>Year</td>
                                            <td>
                                                <input class="form-control" name="year" type="text" readonly required>
                                            </td>
                                            <td>Quarter</td>
                                            <td>
                                                <input class="form-control" name="quarter" type="text" readonly required>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive table-borderless" id="evalQuestions">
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
                            <div class="form-group mt-3">
                                <label>Score of the Department Head</label>
                                <input class="form-control" id="score" name="score" min="0" max="100" type="number" readonly required>
                            </div>

                            <div class="form-group mt-3">
                                <label>Comments</label>
                                <textarea class="form-control" rows="4" name="comment" required></textarea>
                            </div>

                            <div class="form-row" style="margin: 20px 0;margin-top: 50px;">
                                <div class="col">
                                    <button class="btn btn-info btn-block" type="button" onclick="resetForm()" style="height: 50px;">Reset</button>
                                </div>
                                <div class="col">
                                    <button class="btn btn-primary btn-block" type="button" style="height: 50px;" onclick="calcScore()">Calculate</button>
                                </div>
                                <div class="col">
                                    <button class="btn btn-success btn-block" type="submit" name="submitDepartmentHeadEvaluation" style="height: 50px;">Proceed</button>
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
    require_once('../common/footer.php');
    ?>
    <script>
        var dept_list = <?php echo json_encode($meta_departments) ?>;
        var d = {};
        $("#evalQuestions input:radio").on("change", function() {
            d[this.name] = this.value;
        });


        $('#employeeSelect').on('change', function() {
            var o = $(this).find(':selected').data('params');
            resetForm();
            if (o) {
                fillForm(o);
            }
        });

        function fillForm(o) {
            $('input[name="name"]').val(o.name_with_initials);
            $('input[name="empId"]').val(o.emp_id);
            $('input[name="epfNo"]').val(o.epf_no);
            $('input[name="department"]').val(dept_list[o.department - 1].name);
            $('input[name="quarter"]').val('Q' + o.quarter);
            $('input[name="year"]').val(o.year);
        }

        function resetForm() {
            $('form#dhEvaluation').trigger("reset");
            d = {}
        }

        function calcScore() {
            var sum = 0;
            for (var i in d) {
                sum += parseFloat(d[i]);
            }
            var score = sum * 2;
            $('#score').val(score);
        }
    </script>
</body>

</html>