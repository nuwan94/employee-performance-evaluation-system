<?php

require_once('../common/db_connection.php');

session_start();

$current_emp_id = $_SESSION['user']['empId'];
$current_emp_role = $_SESSION['user']['role'];


if (isset($_GET['type']) && $_GET['type'] !== "") {

    header('Content-Type: application/json');

    $type = mysqli_real_escape_string($conn, $_GET["type"]);
    
    if (isset($_GET['from']) && isset($_GET['from'])) {
        $from = mysqli_real_escape_string($conn, $_GET["from"]);;
        $to = mysqli_real_escape_string($conn, $_GET["to"]);;
    }

    switch ($type) {
        case 'employee':
            $emp = mysqli_real_escape_string($conn, $_GET["emp"]);
            $query = "SELECT `year`, `quarter`, `self_score`, `dh_score`, `interview_score`, `final_score` FROM `performance_evaluation` WHERE `emp_id` = '$emp' AND `year` BETWEEN $from AND $to";
            break;
        case 'department':
            $dept = mysqli_real_escape_string($conn, $_GET["dept"]);
            $query = "SELECT `P`.`year`, `P`.`quarter`, AVG(`P`.`final_score`) AS `final_score`  FROM `performance_evaluation` AS `P`, `employee` AS `E` WHERE `P`.`emp_id` = `E`.`emp_id` AND `E`.`department`=$dept AND `P`.`year` BETWEEN $from AND $to GROUP BY `P`.`year`,`P`.`quarter`";
            break;
        case 'company':
            $query = "SELECT `D`.`name`, CONCAT(`P`.`year`,' - Q',`P`.`quarter`) AS `period`, AVG(`P`.`final_score`) as `final_score`  FROM `performance_evaluation` AS `P`, `employee` AS `E`, `department` AS `D` WHERE `P`.`emp_id` = `E`.`emp_id` AND `E`.`department` = `D`.`no` AND `P`.`year` BETWEEN $from AND $to GROUP BY `P`.`year`,`P`.`quarter`, `E`.`department`";
            break;

        default:
            return;
    }

    $data = array();
    $result = mysqli_query($conn, $query);
    while (($row =  mysqli_fetch_assoc($result))) {
        $data[] = $row;
    }

    echo json_encode($data);
}