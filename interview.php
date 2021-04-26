<?php

require_once('./common/db_connection.php');
$title = "Interview";
require_once('./common/header.php');
require_once('./utils/date-utils.php');


if (isset($_GET['id'])) {
    $iid = $_GET['id'];

    $sql_get_interviews = mysqli_query($conn, "SELECT `E`.`name_with_initials`, `I`.*, `P`.* FROM `employee` AS `E`, `performance_evaluation` AS `P`, `performance_interview` AS `I` WHERE `P`.`interview_id`=`I`.`interview_id` AND `E`.`emp_id` = `P`.`emp_id` AND `P`.`interview_id`='$iid'");
    $current_interview = mysqli_fetch_assoc($sql_get_interviews);
} else {
    header('location: ' . $_SERVER['HTTP_REFERER']);
}

$is_employee = $current_interview['emp_id'] == $current_emp_id;
$interview_date = strtotime($current_interview['interview_date']);
$is_started = (strtotime("now") >= $interview_date);

$is_ended = ((strtotime("now") - $interview_date) > 900);
$empId = $current_interview['emp_id'];
$year = $current_interview['year'];
$quarter = $current_interview['quarter'];

if (isset($_POST['updateInterviewScore'])) {

    $score = $_POST['interview_score'];
    $comment = $_POST['interview_comment'];

    $sql_performance_evaluation = "INSERT INTO `performance_evaluation`(`emp_id`, `year`, `quarter`, `interview_score`, `interview_comments`, `updated_at`) VALUES ('$empId', '$year', '$quarter', $score, '$comment', now()) ON DUPLICATE KEY UPDATE `interview_score` = $score, `interview_comments`= '$comment', `final_score`= (`self_score`+`dh_score`+`interview_score`)/3, `updated_at`=now()";

    if (mysqli_query($conn, $sql_performance_evaluation)) {
        header('location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        echo $conn->error;
    }
}

?>

<body>
    <div class="container-fluid">
        <?php
        require_once('./toolbar.php');
        ?>
        <div class="row">
            <div class="col-2 p-5">
                <h5>Interview No<br><br><?php echo $iid ?></h5>
                <hr>
                <h6>Employee Name</h6>
                <p><?php echo $current_interview['name_with_initials'] ?></p>

                <h6>Employee ID</h6>
                <p><?php echo $current_interview['emp_id'] ?></p>

                <h6>Evaluation Time Period</h6>
                <p><?php echo $current_interview['year'] . ' - Q' . $current_interview['quarter'] ?></p>

                <hr>
                <h6>Evaluators</h6>
                <p>
                    <?php

                    $evaluators_array = implode("','", json_decode($current_interview['evaluators']));

                    $sql_get_evaluators_name = mysqli_query($conn, "SELECT `emp_id`, `name_with_initials`, `job_title` FROM `employee` WHERE `emp_id` IN ('" . $evaluators_array . "')");
                    while ($e_row = mysqli_fetch_assoc($sql_get_evaluators_name)) {
                        echo '<small class="text-info">' . $e_row['job_title'] . '</small><br>' . $e_row['name_with_initials'] . '<br>';
                    }
                    ?>
                </p>

                <hr>

                <button class="btn btn-block btn-primary" onclick="window.close()">Exit</button>
            </div>

            <div class="col p-5">
                <div class="row">
                    <?php 
                    if (!$is_ended) { ?>
                        <div class="col">
                            <div class="text-center">
                                <?php if (!$is_started) { ?>
                                    <p class="text-info">Performance Interview will be start in:</p>
                                    <p class="h4 mb-5" id="demo"></p>
                                <?php } ?>
                                <a class="btn btn-success my-5 py-4 px-5 <?php echo (!$is_started) ? 'disabled' : '' ?>" role="button" href="<?php echo $current_interview['link'] ?>" target="_blank">
                                    <em class="fa fa-sign-in fa-3x d-block"></em>
                                    ENTER
                                </a>
                                <?php if ($is_employee) { ?>
                                    <hr class="my-5">
                                    <h4 class="text-secondary mt-5">We have few tips for you!</h4>
                                    <p class="h2 text-info mt-5" id="changeWord">
                                        <em class="fa fa-spinner fa-pulse text-secondary"></em>
                                    </p>
                                <?php } ?>
                            </div>
                        </div>
                        <?php if (!$is_employee && $is_started) { ?>
                            <div class="col">
                                <div class="row text-center small">
                                    <div class="col">
                                        <div class="card alert-info h-100">
                                            <div class="card-body h3 py-2 px-0">
                                                <?php echo $current_interview['self_score'] ?>
                                            </div>
                                            <div class="card-footer px-2">
                                                Self Score
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="card alert-danger h-100">
                                            <div class="card-body h3 py-2 px-0">
                                                <?php echo $current_interview['dh_score'] ?>
                                            </div>
                                            <div class="card-footer px-2">
                                                DH Score
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="card alert-primary h-100">
                                            <div class="card-body h3 py-2 px-0">
                                                <?php echo ($current_interview['interview_score']) ? $current_interview['interview_score'] : '❔'  ?>
                                            </div>
                                            <div class="card-footer px-2">
                                                Interview Score
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="card alert-success h-100">
                                            <div class="card-body h3 py-2 px-0">
                                                <?php echo ($current_interview['final_score']) ? $current_interview['final_score'] : '❔'  ?>
                                            </div>
                                            <div class="card-footer px-2">
                                                Final Score
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <form action="" method="post" onsubmit="return confirm('Confirm submitting score?')">
                                    <div class="card mt-3">
                                        <div class="card-header">
                                            Evaluators Panel
                                        </div>
                                        <div class="card-body">
                                            <label for="score">Interview Score</label>
                                            <input class="form-control" type="number" name="interview_score" id="score" required min=0 max=100>
                                            <label class="mt-3" for="comment">Comments</label>
                                            <textarea class="form-control" name="interview_comment" id="comment" rows="5" required min="100"></textarea>
                                        </div>
                                        <div class="card-footer">
                                            <button class="btn btn-success" type="submit" name="updateInterviewScore">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php } ?>
                    <?php } else {
                        echo '<div class="col"><div class="alert alert-info">Interview ended.</div></div>';
                    } ?>
                </div>

            </div>

        </div>
    </div>
    <?php
    require_once('./common/footer.php');
    ?>
    <script src="/assets/js/jquery.countdown.min.js"></script>
    <script>
        $("#demo").countdown("<?php echo $current_interview['interview_date'] ?>", function(event) {
            $(this).text(
                event.strftime('%D days %H hours %M minutes %S seconds')
            );
        }).on('finish.countdown', function() {
            location.reload();
        });

        (function() {
            var words = [
                    'CONSIDER YOUR OUTFIT',
                    'CONSIDER YOUR OUTFIT',
                    'PROJECT CONFIDENCE',
                    'BE AN ACTIVE LISTENER',
                    'CONTROL THE DIALOGUE'
                ],
                i = Math.floor(Math.random() * (words.length + 1));
;

            function changeWord() {
                $('#changeWord').fadeOut(function() {
                    $(this).html(words[i = (i + 1) % words.length]).fadeIn();
                });
            }

            var link = document.querySelector("link[rel~='icon']");
            <?php if ($is_started && !$is_ended) { ?>
                link.href = '/assets/img/online.png';
            <?php } elseif($is_ended){ ?>
                link.href = '/assets/img/offline.png';
                <?php } ?>

            changeWord(0);
            setInterval(function() {
                changeWord()
            }, 3000);

        })();
    </script>
</body>

</html>