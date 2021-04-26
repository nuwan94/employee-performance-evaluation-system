<?php

require_once('../common/db_connection.php');
$title = "Applications";
require_once('../common/header.php');
$active_page = 'applications';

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
            <div class="col-6" style="padding: 15px;">
                <div class="card">
                    <div class="card-header"><?= $title ?></div>
                    <div class="card-body">
                        <label>Select Vacancy</label>

                        <form action="" method="post">
                            <div class="row">
                                <div class="col-10">
                                    <select class="form-control" name="vid" required>
                                        <option></option>
                                        <?php
                                        $sql_get_vacancy_list = mysqli_query($conn, "SELECT * FROM `announcement`");

                                        $selected_vid = '';
                                        if (isset($_POST['vid'])) {
                                            $vid = $_POST['vid'];
                                        } 
                                        
                                        if (isset($_SESSION['selected_vid'])){
                                            $vid = $_SESSION['selected_vid'];
                                        }

                                        while ($row = mysqli_fetch_assoc($sql_get_vacancy_list)) {
                                            echo '<option value="' . $row['vacancy_id'] . '"' . ($selected_vid == $row['vacancy_id']) ? 'selected' : '' . '>' . (($row['vacancy_status'] == 1)? '✅ ' : '' ) . $row['vacancy_id'] . ' - ' . $row['title'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <button class="btn btn-success btn-block">View</button>
                                </div>
                            </div>
                        </form>


                        <?php
                        if (isset($_POST['vid']) || isset($_SESSION['selected_vid'])) {


                            if (isset($_POST['vid'])) {
                                $vid = $_POST['vid'];
                            } else {
                                $vid = $_SESSION['selected_vid'];
                            }

                            unset($_SESSION['selected_vid']);

                            $sql_get_applicant_details = mysqli_query($conn, "SELECT `A`.*, `E`.* FROM `announcement` AS `V`, `applicants` AS `A`, `employee` AS `E` WHERE `A`.`vacancy_id`=`V`.`vacancy_id` AND `A`.`emp_id`=`E`.`emp_id` AND `V`.`vacancy_id`='$vid'");

                            $no_of_applicants = mysqli_num_rows($sql_get_applicant_details);

                        ?>
                            <hr>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Employee ID</th>
                                            <th>Name</th>
                                            <th>Applied Date</th>
                                            <th width="25%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <em class="fa fa-info-circle text-info fa-2x mr-3"></em>
                                                There are <strong><?php echo str_pad($no_of_applicants, 2, '0', STR_PAD_LEFT) ?></strong> applicant(s) for this vacancy.
                                            </div>
                                        </div>

                                        <?php
                                        while ($row = mysqli_fetch_assoc($sql_get_applicant_details)) {
                                            if ($current_emp_id != $row['emp_id']) {
                                        ?>
                                                <tr class="<?= ($row['applicant_status'] != -1) ? (($row['applicant_status'] == 1) ? 'table-success row-disabled' : '') : 'table-primary row-disabled' ?>">
                                                    <td><?= $row['emp_id'] ?></td>
                                                    <td><?= $row['name_with_initials'] ?></td>
                                                    <td><?= date('Y-m-d H:i:s', strtotime($row['apply_date'])) ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-light" data-toggle="modal" data-target="#empModal" onclick="setEmployee('<?= $row['emp_id'] ?>')"><em class="fa fa-eye"></em></button>
                                                        <a class="btn btn-sm btn-success ml-3" data-toggle="tooltip" data-placement="bottom" title="Promote" href="/actions/vacancy.php?type=accept&vid=<?= $row['vacancy_id'] ?>&eid=<?= $row['emp_id'] ?>"><em class="fa fa-check"></em></a>
                                                        <a class="btn btn-sm btn-primary ml-3" data-toggle="tooltip" data-placement="bottom" title="Reject" href="/actions/vacancy.php?type=reject&vid=<?= $row['vacancy_id'] ?>&eid=<?= $row['emp_id'] ?>" onclick="return confirm('Reject' )"><em class="fa fa-trash"></em></a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } ?>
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
    include_once('../components/employee-details-modal.php');

    ?>
</body>

</html>