<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Add Service</h4>

                        <!-- Flash Error -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <!-- ADD FORM -->
                        <form method="POST" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Service Name -->
                                <div class="form-group">
                                    <label>Service Name</label>
                                    <input type="text" name="service_name"
                                        class="form-control"
                                        placeholder="Enter service name"
                                        required>
                                </div>

                                <!-- Service Information -->
                                <div class="form-group">
                                    <label>Service Information</label>
                                    <textarea name="service_information"
                                        class="form-control"
                                        id="summernote"
                                        rows="5"
                                        placeholder="Enter service info"
                                        required></textarea>
                                </div>

                                <!-- Submit -->
                                <button type="submit" class="btn btn-gradient-primary mt-3">
                                    Add Service
                                </button>

                            </fieldset>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>