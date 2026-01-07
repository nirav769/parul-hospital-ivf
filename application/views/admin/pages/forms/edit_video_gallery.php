<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Video Gallery</h4>

                        <!-- Flash Errors -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="cmxform" novalidate>

                            <fieldset>

                                <!-- Video Title -->
                                <div class="form-group">
                                    <label>Video Title</label>
                                    <input
                                        type="text"
                                        name="video_title"
                                        value="<?= $video->video_title ?>"
                                        class="form-control <?= form_error('video_title') ? 'is-invalid' : '' ?>">
                                    <div class="invalid-feedback">
                                        <?= form_error('video_title') ?>
                                    </div>
                                </div>

                                <!-- YouTube URL -->
                                <div class="form-group">
                                    <label>YouTube Video URL</label>
                                    <input
                                        type="text"
                                        name="video_url"
                                        value="<?= $video->video_url ?>"
                                        class="form-control <?= form_error('video_url') ? 'is-invalid' : '' ?>">
                                    <div class="invalid-feedback">
                                        <?= form_error('video_url') ?>
                                    </div>
                                </div>

                                <!-- Current Side Image -->
                                <div class="form-group">
                                    <label>Current Side Image</label><br>

                                    <?php if ($video->side_image): ?>
                                        <img
                                            src="<?= base_url('uploads/' . $video->side_image) ?>"
                                            width="320" height="160"
                                            class="rounded shadow-sm border mb-2">
                                    <?php else: ?>
                                        <p class="text-muted">No image uploaded.</p>
                                    <?php endif; ?>

                                    <label>Update Image</label>
                                    <input
                                        type="file"
                                        name="side_image"
                                        class="form-control <?= isset($upload_error) ? 'is-invalid' : '' ?>">

                                    <?php if (isset($upload_error)): ?>
                                        <div class="invalid-feedback"><?= $upload_error ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary mt-3">
                                    Update Video
                                </button>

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
        background: #fff6f6 !important;
    }

    .invalid-feedback {
        color: #e74c3c;
        font-size: 0.875rem;
    }
</style>