<?php
if (!isset($rel_path)){
    $rel_path = '.';
}

if (!isset($current_emp_role)) {
    session_start();
    $current_emp_id = $_SESSION['user']['empId'];
    $current_emp_role = $_SESSION['user']['role'];
}

require_once($rel_path . './common/db_connection.php');

if (isset($_POST['addNewEvent'])) {

    // Creating variables from POST request data
    $title = mysqli_real_escape_string($conn, $_POST['eventTitle']);
    $desc = mysqli_real_escape_string($conn, $_POST['eventDesc']);
    $creator = mysqli_real_escape_string($conn, $_POST['creator']);
    $date = date("Y-m-d H:i:s", strtotime($_POST['eventDate']));

    $sql_add_calendar_event = "INSERT INTO `event`(`title`, `description`, `date`, `created_by`) VALUES ('$title', '$desc', '$date', '$creator')";

    if (mysqli_query($conn, $sql_add_calendar_event)) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        $error = $conn->error;
        echo $error;
    }
} elseif (isset($_GET['delete'])) {
    
    $no = $_GET['delete'];
    $sql_delete_announcement = "DELETE FROM `event` WHERE `no`=$no";
    if ($current_emp_role > 2) {
        if ($conn->query($sql_delete_announcement) === TRUE) {
            header('location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        } else {
            echo $conn->error;
        }
    }

} else {


?>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Calendar</h5>
        </div>
        <div class="card-body">
            <?php
            if ($current_emp_role > 2) {
            ?>

                <button class="btn btn-success d-block mx-auto mb-5" type="button" data-toggle="modal" data-target="#addEventModal">Add New Calendar Event</button>
                <form action="/components/calendar.php" method="POST">
                    <div id="addEventModal" class="modal fade" data-backdrop="static" role="dialog">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Add New Calendar Event</h4>
                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span> <span class="sr-only">close</span></button>
                                </div>
                                <div class="modal-body">
                                    <label for="eventTitle">Event Title</label>
                                    <input class="form-control" type="text" name="eventTitle" required>

                                    <label class="mt-3" for="eventDescription">Description</label>
                                    <textarea class="form-control" type="text" name="eventDesc" rows="5" required></textarea>

                                    <label class="mt-3" for="eventDate">Date</label>
                                    <input class="form-control" type="datetime-local" name="eventDate" required>

                                    <input type="hidden" name="creator" value="<?php echo $current_emp_id ?>" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button class="btn btn-info" type="submit" name="addNewEvent">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <?php } ?>

            <div id='calendar'></div>

            <div id="calendarModal" class="modal fade" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 id="modalTitle" class="modal-title"></h4>
                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span> <span class="sr-only">close</span></button>
                        </div>
                        <div id="modalBody" class="modal-body">
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <a id="eventUrl" class="btn btn-info" target="_blank"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                initialDate: '<?php echo date("Y-m-d"); ?>',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'listYear,dayGridMonth,timeGridWeek,timeGridDay'
                },
                views: {
                    listYear: {
                        buttonText: 'agenda'
                    }
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    $('#modalTitle').html(info.event.title);
                    $('#modalBody').html(info.event.extendedProps.description);
                    switch (info.event.extendedProps.type) {
                        case "perf":
                            $('#eventUrl').show();
                            $('#eventUrl').attr('href', info.event.url);
                            $('#eventUrl').html('Go to Interview');
                            break;
                        case "event":
                            $('#eventUrl').hide();
                            break;
                        case "dob":
                            $('#eventUrl').show();
                            $('#eventUrl').attr('href', info.event.url);
                            $('#eventUrl').html('Send Message');
                            break;
                        default:
                            break;
                    }
                    $('#calendarModal').modal();
                },
                events: [
                    <?php

                    // Interview as interviewee
                    $sql_get_interviews = mysqli_query($conn, "SELECT `I`.*, `P`.* FROM `employee` AS `E`, `performance_evaluation` AS `P`, `performance_interview` AS `I` WHERE `P`.`interview_id`=`I`.`interview_id` AND `E`.`emp_id` = `P`.`emp_id` and `P`.`emp_id`='$current_emp_id' AND `I`.`interview_date`> (now() - INTERVAL 10 MINUTE)");

                    while ($row = mysqli_fetch_assoc($sql_get_interviews)) {
                        echo '{';
                        echo 'title: "Performance Interview for ' . $row['year'] . ' - Q' . $row['quarter'] . '",';
                        echo 'start: "' . $row['interview_date'] . '",';
                        echo 'extendedProps: {type: "perf", description: "Interview No : ' . $row['interview_id'] . '<br>", },';
                        echo 'url: "/interview.php?id=' . $row['interview_id'] . '"';
                        echo '},';
                    }


                    // Interview as interviewer
                    $sql_get_interviews = mysqli_query($conn, "SELECT `I`.*, `P`.* FROM `employee` AS `E`, `performance_evaluation` AS `P`, `performance_interview` AS `I` WHERE `P`.`interview_id`=`I`.`interview_id` AND `E`.`emp_id` = `P`.`emp_id` and `P`.`emp_id`='$current_emp_id' AND `I`.`interview_date`> (now() - INTERVAL 10 MINUTE)");

                    while ($row = mysqli_fetch_assoc($sql_get_interviews)) {
                        echo '{';
                        echo 'title: "Performance Interview for ' . $row['year'] . ' - Q' . $row['quarter'] . '",';
                        echo 'start: "' . $row['interview_date'] . '",';
                        echo 'extendedProps: {type: "perf", description: "Interview No : ' . $row['interview_id'] . '<br>", },';
                        echo 'url: "/interview.php?id=' . $row['interview_id'] . '"';
                        echo '},';
                    }

                    // Events
                    $sql_get_events = mysqli_query($conn, "SELECT `C`.*, `E`.`name_with_initials` FROM `event` AS `C`, `employee` AS `E` WHERE `C`.`created_by` = `E`.`emp_id`");

                    while ($row = mysqli_fetch_assoc($sql_get_events)) {
                        echo '{';
                        echo 'title: "' . $row['title'] . '",';
                        echo 'start: "' .  $row['date'] . '",';
                        echo 'extendedProps: {type: "event", description: "' . $row['description'] . '<br><small class=\"text-secondary\">- ' . $row['name_with_initials'] . '</small>", },';
                        echo 'url: "",';
                        echo '},';
                    }

                    ?>

                ]
            });

            calendar.render();
        });
    </script>
<?php } ?>