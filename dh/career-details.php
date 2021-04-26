<?php

require_once('../common/db_connection.php');
$title = "Career Details";
require_once('../common/header.php');
$session_empId = $_SESSION['user']['empId'];
$active_page = 'career-details';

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
                <?php
                include_once('../components/career-details-form.php')
                ?>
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