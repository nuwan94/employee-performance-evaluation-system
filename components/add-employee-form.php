<?php

require_once('../common/db_connection.php');

// Get auto increment employee ID

$sql_get_next_id = mysqli_query($conn, "SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'login' AND table_schema = 'epes'");
$next_id_result = mysqli_fetch_assoc($sql_get_next_id);
$next_id = $next_id_result['AUTO_INCREMENT'];


// Add New Employee
if (isset($_POST['addNewEmployee'])) {

    // Creating variables from POST request data
    $id = mysqli_real_escape_string($conn, $_POST['empId']);
    $first = mysqli_real_escape_string($conn, $_POST['firstName']);
    $last = mysqli_real_escape_string($conn, $_POST['lastName']);
    $initials = mysqli_real_escape_string($conn, $_POST['initials']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $tele = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $job = mysqli_real_escape_string($conn, $_POST['jobTitle']);
    $epf = mysqli_real_escape_string($conn, $_POST['epfNo']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $add_login = "INSERT INTO `login`(`emp_id`, `password`, `role`) VALUES ('$id', '$password', $role)"; // add new login query

    if (mysqli_query($conn, $add_login)) {

        $add_query = "INSERT INTO `employee`(`emp_id`, `first_name`, `last_name`, `name_with_initials`, `contact_no`, `email`, `address`, `department`, `job_title`, `epf_no`) VALUES ('$id', '$first', '$last', '$initials', '$tele', '$email', '$address', $department, '$job', '$epf')"; // add new employee query

        if ($role == 2) {
            $update_dept = "UPDATE `department` SET `head`='$id' WHERE `no`=$dept";
        }

        if (mysqli_query($conn, $add_query)) {
            header('location: ' . $_SERVER['HTTP_REFERER']);
        }
    } else {
        $error = $conn->error;
    }
}

?>

<form action="/components/add-employee-form.php" method="POST">
    <div class="modal fade" role="dialog" tabindex="-1" id="modal-add-emp" data-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Employee</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="col">
                            <label class="mt-3">Employee ID</label>
                            <input class="form-control" type="text" name="empId" readonly required value="EMP-<?php echo $next_id ?>">
                            <label class="mt-3">First Name</label>
                            <input class="form-control" type="text" name="firstName" required>
                            <label class="mt-3">Last Name</label>
                            <input class="form-control" type="text" name="lastName" required>
                            <label class="mt-3">Name with Initials</label>
                            <input class="form-control" type="text" name="initials" required>
                            <label class="mt-3">Address</label>
                            <textarea class="form-control" style="min-height: 210px" name="address" required></textarea>
                        </div>
                        <div class="col">
                            <label class="mt-3">Email</label>
                            <input class="form-control" type="email" name="email" required>
                            <label class="mt-3">Contact Number</label>
                            <input class="form-control" type="tel" name="contact" required>
                            <label class="mt-3">Role</label>
                            <select class="custom-select" name="role" required>
                                <option></option>
                                <option value="1">Employee</option>
                                <option value="2">Department Head</option>
                                <option value="3">HR Manager</option>
                                <option value="4">Top Management</option>
                            </select>
                            <label class="mt-3">Department</label>
                            <select class="custom-select" name="department" required>
                                <option></option>
                                <?php
                                foreach ($meta_departments as $d) {
                                    echo '<option value="' . $d['no'] . '">' . $d['name'] . '</option>';
                                }
                                ?>
                            </select>
                            <label class="mt-3">Job Title</label>
                            <input class="form-control" type="text" name="jobTitle" required>
                            <label class="mt-3">EPF No.</label>
                            <input class="form-control" type="text" name="epfNo" required>
                            <label class="mt-3">Password</label>
                            <input id="password" class="form-control" type="password" name="password">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col"><button class="btn btn-light w-100" style="height: 50px;" type="button" data-dismiss="modal">Close</button></div>
                    <div class="col"><button class="btn btn-success w-100" style="height: 50px;" name="addNewEmployee" type="submit">Confirm</button></div>
                </div>
            </div>
        </div>
    </div>
</form>