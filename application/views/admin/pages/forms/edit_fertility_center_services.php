<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Service</h4>

                        <!-- Flash -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Service Name -->
                                <div class="form-group">
                                    <label>Service Name</label>
                                    <input type="text" name="service_name"
                                        value="<?= $service->service_name; ?>"
                                        class="form-control"
                                        required>
                                </div>

                                <!-- Service Info -->
                                <div class="form-group">
                                    <label>Service Information</label>
                                    <textarea name="service_information"
                                        id="summernote"
                                        rows="5"
                                        class="form-control"
                                        required><?= $service->service_information; ?></textarea>
                                </div>

                                <!-- Submit -->
                                <button type="submit" class="btn btn-gradient-primary mt-3">
                                    Update Service
                                </button>

                            </fieldset>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>