<?php

require_once('../common/db_connection.php');
$title = "Settings";
require_once('../common/header.php');
$active_page = 'settings';

$session_empId = $_SESSION['user']['empId'];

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
                include_once('../components/settings-form.php')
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