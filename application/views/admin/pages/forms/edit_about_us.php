<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit About Us Section</h4>

                        <!-- Flash Messages -->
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

                        <!-- FORM START -->
                        <form method="POST" enctype="multipart/form-data" class="cmxform" novalidate>
                            <fieldset>

                                <!-- About Title -->
                                <div class="form-group">
                                    <label for="title">About Title</label>
                                    <input id="title" type="text" name="about_us_title"
                                        class="form-control <?= form_error('about_us_title') ? 'is-invalid' : ''; ?>"
                                        placeholder="Enter about title"
                                        value="<?= set_value('about_us_title', $about->about_us_title); ?>">

                                    <?php if (form_error('about_us_title')): ?>
                                        <small class="text-danger"><?= form_error('about_us_title'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <!-- About Description -->
                                <div class="form-group">
                                    <label for="summernote">About Description</label>
                                    <textarea id="summernote" name="about_us_description"
                                        class="form-control <?= form_error('about_us_description') ? 'is-invalid' : ''; ?>"
                                        rows="5"><?= set_value('about_us_description', $about->about_us_description); ?></textarea>

                                    <?php if (form_error('about_us_description')): ?>
                                        <small class="text-danger"><?= form_error('about_us_description'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <!-- ======== ICON UPLOADS (1 to 6) ======== -->

                                <div class="row">

                                    <?php for ($i = 1; $i <= 6; $i++): ?>
                                        <div class="col-md-4 mb-4">

                                            <label><strong>Icon <?= $i ?></strong></label><br>

                                            <!-- Show old icon -->
                                            <?php $field = 'icon_' . $i; ?>

                                            <?php if (!empty($about->$field)): ?>
                                                <img src="<?= base_url('uploads/' . $about->$field); ?>" width="100"
                                                    height="100" class="rounded border mb-2">
                                            <?php else: ?>
                                                <p class="text-muted small">No icon uploaded.</p>
                                            <?php endif; ?>

                                            <!-- Upload new icon -->
                                            <input type="file" name="icon_<?= $i ?>" class="form-control">

                                        </div>
                                    <?php endfor; ?>

                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-gradient-primary mt-3">Update About Us</button>

                            </fieldset>
                        </form>
                        <!-- FORM END -->

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Extra CSS -->
<style>
    .is-invalid {
        border-color: #e74c3c !important;
        background-color: #fff6f6 !important;
    }

    .text-danger {
        font-size: 0.875rem;
        display: block;
        margin-top: 5px;
    }
</style>