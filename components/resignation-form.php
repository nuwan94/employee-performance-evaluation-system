<form action="/actions/resignation.php" method="POST" onsubmit="return confirm('Are you sure? This action cannot be undo.')">
    <div class="modal fade" role="dialog" tabindex="-1" id="modal-deactivate" data-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Resignation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <label class="">Employee ID</label>
                    <input class="form-control" type="text" readonly="" value="<?php echo $employee_details_result_sidebar['emp_id'] ?>" />
                    <label class="mt-3">Department</label>
                    <input class="form-control" type="text" readonly="" value="<?php echo $meta_departments[$employee_details_result_sidebar['department']]['name'] ?>" />
                    <label class="mt-3">Job Title</label>
                    <input class="form-control" type="text" readonly="" value="<?php echo $employee_details_result_sidebar['job_title'] ?>" />
                    <label class="mt-3">Duration of Employment</label>
                    <input class="form-control" type="text" readonly="" value="<?php echo getYearsAndMonth($employee_details_result_sidebar['date_joined']) ?>" />
                    <label class="mt-3">Reason for Resignation</label>
                    <textarea class="form-control" cols="100%" rows="3" name="resignReason" required></textarea>
                    <label class="mt-3">Comments on Employment</label>
                    <textarea class="form-control" rows="5" cols="100%" name="resignComment" required></textarea>
                </div>
                <div class="modal-footer">
                    <button class="col btn btn-light" style="height:50px" type="button" data-dismiss="modal">Close</button>
                    <button class="col btn btn-block btn-success" style="height:50px" type="submit" name="submitResignation">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</form>