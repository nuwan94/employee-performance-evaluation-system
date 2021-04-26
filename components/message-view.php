<?php

if (isset($_POST['sendMessage'])) {

    require_once('../common/db_connection.php');
    session_start();
    $current_emp_id = $_SESSION['user']['empId'];

    // Creating variables from POST request data
    $sender = $current_emp_id;
    $receiver = mysqli_real_escape_string($conn, $_POST['receiver']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql_add_message = "INSERT INTO `message`(`sender`, `receiver`, `message`) VALUES ('$sender', '$receiver', '$message')";

    if (mysqli_query($conn, $sql_add_message)) {
        $bits = explode('?', $_SERVER['HTTP_REFERER']);
        $redirect = $bits[0];
        header('location: ' . $redirect . '?id=' . $receiver);
    } else {
        echo $conn->error;
    }
} else {

    include_once('/xampp/htdocs/utils/date-utils.php');

    $emp1 = $current_emp_id;

    if (isset($_GET['id']))
        $emp2 = $_GET['id'];
    else
        $emp2 = ''

?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="chat-container w-100">
                    <div class="float-left position-absolute chat-avatars">
                        <?php
                        $sql_get_dept_employee_list = mysqli_query($conn, "SELECT * FROM `employee` WHERE `emp_id`!='$emp1' AND `emp_id` IN (SELECT `sender` FROM `message` WHERE `receiver`='$emp1') OR `emp_id` IN (SELECT `receiver` FROM `message` WHERE `sender`='$emp1') OR `emp_id`='$emp2'");
                        while ($row = mysqli_fetch_assoc($sql_get_dept_employee_list)) {
                        ?>
                            <a href="?id=<?php echo $row['emp_id'] ?>" class="avatar-container p-2 d-block w-100 mb-2 text-decoration-none <?php echo ($row['emp_id'] == $emp2) ? 'avatar-active pl-3' : '' ?>">
                                <div class="avatar-letter" data-toggle="tooltip" data-placement="right" title="<?php echo $row['name_with_initials']  ?>">
                                    <?php echo $row['first_name'][0] . $row['last_name'][0] ?>
                                </div>
                            </a>
                        <?php } ?>
                        <a data-toggle="modal" data-target="#exampleModal" class="avatar-container p-3 d-block w-100 mb-2 text-decoration-none click" href="#">
                            <div class="avatar-letter bg-secondary" data-toggle="tooltip" data-placement="right" title="Start New Chat">
                                <em class="fa fa-plus-circle"></em>
                            </div>
                        </a>

                        <form action="/components/message-view.php" method="POST">
                            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6>Start New Chat</h6>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="" for="receiver">To</label>
                                            <select class="form-control" name="receiver" required>
                                                <option></option>
                                                <?php
                                                $sql_get_all_employee_list = mysqli_query($conn, "SELECT * FROM `employee` WHERE `emp_id`!='$emp1'");
                                                while ($all_emp_row = mysqli_fetch_assoc($sql_get_all_employee_list)) {
                                                    echo '<option value="' . $all_emp_row['emp_id'] . '">' . $all_emp_row['emp_id'] . ' - ' . $all_emp_row['name_with_initials'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                            <label class="mt-3" for="message">Message</label>
                                            <textarea class="form-control" name="message" placeholder="Enter Message..." rows="5" required></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success" name="sendMessage">
                                                <em class="fa fa-send mr-2"></em> Send</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <ul class="chat" id="chat">


                        <?php

                        if (isset($emp2)) {

                            $sql_get_message_list = mysqli_query($conn, "SELECT * FROM `message` WHERE (`receiver`='$emp1' AND `sender`='$emp2') OR (`sender`='$emp1' AND `receiver`='$emp2') ORDER BY `date` ASC");

                            while ($row = mysqli_fetch_assoc($sql_get_message_list)) {
                        ?>

                                <li class="shadow-sm rounded-lg p-3 clearfix border <?php echo ($current_emp_id == $row['sender']) ? 'border-success ml-5' : 'border-info mr-5' ?>">
                                    <div class="chat-body clearfix">
                                        <div class="header">
                                            <small class="pull-right text-muted" data-toggle="tooltip" data-placement="bottom" title="<?php echo $row['date'] ?>"><em class="fa fa-clock-o"></em> <?php echo time_elapsed_string($row['date']) ?></small>

                                            <?php if ($current_emp_id == $row['sender']) { ?>
                                                <strong class="primary-font">You</strong>
                                            <?php } else { ?>
                                                <strong class="primary-font">
                                                    <?php
                                                    $sender_id = $row['sender'];
                                                    $sql_get_sender_name = mysqli_query($conn, "SELECT `name_with_initials` FROM `employee` WHERE `emp_id`='$sender_id'");
                                                    $s_row = mysqli_fetch_assoc($sql_get_sender_name);
                                                    echo $s_row['name_with_initials'];
                                                    ?></strong>
                                            <?php } ?>
                                        </div>
                                        <p class="text-dark">
                                            <?php echo $row['message'] ?>
                                        </p>
                                    </div>
                                </li>

                        <?php
                            }
                        }
                        ?>

                    </ul>
                    <form action="/components/message-view.php" method="POST">
                        <div class="input-group mt-3 shadow-sm rounded-bottom p-3">
                            <input type="hidden" name="receiver" value="<?php echo  $emp2 ?>">
                            <input type="text" name="message" class="form-control rounded" placeholder="Enter Message" style="height: 50px;" required>
                            <div class="input-group-append">
                                <button class="btn btn-success" type="submit" name="sendMessage" <?php echo ($emp2 == '') ? 'disabled' : '' ?>>
                                    <em class="fa fa-send mr-2"></em>
                                    Send</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
<?php } ?>