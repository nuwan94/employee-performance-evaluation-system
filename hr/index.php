<?php

require_once('../common/db_connection.php');
$title = "Home";
require_once('../common/header.php');
require_once('../utils/date-utils.php');
$active_page = 'home';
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
                require_once('../components/announcement-form.php');
                ?>
                <?php
                require_once('../components/announcement-card.php');
                ?>
                <?php
                require_once('../components/news-card.php');
                ?>
                <?php
                require_once('../components/news-form.php');
                ?>
                <?php
                require_once('../components/interviews-card.php');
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