<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add New Service</h4>

                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Service Icon -->
                                <div class="form-group">
                                    <label>Service Icon Image</label>
                                    <input type="file" name="service_icon" class="form-control" required>
                                </div>


                                <!-- Service Name -->
                                <div class="form-group">
                                    <label>Service Name</label>
                                    <input type="text" name="service_name"
                                        class="form-control <?= form_error('service_name') ? 'is-invalid' : ''; ?>"
                                        placeholder="Enter Service Name"
                                        value="<?= set_value('service_name'); ?>">
                                    <div class="invalid-feedback"><?= form_error('service_name'); ?></div>
                                </div>

                                <!-- Service Heading -->
                                <div class="form-group">
                                    <label>Service Heading</label>
                                    <input type="text" name="service_heading"
                                        class="form-control <?= form_error('service_heading') ? 'is-invalid' : ''; ?>"
                                        placeholder="Enter service heading"
                                        value="<?= set_value('service_heading'); ?>">
                                    <div class="invalid-feedback"><?= form_error('service_heading'); ?></div>
                                </div>

                                <!-- Description -->
                                <div class="form-group">
                                    <label>Service Information</label>
                                    <textarea name="service_information" id="summernote"
                                        class="form-control"
                                        rows="5"><?= set_value('service_information'); ?></textarea>
                                </div>

                                <!-- Points -->
                                <div class="form-group">
                                    <label>Service Points</label>
                                    <textarea name="service_points"
                                        class="form-control"
                                        id="summernote"
                                        rows="4"
                                        placeholder="Write points with comma"><?= set_value('service_points'); ?></textarea>
                                </div>

                                <!-- Image -->
                                <div class="form-group">
                                    <label>Service Image</label>
                                    <input type="file" name="service_image" class="form-control">
                                </div>

                                <button type="submit" class="btn btn-gradient-primary mt-3">Add Service</button>

                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>