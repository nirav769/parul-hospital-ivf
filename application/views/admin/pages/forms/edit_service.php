<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Service</h4>

                        <!-- Flash -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show"><?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="cmxform">

                            <!-- Service Icon -->
                            <div class="form-group">
                                <label>Current Icon</label><br>
                                <img src="<?= base_url('uploads/' . $service->service_icon); ?>"
                                    width="80" height="80" class="border shadow-sm rounded mb-2">

                                <label>Update Icon</label>
                                <input type="file" name="service_icon" class="form-control">
                            </div>


                            <!-- Name -->
                            <div class="form-group">
                                <label>Service Name</label>
                                <input type="text" name="service_name"
                                    class="form-control"
                                    value="<?= $service->service_name; ?>">
                            </div>

                            <!-- Heading -->
                            <div class="form-group">
                                <label>Service Heading</label>
                                <input type="text" name="service_heading"
                                    class="form-control"
                                    value="<?= $service->service_heading; ?>">
                            </div>

                            <!-- Info -->
                            <div class="form-group">
                                <label>Service Information</label>
                                <textarea name="service_information" id="summernote" class="form-control" rows="5"><?= $service->service_information; ?></textarea>
                            </div>

                            <!-- Points -->
                            <div class="form-group">
                                <label>Service Points</label>
                                <textarea name="service_points"
                                    id="summernote"
                                    class="form-control"
                                    rows="4"><?= $service->service_points; ?></textarea>
                            </div>

                            <!-- Current Image -->
                            <div class="form-group">
                                <label>Current Image</label><br>
                                <img src="<?= base_url('uploads/' . $service->service_image); ?>"
                                    width="300" class="border shadow-sm rounded mb-2">
                            </div>

                            <!-- Upload New -->
                            <div class="form-group">
                                <label>Update Image</label>
                                <input type="file" name="service_image" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-gradient-primary mt-3">Update Service</button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>