<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Patient Guide</h4>

                        <!-- ✅ Flash Messages -->
                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('success_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php elseif ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>


                        <!-- ✅ Form -->
                        <form method="POST" enctype="multipart/form-data" class="cmxform" novalidate>
                            <fieldset>

                                <!-- ✅ Guide Title -->
                                <div class="form-group">
                                    <label for="title">Guide Title</label>
                                    <input
                                        id="title"
                                        type="text"
                                        name="home_patient_guide_title"
                                        class="form-control <?= form_error('home_patient_guide_title') ? 'is-invalid' : ''; ?>"
                                        placeholder="Enter patient guide title"
                                        value="<?= set_value('home_patient_guide_title', isset($guide->home_patient_guide_title) ? $guide->home_patient_guide_title : ''); ?>">
                                    <!-- Error -->
                                    <div class="invalid-feedback">
                                        <?= form_error('home_patient_guide_title'); ?>
                                    </div>
                                </div>

                                <!-- ✅ Guide Description -->
                                <div class="form-group">
                                    <label for="summernote">Guide Description</label>
                                    <textarea
                                        id="summernote"
                                        name="home_patient_guide_description"
                                        class="form-control <?= form_error('home_patient_guide_description') ? 'is-invalid' : ''; ?>"
                                        rows="5"
                                        placeholder="Enter patient guide description"><?= set_value('home_patient_guide_description', isset($guide->home_patient_guide_description) ? $guide->home_patient_guide_description : ''); ?></textarea>
                                    <!-- Error -->
                                    <div class="invalid-feedback">
                                        <?= form_error('home_patient_guide_description'); ?>
                                    </div>
                                </div>

                                <!-- ✅ Image Section -->
                                <div class="form-group">
                                    <label>Current Image</label><br>
                                    <?php if (!empty($guide->home_patient_guide_image)): ?>
                                        <img
                                            src="<?= base_url('uploads/' . $guide->home_patient_guide_image); ?>"
                                            width="320" height="160"
                                            class="rounded shadow-sm border mb-2"
                                            alt="Guide Image">
                                    <?php else: ?>
                                        <p class="text-muted">No image uploaded.</p>
                                    <?php endif; ?>

                                    <label>Update Image</label>
                                    <input
                                        type="file"
                                        name="home_patient_guide_image"
                                        class="form-control <?= isset($upload_error) ? 'is-invalid' : ''; ?>">
                                    <!-- Upload error -->
                                    <?php if (isset($upload_error)): ?>
                                        <div class="invalid-feedback">
                                            <?= $upload_error; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- ✅ Submit Button -->
                                <button type="submit" class="btn btn-gradient-primary mt-3">Update Guide</button>

                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ✅ Extra CSS for better invalid UI -->
<style>
    .is-invalid {
        border-color: #e74c3c !important;
        background-color: #fff6f6 !important;
    }

    .invalid-feedback {
        color: #e74c3c;
        font-size: 0.875rem;
    }

    textarea {
        resize: vertical;
    }
</style>