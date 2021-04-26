<?php

require_once('../common/db_connection.php');

// Set new Interview
if (isset($_POST['setInterviewSchedule'])) {

    // Creating variables from POST request data
    $empId = mysqli_real_escape_string($conn, $_POST['empId']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $quarter = mysqli_real_escape_string($conn, $_POST['quarter']);
    $interviewDate = date("Y-m-d H:i:s", strtotime($_POST['date']));
    $meetingLink = mysqli_real_escape_string($conn, $_POST['meetingLink']);
    $evaluators = json_encode($_POST['evaluators']);
    $interviewId = 'V-' . date('Ymd') . time();

    $sql_add_interview = "INSERT INTO `performance_interview`(`interview_id`, `interview_date`, `link`, `evaluators`) VALUES ('$interviewId', '$interviewDate', '$meetingLink', '$evaluators')";

    if (mysqli_query($conn, $sql_add_interview)) {
        $sql_update_evaluation_interview_id = "UPDATE `performance_evaluation` SET `interview_id`='$interviewId' WHERE `emp_id`='$empId' AND `year`=$year AND `quarter`=$quarter";
        if (mysqli_query($conn, $sql_update_evaluation_interview_id)) {
            header('location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            $error = $conn->error;
        }
    } else {
        $error = $conn->error;
    }
    echo $error;
} elseif (isset($_POST['cancelInterviewSchedule'])) {
    $vId = mysqli_real_escape_string($conn, $_POST['interviewId']);
    $sql_delete_interview = "DELETE FROM `performance_interview` WHERE `interview_id`='$vId'";

    if ($conn->query($sql_delete_interview) === TRUE) {
        $sql_delete_eval_interview = "UPDATE `performance_evaluation` SET `interview_id`=NULL WHERE `interview_id`='$vId'";
        mysqli_query($conn, $sql_delete_eval_interview);
        header('location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        echo $conn->error;
    }
} else {

?>


    <form action="/components/interview-schedule-form.php" method="POST">
        <div class="modal fade" role="dialog" tabindex="-1" id="scheduleModal" data-backdrop="static">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Schedule Interview</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="table-responsive table-borderless">
                                    <table class="table table-bordered interviewSchedule">
                                        <tbody>
                                            <tr>
                                                <td>Employee ID</td>
                                                <td><input id="empId" class="form-control" name="empId" type="text" required readonly></td>
                                            </tr>
                                            <tr>
                                                <td>Period</td>
                                                <td>
                                                    <input id="period" class="form-control" name="period" type="text" required readonly>
                                                    <input id="year" class="form-control" name="year" type="hidden">
                                                    <input id="quarter" class="form-control" name="quarter" type="hidden">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Date and Time</td>
                                                <td><input class="form-control" name="date" type="datetime-local" required></td>
                                            </tr>
                                            <tr>
                                                <td>Meeting Link</td>
                                                <td><input class="form-control" type="url" name="meetingLink" required></td>
                                            </tr>
                                            <tr>
                                                <td>Evaluators</td>
                                                <td>
                                                    <select class="form-control" name="evaluators[]" multiple id="emp-select" required>
                                                        <?php
                                                        $sql_get_all_evaluators = "SELECT `E`.* FROM `login` AS `L`, `employee` AS `E` WHERE `L`.`enabled`=1 AND `E`.`emp_id`=`L`.`emp_id`";
                                                        $all_evaluators_query = mysqli_query($conn, $sql_get_all_evaluators);
                                                        $evaluators = array();
                                                        while ($row = mysqli_fetch_assoc($all_evaluators_query)) {
                                                            echo '<option value="' . $row['emp_id'] . '">' . $row['name_with_initials'] . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer row">
                        <div class="col">
                            <button class="btn btn-light btn-block" style="height:50px" type="button" data-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <button class="btn btn-success btn-block" style="height:50px" type="submit" name="setInterviewSchedule">Schedule</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

<?php } ?>