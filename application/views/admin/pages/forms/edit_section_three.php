<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Section Three</h4>

                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="cmxform" novalidate>
                            <fieldset>

                                <div class="form-group">
                                    <label for="heading">Heading</label>
                                    <input id="heading" type="text" name="heading"
                                        class="form-control <?= form_error('heading') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('heading', isset($section->heading) ? $section->heading : ''); ?>">
                                    <div class="invalid-feedback"><?= form_error('heading'); ?></div>
                                </div>

                                <div class="form-group">
                                    <label for="subheading">Subheading</label>
                                    <input id="subheading" type="text" name="subheading"
                                        class="form-control <?= form_error('subheading') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('subheading', isset($section->subheading) ? $section->subheading : ''); ?>">
                                    <div class="invalid-feedback"><?= form_error('subheading'); ?></div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Current Left Image</label><br>
                                        <?php if (!empty($section->image_left)): ?>
                                            <img src="<?= base_url('uploads/' . $section->image_left); ?>"
                                                width="240" class="rounded shadow-sm border mb-2" alt="Left Image">
                                        <?php else: ?>
                                            <p class="text-muted">No left image.</p>
                                        <?php endif; ?>
                                        <br>
                                        <label>Update Left Image</label>
                                        <input type="file" name="image_left"
                                            class="form-control <?= isset($upload_error_left) ? 'is-invalid' : ''; ?>">
                                        <?php if (isset($upload_error_left)): ?>
                                            <div class="invalid-feedback"><?= $upload_error_left; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Current Right Image</label><br>
                                        <?php if (!empty($section->image_right)): ?>
                                            <img src="<?= base_url('uploads/' . $section->image_right); ?>"
                                                width="240" class="rounded shadow-sm border mb-2" alt="Right Image">
                                        <?php else: ?>
                                            <p class="text-muted">No right image.</p>
                                        <?php endif; ?>
                                        <br>
                                        <label>Update Right Image</label>
                                        <input type="file" name="image_right"
                                            class="form-control <?= isset($upload_error_right) ? 'is-invalid' : ''; ?>">
                                        <?php if (isset($upload_error_right)): ?>
                                            <div class="invalid-feedback"><?= $upload_error_right; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary mt-3">Update Section Three</button>
                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .is-invalid {
        border-color: #e74c3c !important;
        background-color: #fff6f6 !important;
    }

    .invalid-feedback {
        color: #e74c3c;
        font-size: .875rem;
    }
</style>