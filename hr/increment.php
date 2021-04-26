<?php

require_once('../common/db_connection.php');
$title = "Manage Increment";
require_once('../common/header.php');
require_once('../utils/date-utils.php');
$active_page = 'increment';

if (isset($_POST['incrementSubmit']) || isset($_POST['incrementReject'])) {

    $empId =  mysqli_real_escape_string($conn, $_POST['empId']);
    $year =  mysqli_real_escape_string($conn, $_POST['year']);
    $quarter =  mysqli_real_escape_string($conn, $_POST['quarter']);
    $increment =  mysqli_real_escape_string($conn, $_POST['increment']);

    // if (isset($_POST['incrementReject'])) {
    //     $increment = -1;
    // }

    $sql_update_increments = "UPDATE `performance_evaluation` SET `increment`=$increment WHERE `emp_id`='$empId' AND `year`=$year AND `quarter`=$quarter";

    if (mysqli_query($conn, $sql_update_increments)) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        $error = $conn->error;
        echo $error;
    }
} else {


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
                            <h5 class="mb-0"><strong>Increments List</strong></h5>
                        </div>
                        <div class="card-body">
                            <?php

                            $sql_get_finished_interviews = mysqli_query($conn, "SELECT `E`.`emp_id`, `E`.`name_with_initials`, `E`.`department`, `P`.`year`, `P`.`quarter`, `P`.`self_score`, `P`.`dh_score`, `P`.`interview_score`, `P`.`final_score`, `P`.`interview_comments`, `D`.`comment` FROM `performance_evaluation` AS `P`, `employee` AS `E`, `department_head_evaluation` AS `D` WHERE `D`.`emp_id`=`P`.`emp_id` AND `D`.`year`=`P`.`year` AND `D`.`quarter`=`P`.`quarter` AND `P`.`emp_id` = `E`.`emp_id` AND `P`.`final_score` IS NOT NULL AND `P`.`increment` IS NULL");
                            while ($row = mysqli_fetch_assoc($sql_get_finished_interviews)) {
                            ?>
                                <form action="" method="POST">
                                    <div class="card shadow-sm mb-3">
                                        <div class="card-body">
                                            <div class="clearfix">
                                                <h6 class="float-left"><?php echo  $row['name_with_initials'] . ' <small class="ml-3">' . $row['emp_id'] . '</small> ' ?></h6>
                                                <h6 class="badge badge-danger float-right mr-3"><?php echo  $row['year'] . ' - Q' . $row['quarter'] ?></h6>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-8 small text-center ">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="card alert-info h-100">
                                                                <div class="card-body h3 py-2 px-0">
                                                                    <?php echo $row['self_score'] ?>
                                                                </div>
                                                                <div class="card-footer px-2">
                                                                    Self Score
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="card alert-danger h-100">
                                                                <div class="card-body h3 py-2 px-0">
                                                                    <?php echo $row['dh_score'] ?>
                                                                </div>
                                                                <div class="card-footer px-2">
                                                                    DH Score
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="card alert-primary h-100">
                                                                <div class="card-body h3 py-2 px-0">
                                                                    <?php echo $row['interview_score'] ?>
                                                                </div>
                                                                <div class="card-footer px-2">
                                                                    Interview Score
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="card alert-success h-100">
                                                                <div class="card-body h3 py-2 px-0">
                                                                    <?php echo $row['final_score'] ?>
                                                                </div>
                                                                <div class="card-footer px-2">
                                                                    Final Score
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-sm mt-2 float-left" type="button" style="outline: none;" data-toggle="collapse" data-target="#collapse<?php echo  $row['year'] . $row['quarter'] ?>">View Comments <em class="fa fa-caret-down"></em></button>
                                                </div>

                                                <div class="col">
                                                    <input type="hidden" name="empId" value="<?php echo $row['emp_id'] ?>">
                                                    <input type="hidden" name="year" value="<?php echo $row['year'] ?>">
                                                    <input type="hidden" name="quarter" value="<?php echo $row['quarter'] ?>">
                                                    <input class="form-control" type="number" name="increment" placeholder="Increment %">
                                                    <div class="row">
                                                        <button class="col btn btn-info btn-block m-2 mt-3" type="button" onclick="calcIncrement(<?= $row['final_score'] ?>, this)">Calculate</button>
                                                        <button class="col btn btn-success btn-block m-2 mt-3" type="submit" name="incrementSubmit" onclick="return confirm('Confirm increment?')">Confirm</button>
                                                        <!-- <button class="col btn btn-primary btn-block m-2 mt-3" type="submit" name="incrementReject" onclick="return confirm('Confirm reject?')">No Increment</button> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="collapse" id="collapse<?php echo  $row['year'] . $row['quarter'] ?>">
                                                <hr>
                                                <div class="row">

                                                    <div class="col border-right">
                                                        <h6>Interview Comments</h6>
                                                        <?php echo $row['interview_comments'] ?>
                                                    </div>

                                                    <div class="col">
                                                        <h6>Department Head Comment</h6>
                                                        <?php echo $row['comment'] ?>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            <?php
                            }
                            ?>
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
}
    ?>
    <script>
        function calcIncrement(score, e) {
            console.log(e);
            let increment = 0;
            if (score >= 80) {
                increment = 15;
            } else if (score >= 65) {
                increment = 10;
            } else if (score >= 50) {
                increment = 5;
            } else {
                increment = 0;
            }
            $(e).parent().siblings('.form-control').val(increment)
        }
    </script>
    </body>

    </html>