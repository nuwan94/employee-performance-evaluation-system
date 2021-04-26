<?php 

// Get Department List
$sql_get_all_departments = "SELECT * FROM `department`";
$department_results = mysqli_query($conn, $sql_get_all_departments);
$meta_departments = array();
while ($row = mysqli_fetch_assoc($department_results)) {
    $meta_departments[] = $row;
}

// Get Roles List
$sql_get_all_roles = "SELECT * FROM `role`";
$roles_results = mysqli_query($conn, $sql_get_all_roles);
$meta_roles = array();
while ($row = mysqli_fetch_assoc($roles_results)) {
    $meta_roles[] = $row;
}

// Meta Details
$meta_education_type = array(1 => 'Certificate', 2 => 'Advanced Certificate', 3 => 'Diploma', 4 => 'Higher Diploma', 5 => 'Bachelors', 6=> 'Bachelors Honours', 7 => 'PG certificate/Diploma', 8 => 'MA/MSc', 9 => 'MPhil, DM', 9 => 'PHD, MD');
$meta_work_experience = array(1 => '1-2 years', 2 => '2-5 years', 3 => '10-20 years', 4 => '5-10 years', 5 => 'Over 20 years');
$meta_eval_factors = ['Productivity', 'Team work', 'Attendance', 'Quality of work', 'Planning and organizing', 'Subject matter expertise', 'Safety and environment', 'Creativity', 'Capacity', 'Leadership'];
