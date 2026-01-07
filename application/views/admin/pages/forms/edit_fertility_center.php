<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Fertility Center</h4>

                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger"><?= $this->session->flashdata('error_msg'); ?></div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <!-- Heading -->
                            <div class="form-group">
                                <label>Heading</label>
                                <input type="text" name="heading" value="<?= $center->heading; ?>" class="form-control" required>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" id="summernote" rows="4" class="form-control" required><?= $center->description; ?></textarea>
                            </div>

                            <!-- Old Image -->
                            <div class="form-group">
                                <label>Current Image</label><br>
                                <img src="<?= base_url('uploads/' . $center->image); ?>" width="250" class="border rounded mb-2">
                            </div>

                            <!-- New Image -->
                            <div class="form-group">
                                <label>Update Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <button class="btn btn-gradient-primary mt-2">Update</button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>