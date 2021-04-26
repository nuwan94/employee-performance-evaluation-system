<?php

require_once('../common/db_connection.php');
$title = "Events";
require_once('../common/header.php');
$active_page = 'events';

?>

<body>
    <div class="container-fluid">
        <?php
        require_once('./toolbar.php');
        ?>
        <div class="row">
            <?php
            require_once('./sidebar-left.php');
            ?>
            <div class="col" style="padding: 15px;">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><strong>Events</strong></h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-success d-block mx-auto mb-5" type="button" data-toggle="modal" data-target="#addEventModal">Add New Event</button>
                        <form action="/components/calendar.php" method="POST">
                            <div id="addEventModal" class="modal fade" data-backdrop="static" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Add New Event</h4>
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
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Created By</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql_get_events = mysqli_query($conn, "SELECT `C`.*, `E`.`name_with_initials` FROM `event` AS `C`, `employee` AS `E` WHERE `C`.`created_by` = `E`.`emp_id`");

                                    while ($row = mysqli_fetch_assoc($sql_get_events)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $row['title'] ?></td>
                                            <td><?php echo $row['name_with_initials'] ?></td>
                                            <td class="w-25 text-justify"><?php echo $row['description'] ?></td>
                                            <td><?php echo $row['date'] ?></td>
                                            <td><a class="btn btn-primary" href="/components/calendar.php?delete=<?php echo $row['no'] ?>" onclick="return confirm('Delete - <?php echo $row['title'] ?>?')"><em class="fa fa-trash"></em></a></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            require_once('./sidebar-right.php');
            ?>
        </div>
    </div>
    <?php
    require_once('../common/footer.php');
    ?>
</body>

</html>