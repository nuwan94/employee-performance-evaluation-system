<div class="modal fade" role="dialog" tabindex="-1" id="empModal" data-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Employee Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <h6 class="text-info">Basic Details</h6>
                <div class="row">
                    <div class="col">
                        <label class="mt-3">Employee ID</label>
                        <input id="vEmpId" class="form-control" type="text" readonly>

                        <label class="mt-3">First Name</label>
                        <input id="vFirstName" class="form-control" type="text" readonly>

                        <label class="mt-3">Last Name</label>
                        <input id="vLastName" class="form-control" type="text" readonly>

                        <label class="mt-3">Name with Initials</label>
                        <input id="vInitials" class="form-control" type="text" readonly>
                    </div>
                    <div class="col">
                        <label class="mt-3">Contact No</label>
                        <input id="vContact" class="form-control" type="text" readonly>

                        <label class="mt-3">Email</label>
                        <input id="vEmail" class="form-control" type="text" readonly>

                        <label class="mt-3">Address</label>
                        <input id="vAddress" class="form-control" type="text" readonly>

                        <label class="mt-3">Date of Birth</label>
                        <input id="vDoB" class="form-control" type="text" readonly>
                    </div>
                    <div class="col">
                        <label class="mt-3">EPF No</label>
                        <input id="vEPF" class="form-control" type="text" readonly>

                        <label class="mt-3">Joined Date</label>
                        <input id="vJoined" class="form-control" type="text" readonly>

                        <label class="mt-3">Department</label>
                        <input id="vDept" class="form-control" type="text" readonly>

                        <label class="mt-3">Job Title</label>
                        <input id="vJob" class="form-control" type="text" readonly>
                    </div>
                </div>
                <hr class="mt-4">
                <h6 class="text-info">Qualifications</h6>
                <div class="row">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label class="mt-3">Education Type</label>
                                <input id="vEduType" class="form-control" type="text" readonly>

                            </div>
                            <div class="col">
                                <label class="mt-3">Work Experience</label>
                                <input id="vWorkExp" class="form-control" type="text" readonly>
                            </div>
                        </div>

                        <label class="mt-3">Education Details</label>
                        <textarea id="vEdu" class="form-control" rows="3" readonly></textarea>
                    </div>
                    <div class="col">
                        <label class="mt-3">Professional Qualifications</label>
                        <textarea id="vProf" class="form-control" readonly></textarea>

                        <label class="mt-3">Training Received</label>
                        <textarea id="vTrain" class="form-control" readonly></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer row">
                <div class="col">
                    <button class="btn btn-light btn-block" style="height:50px" type="button" data-dismiss="modal">Close</button>
                </div>
                <div class="col">
                    <a id="chatLink" class="btn btn-success btn-block" style="height:50px; padding: 0; line-height: 50px;">Message</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function setEmployee(emp) {

        eduTypeArr = <?php echo json_encode($meta_education_type); ?>;
        workExpArr = <?php echo json_encode($meta_work_experience); ?>;

        $.ajax({
            url: '../actions/employee.php?id=' + emp,
            success: function(data) {
                let currentEmp = data[0];
                $('#vEmpId').val(emp);
                $('#vFirstName').val(currentEmp.first_name);
                $('#vLastName').val(currentEmp.last_name);
                $('#vInitials').val(currentEmp.name_with_initials);

                $('#vContact').val(currentEmp.contact_no);
                $('#vEmail').val(currentEmp.email);
                $('#vAddress').val(currentEmp.address);
                $('#vDoB').val(currentEmp.dob);

                $('#vEPF').val(currentEmp.epf_no);
                $('#vJoined').val(moment(currentEmp.date_joined).format('YYYY-MM-DD'));
                $('#vDept').val(currentEmp.department);
                $('#vJob').val(currentEmp.job_title);

                $('#vEduType').val(eduTypeArr[currentEmp.education_type]);
                $('#vWorkExp').val(workExpArr[currentEmp.work_experience]);
                $('#vEdu').val(currentEmp.education_details);
                $('#vProf').val(currentEmp.professional_qualifications);
                $('#vTrain').val(currentEmp.training_received);

                $('#chatLink').attr("href", "./chat.php?id=" + emp)
            }
        });
    }
</script>