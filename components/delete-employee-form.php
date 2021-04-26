<?php
require_once('../common/db_connection.php');

// Disable Employee
if (isset($_POST['deleteEmployee'])) {

    // Creating variables from POST request data
    $id = mysqli_real_escape_string($conn, $_POST['empId']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $update_login = "UPDATE `login` SET `enabled`=0, `note`='$reason' WHERE `emp_id`='$id'"; // add new login query

    if (mysqli_query($conn, $update_login)) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        $error = $conn->error;
    }
}


$sql_get_all_employees = "SELECT `emp_id` FROM `login` WHERE `enabled`=1";
$all_employee_query = mysqli_query($conn, $sql_get_all_employees);

$ids = array();
while ($row = mysqli_fetch_assoc($all_employee_query)) {
    $ids[] = $row['emp_id'];
}

?>
<form action="/components/delete-employee-form.php" method="POST">

    <div class="modal fade" role="dialog" tabindex="-1" id="modal-remove-emp" data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Remove Current Employee</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <label>Employee ID</label>
                    <div>
                        <input id="empId" class="form-control" type="text" name="empId" list="emp-list" required>
                        <datalist id="emp-list">
                            <?php
                            foreach ($ids as $i => $v) {
                                echo '<option>' . $v . '</option>';
                            }
                            ?>
                        </datalist>
                    </div>
                    <label class="mt-3">Reason</label>
                    <textarea class="form-control" rows="5" name="reason" required></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit" name="deleteEmployee" onclick="return confirm('Confirm delete')">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</form>