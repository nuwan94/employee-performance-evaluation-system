<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Announcements</h5>
        <?php if ($current_emp_role > 2) { ?>
            <button class="btn btn-dark float-right" type="button" style="width:170px" data-toggle="modal" data-target="#announcementModal">Add Announcement</button>
        <?php  } ?>
    </div>
    <div class="card-body">
        <?php

        $sql_get_announcements = mysqli_query($conn, "SELECT * FROM `announcement`  WHERE `deadline` >= CURDATE()");
        while ($row = mysqli_fetch_assoc($sql_get_announcements)) {
        ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="d-flex align-items-xl-center card-title"><?= $row['title'] ?>
                        <button class="btn btn-success" type="button" style="margin-left: auto;margin-right: 0;" data-toggle="modal" data-target="#promotionModal<?= $row['no'] ?>">Apply</button>
                    </h4>
                    <h6 class="text-muted card-subtitle mb-2">
                        <strong>Apply on or before <?= date('M d, Y', strtotime($row['deadline'])) ?></strong>
                    </h6>
                    <?php
                    echo ($current_emp_role > 2) ? '<a class="btn btn-primary btn-sm float-right" href="../actions/events_manage.php?announcementNo=' . $row['no'] . '" onclick="return confirm(\'Delete - ' . $row['title'] . '?\')">Delete <em class="fa fa-trash"></em></a>' : '';
                    ?>
                </div>
            </div>
            <!-- Start modal -->
            <form action="/actions/vacancy.php" method="POST" onsubmit="return confirm('Confirm applying for this vacancy?')">
                <div class="modal fade" role="dialog" tabindex="-1" id="promotionModal<?= $row['no'] ?>" data-backdrop="static">
                    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title"><?= $row['title'] ?></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col">
                                        <div class="table-responsive table-borderless">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td>Date</td>
                                                        <td><input class="form-control" type="text" value="<?= date('Y-m-d') ?>" readonly required></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Applying Post</td>
                                                        <td><input class="form-control" type="text" value="<?= $row['post'] ?>" readonly required></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Vacancy ID</td>
                                                        <td><input class="form-control" type="text" name="vid" value="<?= $row['vacancy_id'] ?>" readonly required></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Employee ID</td>
                                                        <td><input class="form-control" type="text" value="<?= $current_emp_id ?>" readonly required></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Name</td>
                                                        <td><input class="form-control" type="text" value="<?= $_SESSION['user']['name_with_initials'] ?>" readonly required></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Email</td>
                                                        <td><input class="form-control" type="text" value="<?= $_SESSION['user']['email'] ?>" readonly required></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Department</td>
                                                        <td>
                                                            <select class="custom-select" name="department" disabled>
                                                                <?php
                                                                foreach ($meta_departments as $d) {
                                                                    echo '<option ' . (($_SESSION['user']['department'] == $d["no"]) ? "selected" : "") . ' value="' . $d['no'] . '">' . $d['name'] . '</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <p class="text-justify pr-3 pb-3"><?= nl2br($row['description']) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn col btn-light" style="height:50px" type="button" data-dismiss="modal">Cancel</button>
                                <button class="btn col btn-success" style="height:50px" name="applyVacancy" type="submit">Apply Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- End modal -->
        <?php } ?>
    </div>
</div>