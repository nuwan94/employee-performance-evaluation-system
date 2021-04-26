<?php

$success_message = '';
$error_message = '';

// Update career details
if (isset($_POST['updateCareerDetails'])) {

    $educationType = mysqli_real_escape_string($conn, $_POST['educationType']);
    $educationDetails = mysqli_real_escape_string($conn, $_POST['educationDetails']);
    $professionalQualifications = mysqli_real_escape_string($conn, $_POST['professionalQualifications']);
    $workExperience = mysqli_real_escape_string($conn, $_POST['workExperience']);
    $trainingReceived = mysqli_real_escape_string($conn, $_POST['trainingReceived']);


    $sql_update_employee_settings = "UPDATE `employee` SET `education_type`=$educationType, `education_details`='$educationDetails', `professional_qualifications`='$professionalQualifications', `work_experience`=$workExperience, `training_received`= '$trainingReceived' WHERE `emp_id`='$session_empId'";

    if (mysqli_query($conn, $sql_update_employee_settings)) {
        $success_message = 'Career details updated successfully.';
    } else {
        $error_message = $conn->error;
    }
}

// Get existing details
$sql_get_employee_details = mysqli_query($conn, "SELECT * FROM `employee` WHERE `emp_id`='$session_empId'");
$employee_details_result = mysqli_fetch_assoc($sql_get_employee_details);

if ($success_message != '') {
    echo '<div class="alert alert-success" role="alert">' . $success_message . '</div>';
}
if ($error_message != '') {
    echo '<div class="alert alert-danger" role="alert">' . $error_message . '</div>';
}
?>
<form action="" method="POST">

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Education Details</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <?php
                foreach ($meta_education_type as  $k => $v) {
                    echo '<div class="custom-control custom-control-inline custom-radio"><input class="custom-control-input" id="formEduCheck' . $k . '" type="radio" name="educationType"  ' . (($employee_details_result["education_type"] == $k) ? "checked" : "") . ' value="' . $k . '"></input><label class="custom-control-label" for="formEduCheck' . $k . '">' . $v . '</label></div>';
                }
                ?>
            </div>

            <textarea class="form-control" style="width: 100%;" rows="5"
                name="educationDetails"><?php echo $employee_details_result['education_details'] ?></textarea>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">
            <h5 class="mb-0">Work Experience</h5>
        </div>
        <div class="card-body">

            <?php
            foreach ($meta_work_experience as  $k => $v) {
                echo '<div class="custom-control custom-control-inline custom-radio"><input class="custom-control-input" id="formCheck' . $k . '" type="radio" name="workExperience"  ' . (($employee_details_result["work_experience"] == $k) ? "checked" : "") . ' value="' . $k . '"></input><label class="custom-control-label" for="formCheck' . $k . '">' . $v . '</label></div>';
            }
            ?>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">
            <h5 class="mb-0">Professional Qualifications</h5>
        </div>
        <div class="card-body">
            <textarea class="form-control" style="width: 100%;" rows="5"
                name="professionalQualifications"><?php echo $employee_details_result['professional_qualifications'] ?></textarea>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">
            <h5 class="mb-0">Training Received</h5>
        </div>
        <div class="card-body">
            <textarea class="form-control" style="width: 100%;" rows="5"
                name="trainingReceived"><?php echo $employee_details_result['training_received'] ?></textarea>
        </div>
    </div>

    <div class="form-row mt-3">
        <div class="col"><button class="btn btn-info btn-block" type="reset" style="height: 50px;">Reset</button></div>
        <div class="col"><button class="btn btn-success btn-block" type="submit" name="updateCareerDetails"
                style="height: 50px;">Update</button></div>
    </div>

</form>