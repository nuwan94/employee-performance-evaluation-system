<?php

require_once('./common/db_connection.php');
$title = "Calendar";
require_once('./common/header.php');
$active_page = 'calendar';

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
                $rel_path = '';
                include_once('./components/calendar.php');
                ?>
            </div>
            <?php
            require_once('./sidebar-right.php');
            ?>
        </div>
    </div>
    <?php
    require_once('./common/footer.php');
    ?>
    
</body>

</html>