<?php

require_once('../common/db_connection.php');

session_start();

$current_emp_id = $_SESSION['user']['empId'];
$current_emp_role = $_SESSION['user']['role'];


if (isset($_GET['id']) && $_GET['id'] !== "") {

    header('Content-Type: application/json');

    $id = mysqli_real_escape_string($conn, $_GET["id"]);
    $query = "SELECT `E`.*, `D`.`name` AS `department` FROM `employee` AS `E`, `department` AS `D` WHERE `E`.`emp_id` = '$id' AND `E`.`department` = `D`.`no`";

    $data = array();
    $result = mysqli_query($conn, $query);
    
    while (($row =  mysqli_fetch_assoc($result))) {
        $data[] = $row;
    }

    echo json_encode($data);
    
}
