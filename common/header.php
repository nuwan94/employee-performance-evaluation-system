<?php

session_start();
$appName = "Employee Performance Evaluation System";
$appVersion = "1.0.0";

if (isset($_SESSION['user'])) {
    $current_emp_id = $_SESSION['user']['empId'];
    $current_emp_role = $_SESSION['user']['role'];
}

require('/xampp/htdocs/common/meta.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title><?php echo $title ?> - Employee Performance Evaluation System</title>
    <link rel="icon" href="/assets/img/logo.jpg">
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/fonts/font-awesome.min.css">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/daterangepicker.css">
    <link rel="stylesheet" href="/assets/css/lightpick.min.css">
    <link rel="stylesheet" href="/assets/css/aos.css">
    <link rel='stylesheet' href='/assets/css/fullcalendar.min.css'>
    <link rel="stylesheet" href="/assets/css/multi-select.css">
</head>