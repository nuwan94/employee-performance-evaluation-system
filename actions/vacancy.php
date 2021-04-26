<?php
require_once('../common/db_connection.php');
session_start();

$current_emp_id = $_SESSION['user']['empId'];
$current_emp_role = $_SESSION['user']['role'];

if (isset($_POST['applyVacancy'])) {

    $vid = mysqli_real_escape_string($conn, $_POST['vid']);

    $sql_insert_application = "INSERT INTO `applicants`(`emp_id`, `vacancy_id`) VALUES ('$current_emp_id','$vid')";

    $conn->query($sql_insert_application);
    header('location: ' . $_SERVER['HTTP_REFERER']);
}


// Confirm applicant to promote
if (isset($_GET['vid']) && isset($_GET['eid']) && isset($_GET['type'])) {

    $vid = mysqli_real_escape_string($conn, $_GET['vid']);
    $eid = mysqli_real_escape_string($conn, $_GET['eid']);
    $type = $_GET['type'];

    switch ($type) {
        case 'accept':
            // Set all rejected
            $sql_reject_all = "UPDATE `applicants` SET `applicant_status`=-1 WHERE `vacancy_id`='$vid'";
            // Set chosen one accepted
            $sql_accept_one = "UPDATE `applicants` SET `applicant_status`=1 WHERE `vacancy_id`='$vid' AND `emp_id`='$eid'";
            // Set vacancy filled
            $sql_fulfilled = "UPDATE `announcement` SET `vacancy_status`=1 WHERE `vacancy_id`='$vid'";
            // Set job title
            $sql_update_job = "UPDATE `employee` SET `job_title`=(SELECT `post` FROM `announcement` WHERE `vacancy_id`='$vid') WHERE `emp_id`='$eid'";

            $conn->query($sql_reject_all);
            $conn->query($sql_accept_one);
            $conn->query($sql_fulfilled);
            $conn->query($sql_update_job);
            break;
        case 'reject':
            $sql_reject_one = "UPDATE `applicants` SET `applicant_status`=-1 WHERE `vacancy_id`='$vid' AND `emp_id`='$eid'";
            $conn->query($sql_reject_one);
            break;
        default:
            break;
    }

    $_SESSION['selected_vid'] = $vid;

    header('location: ' . $_SERVER['HTTP_REFERER']);
}
