<?php

require_once('./common/db_connection.php');
$title = "Messages";
require_once('./common/header.php');
$active_page = 'chat';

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
                include_once('./components/message-view.php');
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
    <script>
        $("#chat").animate({
            scrollTop: $('#chat').height()
        }, 1000);
    </script>
</body>

</html>