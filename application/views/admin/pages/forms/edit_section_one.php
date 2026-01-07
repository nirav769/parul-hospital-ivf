<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Section One</h4>

                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Current Image -->
                                <div class="form-group">
                                    <label>Current Image</label><br>
                                    <?php if (!empty($section->image)): ?>
                                        <img src="<?= base_url('uploads/' . $section->image); ?>"
                                            width="320" height="160"
                                            class="rounded shadow-sm border mb-2" alt="Section One Image">
                                    <?php else: ?>
                                        <p class="text-muted">No image uploaded.</p>
                                    <?php endif; ?>

                                    <label>Update Image</label>
                                    <input type="file" name="image"
                                        class="form-control <?= isset($upload_error) ? 'is-invalid' : ''; ?>">

                                    <?php if (isset($upload_error)): ?>
                                        <div class="invalid-feedback"><?= $upload_error; ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary mt-3">Update Section One</button>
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