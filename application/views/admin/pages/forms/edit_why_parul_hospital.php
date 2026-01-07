<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit - Why Parul Hospital</h4>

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
                        <form method="POST" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Section Title -->
                                <div class="form-group">
                                    <label>Section Title</label>
                                    <input type="text" name="section_title"
                                        class="form-control <?= form_error('section_title') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('section_title', $why->section_title); ?>"
                                        placeholder="Enter Section Title">
                                    <?php if (form_error('section_title')): ?>
                                        <small class="text-danger"><?= form_error('section_title'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <!-- Section Description -->
                                <div class="form-group">
                                    <label>Section Description</label>
                                    <textarea name="section_description"
                                        id="summernote"
                                        class="form-control <?= form_error('section_description') ? 'is-invalid' : ''; ?>"
                                        rows="4"
                                        placeholder="Enter Description"><?= set_value('section_description', $why->section_description); ?></textarea>
                                    <?php if (form_error('section_description')): ?>
                                        <small class="text-danger"><?= form_error('section_description'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <!-- Points -->
                                <div class="form-group">
                                    <label>Point 1</label>
                                    <input type="text" name="point_1"
                                        class="form-control <?= form_error('point_1') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('point_1', $why->point_1); ?>"
                                        placeholder="Enter Point 1">
                                    <?php if (form_error('point_1')): ?>
                                        <small class="text-danger"><?= form_error('point_1'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label>Point 2</label>
                                    <input type="text" name="point_2"
                                        class="form-control <?= form_error('point_2') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('point_2', $why->point_2); ?>"
                                        placeholder="Enter Point 2">
                                    <?php if (form_error('point_2')): ?>
                                        <small class="text-danger"><?= form_error('point_2'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label>Point 3</label>
                                    <input type="text" name="point_3"
                                        class="form-control <?= form_error('point_3') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('point_3', $why->point_3); ?>"
                                        placeholder="Enter Point 3">
                                    <?php if (form_error('point_3')): ?>
                                        <small class="text-danger"><?= form_error('point_3'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label>Point 4</label>
                                    <input type="text" name="point_4"
                                        class="form-control <?= form_error('point_4') ? 'is-invalid' : ''; ?>"
                                        value="<?= set_value('point_4', $why->point_4); ?>"
                                        placeholder="Enter Point 4">
                                    <?php if (form_error('point_4')): ?>
                                        <small class="text-danger"><?= form_error('point_4'); ?></small>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary mt-3">Update Section</button>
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

    .text-danger {
        font-size: 0.875rem;
        display: block;
        margin-top: 5px;
    }
</style>