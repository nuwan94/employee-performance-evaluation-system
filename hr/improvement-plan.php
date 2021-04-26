<?php

require_once('../common/db_connection.php');
$title = "Improvement Plan";
require_once('../common/header.php');
require_once('../utils/date-utils.php');
$active_page = 'improvement-plan';


if (isset($_POST['submitImprovementPlan'])) {

    $empId =  mysqli_real_escape_string($conn, $_POST['empId']);
    $year =  mysqli_real_escape_string($conn, $_POST['year']);
    $quarter =  mysqli_real_escape_string($conn, $_POST['quarter']);
    $areas =  mysqli_real_escape_string($conn, $_POST['areas']);
    $actions =  mysqli_real_escape_string($conn, $_POST['actions']);
    $timeFrame =  mysqli_real_escape_string($conn, $_POST['timeFrame']);
    $progress =  mysqli_real_escape_string($conn, $_POST['progress']);

    $sql_update_improvement_plan = "INSERT INTO `improvement_plan` (`emp_id`, `year`, `quarter`, `areas`, `actions`, `time_frame`, `progress`) VALUES ('$empId', $year, $quarter, '$areas', '$actions', '$timeFrame', '$progress') ON DUPLICATE KEY UPDATE `areas` = '$areas', `actions` = '$actions', `time_frame` = '$timeFrame', `progress` = '$progress'";

    if (mysqli_query($conn, $sql_update_improvement_plan)) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        $error = $conn->error;
        echo $error;
    }

} else {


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
                            <h5 class="mb-0"><strong>Performance Plans</strong></h5>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST">
                                <div class="form-inline justify-content-center">
                                    <label class="mr-2">Employee</label>
                                    <select class="form-control mr-3" name="empId" id="empId" required>
                                        <option></option>
                                        <?php
                                        $dept = $_SESSION['user']['department'];
                                        $sql_get_employees_details = mysqli_query($conn, "SELECT `emp_id`, `name_with_initials` FROM `employee` WHERE`department`!=0");
                                        while ($row = mysqli_fetch_assoc($sql_get_employees_details)) {
                                            echo '<option value="' . $row['emp_id'] . '">' . $row['emp_id'] . ' - ' . $row['name_with_initials'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <label class="mr-2">Year</label>
                                    <?php
                                    echo '<select class="form-control mr-3" name="year" required>' . PHP_EOL;
                                    echo '<option></option>' . PHP_EOL;
                                    for ($i = date("Y") - 4; $i < date("Y") + 1; $i++) {
                                        echo '<option value="' . $i . '">' . $i . '</option>' . PHP_EOL;
                                    }
                                    echo '</select>';
                                    ?>
                                    <label class="mr-2">Quarter</label>
                                    <select class="form-control mr-3" name="quarter" required>
                                        <option></option>
                                        <option value="1">Q1</option>
                                        <option value="2">Q2</option>
                                        <option value="3">Q3</option>
                                        <option value="4">Q4</option>
                                    </select>
                                </div>
                                <hr>
                                <div class="row mt-3">
                                    <div class="col">
                                        <label for="areas">Specific areas to be improved</label>
                                        <textarea class="form-control" name="areas" id="areas" rows="5"></textarea>
                                    </div>
                                    <div class="col">
                                        <label for="actions">Actions to be taken to improve performance</label>
                                        <textarea class="form-control" name="actions" id="actions" rows="5"></textarea>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        <label for="timeFrame">Time frame for improvement</label>
                                        <textarea class="form-control" name="timeFrame" id="timeFrame" rows="5"></textarea>
                                    </div>
                                    <div class="col">
                                        <label for="actions">Progress achieved</label>
                                        <textarea class="form-control" name="progress" id="progress" rows="5"></textarea>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        <button class="btn btn-block btn-info" style="height: 50px;" type="reset">Reset</button>
                                    </div>
                                    <div class="col">
                                        <button class="btn btn-block btn-success" style="height: 50px;" name="submitImprovementPlan" onclick="return confirm('Are you sure?')" type="submit">Submit</button>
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


        </script>
    <?php } ?>
    </body>

    </html>