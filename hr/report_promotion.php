<?php

require_once('../common/db_connection.php');
$title = "Promotions Applicants Report";
require_once('../common/header.php');
$active_page = 'rPromotions';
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
                            <label class="mr-2">Vacancy</label>
                            <select class="form-control mr-3" name="vid" id="vid">
                                        <option></option>
                                        <?php
                                        $sql_get_vacancy_list = mysqli_query($conn, "SELECT * FROM `announcement`");
                                        while ($row = mysqli_fetch_assoc($sql_get_vacancy_list)) {
                                            echo '<option value="' . $row['vacancy_id'] . '"' . (isset($_POST['vid']) ? (($row['vacancy_id'] == $_POST['vid']) ? 'selected' : '') : '') . '>' . $row['vacancy_id'] . ' - ' . $row['title'] . '</option>';
                                        }
                                        ?>
                                    </select>
                            <button type="button" class="btn btn-success" id="updatePButton">View</button>
                        </div>
                        <hr>
                        <iframe id="improvementIframe" class="mt-3" src="./print/promotions.php" frameborder="0" width="100%" height="700"></iframe>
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

            $("#updatePButton").click(() => {
                updatePData();
            })

            function updatePData() {
                id = $('#vid').val();
                $("#improvementIframe").attr("src", "./print/promotions.php?id=" + id);
            }

            updatePData();

        });
    </script>
</body>

</html>