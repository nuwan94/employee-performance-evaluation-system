<?php

require_once('../common/db_connection.php');
$title = "Notifications";
require_once('../common/header.php');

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
                    <div class="card-header">Notifications
                        <span class="badge float-right badge-primary">0</span>
                    </div>
                    <div class="card-body">

                        <div class="alert alert-info" role="alert">
                            You don't have any notifications.
                        </div>

                        <!-- <div class="card">
                            <div class="card-body">
                                <button type="button" class="close" data-toggle="tooltip" data-placement="left" title="dismiss"><span aria-hidden="true">×</span></button>
                                <h5 class="card-title">Self Evaluation</h5>
                                <p class="card-text">You have a scheduled self evaluation. Please submit before end of this month.</p>
                                <a href="/" class="btn btn-sm btn-light float-right">Go to activity</a>
                            </div>
                        </div> -->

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