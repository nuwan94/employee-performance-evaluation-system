<?php

$success_message = '';
$error_message = '';

// Update settings
if (isset($_POST['updateSetting'])) {

    $empId = mysqli_real_escape_string($conn, $_POST['empId']);
    $initialName = mysqli_real_escape_string($conn, $_POST['initialName']);
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contactNo = mysqli_real_escape_string($conn, $_POST['contactNo']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql_update_employee_settings = "UPDATE `employee` SET `first_name`='$firstName', `last_name`='$lastName', `name_with_initials`='$initialName', `dob`= '$dob', `contact_no`='$contactNo',`email`='$email', `address`='$address' WHERE `emp_id`='$empId'";

    if (mysqli_query($conn, $sql_update_employee_settings)) {
        $success_message = 'Settings updated successfully.';
    } else {
        $error_message = $conn->error;
    }
}


if (isset($_POST['updatePassword'])) {
    $oldPassword = mysqli_real_escape_string($conn, $_POST['oldPassword']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    if ($oldPassword != $_SESSION['user']['password']) {
        $error_message = 'Old password is wrong.';
    } elseif ($oldPassword == $newPassword) {
        $error_message = 'New password cannot be same as old password.';
    } else {
        if ($newPassword != $confirmPassword) {
            $error_message = 'New passwords mismatch.';
        } else {
            $sql_update_password = "UPDATE `login` SET `password`='$newPassword' WHERE `emp_id`='$session_empId'";
            if (mysqli_query($conn, $sql_update_password)) {
                $success_message = 'Password changed successfully.';
                $_SESSION['user']['password'] = $newPassword;
            } else {
                $error_message = $conn->error;
            }
        }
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

<div class="card">

    <div class="card-header">
        <h5 class="mb-0">Settings</h5>
    </div>
    <div class="card-body">

        <ul class="nav nav-tabs nav-justified" role="tablist" data-save-tabs="lecturer-profile">
            <li class="nav-item" role="presentation">
                <a class="nav-link text-dark active" role="tab" data-toggle="tab" href="#tab-1">Profile Details</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link text-dark" role="tab" data-toggle="tab" href="#tab-2">Login Settings
                </a>
            </li>
        </ul>
        <div class="tab-content p-2 border">
            <div class="tab-pane fade show active" role="tabpanel" id="tab-1">
                <form action="" method="POST" onsubmit="return confirm('Confirm update your settings?');">
                    <div class="form-row">
                        <div class="col">
                            <div class="table-borderless">
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td>Employee ID</td>
                                            <td><input class="form-control" type="text" name="empId" value="<?php echo $employee_details_result['emp_id'] ?>" readonly></td>
                                        </tr>
                                        <tr>
                                            <td>Name with Initials</td>
                                            <td><input class="form-control" type="text" name="initialName" value="<?php echo $employee_details_result['name_with_initials'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>First Name</td>
                                            <td><input class="form-control" type="text" name="firstName" value="<?php echo $employee_details_result['first_name'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Last Name</td>
                                            <td><input class="form-control" type="text" name="lastName" value="<?php echo $employee_details_result['last_name'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Date of Birth</td>
                                            <td><input class="form-control" type="date" name="dob" value="<?php echo $employee_details_result['dob'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Address</td>
                                            <td><textarea class="form-control" type="text" name="address" rows="3"><?php echo $employee_details_result['address'] ?></textarea></td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td>
                                                <select class="custom-select" name="department" disabled>
                                                    <?php
                                                    foreach ($meta_departments as $d) {
                                                        echo '<option ' . (($employee_details_result["department"] == $d["no"]) ? "selected" : "") . ' value="' . $d['no'] . '">' . $d['name'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Contact Number</td>
                                            <td><input class="form-control" type="tel" name="contactNo" value="<?php echo $employee_details_result['contact_no'] ?>" pattern="[0-9]{10}" oninvalid="this.setCustomValidity('Please enter contact number with 10 digits.')" oninput="setCustomValidity('')"></td>
                                        </tr>
                                        <tr>
                                            <td>Email</td>
                                            <td><input class="form-control" type="email" name="email" value="<?php echo $employee_details_result['email'] ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>EPF Number</td>
                                            <td><input class="form-control" type="text" name="epfNo" value="<?php echo $employee_details_result['epf_no'] ?>" readonly></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-row" style="margin: 10px 0;">
                                <div class="col"><button class="btn btn-info btn-block" style="height: 50px;" type="reset">Reset</button></div>
                                <div class="col"><button class="btn btn-success btn-block" style="height: 50px;" name="updateSetting" type="submit">Update</button></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade show" role="tabpanel" id="tab-2">
                <form action="" method="POST" onsubmit="return confirm('Confirm update your password?');">
                    <div class="form-row">
                        <div class="col">
                            <div class="table-borderless">
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td>Old Password</td>
                                            <td><input class="form-control" type="password" name="oldPassword" required></td>
                                        </tr>
                                        <tr>
                                            <td>New Password</td>
                                            <td><input class="form-control" type="password" name="newPassword" required></td>
                                        </tr>
                                        <tr>
                                            <td>Confirm New Password</td>
                                            <td><input class="form-control" type="password" name="confirmPassword" required></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-row" style="margin: 10px 0;">
                                <div class="col"><button class="btn btn-info btn-block" style="height: 50px;" type="reset">Reset</button></div>
                                <div class="col"><button class="btn btn-success btn-block" style="height: 50px;" name="updatePassword" type="submit">Update</button></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>