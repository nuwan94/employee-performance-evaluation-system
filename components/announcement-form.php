<form action="/actions/events_manage.php" method="POST">

    <div class="modal fade" role="dialog" tabindex="-1" id="announcementModal" data-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">New Announcement</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <div class="table-responsive table-borderless">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>Title</td>
                                            <td>
                                                <input class="form-control" type="text" name="announcementTitle" required placeholder="">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Post</td>
                                            <td>
                                                <input class="form-control" type="text" name="announcementPost" required placeholder="">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Deadline</td>
                                            <td>
                                                <input class="form-control" name="announcementDeadline" type="date" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Description</td>
                                            <td>
                                                <textarea class="form-control" rows="10" name="announcementDescription" required></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer row">
                    <div class="col">
                        <button class="btn btn-light btn-block" style="height: 50px;" type="button" data-dismiss="modal">Cancel</button>
                    </div>
                    <div class="col">
                        <button class="btn btn-success btn-block" style="height: 50px;" type="submit" name="submitNewAnnouncement">Create</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>