<div class="card" style="margin-top: 25px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">News feed</h5>
        <?php if ($current_emp_role > 2) { ?>
            <button class="btn btn-dark float-right" type="button" style="width:170px" data-toggle="modal" data-target="#newsModal">Add News</button>
        <?php  } ?>
    </div>
    <div class="card-body">
        <?php

        $sql_get_news = mysqli_query($conn, "SELECT `A`.*, `E`.`name_with_initials` FROM `news` AS `A`, `employee` AS `E` WHERE `A`.`created_by` = `E`.`emp_id` ");
        while ($row = mysqli_fetch_assoc($sql_get_news)) {
        ?>
            <div class="card mb-3">
                <div class="card-body">
                    <?php
                    echo empty($row['image']) ? '' : '<img class="img-thumbnail float-right" src="data:image/jpg;charset=utf8;base64,' . base64_encode($row['image']) . '" width="200" />';
                    ?>
                    <h4 class="card-title d-inline-block"><?php echo $row['title'] ?>
                    </h4>
                    <small class="ml-3 text-secondary"><em class="fa fa-clock-o mr-2"></em><?php echo time_elapsed_string($row['created_date']) ?></small>
                    <small class="ml-3 text-secondary"><em class="fa fa-user-o mr-2"></em><?php echo $row['name_with_initials'] ?></small>
                    <p class="card-text"><?php echo $row['description'] ?></p>
                    <div class="pt-2" style="clear:both">
                        <?php
                        echo empty($row['external_link']) ? '' : '<a class="btn btn-info btn-sm" href="' . $row['external_link'] . '" target="_blank">More <em class="fa fa-external-link"></em></a>';
                        echo ($current_emp_role > 2) ? '<a class="btn btn-primary btn-sm float-right" href="../actions/events_manage.php?newsNo=' . $row['no'] . '" onclick="return confirm(\'Delete - ' . $row['title'] . '?\')" >Delete <em class="fa fa-trash"></em></a>' : '';
                        ?>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>