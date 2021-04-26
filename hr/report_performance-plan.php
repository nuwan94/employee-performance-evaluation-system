<?php

require_once('../common/db_connection.php');
$title = "Performance Improvement Plan";
require_once('../common/header.php');
$active_page = 'rPerformance';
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
                        <h5 class="mb-0"><?= $title ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="form-inline justify-content-center mt-3">
                            <label class="mr-2">From</label>
                            <?php
                            echo '<select class="form-control mr-3" id="PStart" required>' . PHP_EOL;
                            echo '<option></option>' . PHP_EOL;
                            for ($i = date("Y") - 4; $i < date("Y") + 1; $i++) {
                                echo '<option value="' . $i . '">' . $i . '</option>' . PHP_EOL;
                            }
                            echo '</select>';
                            ?>
                            <label class="mr-2">To</label>
                            <?php
                            echo '<select class="form-control mr-3" id="PEnd" required>' . PHP_EOL;
                            echo '<option></option>' . PHP_EOL;
                            for ($i = date("Y") - 4; $i < date("Y") + 1; $i++) {
                                echo '<option value="' . $i . '">' . $i . '</option>' . PHP_EOL;
                            }
                            echo '</select>';
                            ?>
                            <button type="button" class="btn btn-success" id="updatePButton">View</button>
                        </div>
                        <hr>
                        <iframe id="improvementIframe" class="mt-3" src="./print/improvements.php" frameborder="0" width="100%" height="700"></iframe>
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
    <script>
        $(function() {

            var PStart = 2017;
            var PEnd = 2021;

            $("#PStart").val(PStart);
            $("#PEnd").val(PEnd);

            $('#PStart').on('change', function(e) {
                start = e.target.value;
                end = $('#PEnd').val();
                if (end < start) {
                    $('#PEnd').val([]);
                }
                $('#PEnd option').each(function(i, o) {
                    $(o).toggleClass('d-none', (o.value < start));
                });
            });

            $("#updatePButton").click(() => {
                updatePData();
            })

            function updatePData() {
                start = $('#PStart').val();
                end = $('#PEnd').val();
                console.log(start, end);
                $("#improvementIframe").attr("src", "./print/improvements.php?from=" + start + "&to=" + end);
            }

            updatePData();

        });
    </script>
</body>

</html>