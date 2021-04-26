<?php
require_once('../common/db_connection.php');
session_start();
$current_emp_id = $_SESSION['user']['empId'];
$current_emp_role = $_SESSION['user']['role'];

// Resign

if (isset($_POST['submitResignation'])) {

    $reason = mysqli_real_escape_string($conn, $_POST['resignReason']);
    $comment = mysqli_real_escape_string($conn, $_POST['resignComment']);

    $sql_insert_resignation = "INSERT INTO `resignation`(`emp_id`, `reason`, `comment`) VALUES ('$current_emp_id', '$reason', '$comment')";
    $sql_update_login = "UPDATE `login` SET `enabled`=0 WHERE `emp_id`='$current_emp_id'";

    if ($conn->query($sql_insert_resignation) === TRUE) {
        $conn->query($sql_update_login);
        session_destroy();
        header('location:/');
        exit;
    } else {
        echo $conn->error;
    }
}
