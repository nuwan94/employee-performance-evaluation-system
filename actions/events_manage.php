<?php

require_once('../common/db_connection.php');
session_start();
$current_emp_id = $_SESSION['user']['empId'];
$current_emp_role = $_SESSION['user']['role'];

// Add new notice

if (isset($_POST['submitNewAnnouncement'])) {

    $title = mysqli_real_escape_string($conn, $_POST['announcementTitle']);
    $vacancy = mysqli_real_escape_string($conn, $_POST['announcementPost']);
    $deadline = mysqli_real_escape_string($conn, $_POST['announcementDeadline']);
    $description =  $_POST['announcementDescription'];
    $vacancy_id = 'V-' . date('Ymd') . time();

    $sql_insert_new_announcement = "INSERT INTO `announcement`(`vacancy_id`, `title`, `post`, `deadline`, `description`, `created_by`) VALUES ('$vacancy_id', '$title', '$vacancy', '$deadline', '$description', '$current_emp_id')";

    if ($conn->query($sql_insert_new_announcement) === TRUE) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        echo $conn->error;
    }
}

// Remove notice

if (isset($_GET['announcementNo'])) {
    $no = $_GET['announcementNo'];
    $sql_delete_announcement = "DELETE FROM `announcement` WHERE `no`=$no";
    if ($current_emp_role > 2) {
        if ($conn->query($sql_delete_announcement) === TRUE) {
            header('location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        } else {
            echo $conn->error;
        }
    }
}

// Add new news

if (isset($_POST['submitNewNews'])) {

    $title = mysqli_real_escape_string($conn, $_POST['newsTitle']);
    $link = mysqli_real_escape_string($conn, $_POST['newsLink']);
    $description = mysqli_real_escape_string($conn, $_POST['newsDescription']);

    $sql_insert_new_news = "INSERT INTO `news`(`title`, `description`, `created_by`, `external_link`) VALUES ('$title', '$description', '$current_emp_id', '$link')";

    if ($conn->query($sql_insert_new_news) === TRUE) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        echo $conn->error;
    }
}

// Remove news

if (isset($_GET['newsNo'])) {
    $no = $_GET['newsNo'];
    $sql_delete_news =  "DELETE FROM `news` WHERE `no`=$no";
    if ($current_emp_role > 2) {
        if ($conn->query($sql_delete_news) === TRUE) {
            header('location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        } else {
            echo $conn->error;
        }
    }
}
