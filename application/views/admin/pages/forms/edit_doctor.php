<div class="main-panel">
    <div class="content-wrapper">

        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Doctor</h4>

                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form class="cmxform" method="POST" enctype="multipart/form-data">
                            <fieldset>

                                <!-- Name -->
                                <div class="form-group">
                                    <label for="name">Doctor Name</label>
                                    <input id="name" class="form-control" name="name"
                                        type="text" required
                                        value="<?php echo $doctor->name; ?>">
                                </div>

                                <!-- Designation -->
                                <div class="form-group">
                                    <label for="designation">Designation</label>
                                    <input id="designation" class="form-control"
                                        name="designation" type="text" required
                                        value="<?php echo $doctor->designation; ?>">
                                </div>

                                <!-- Description -->
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea id="summernote" name="description"
                                        class="form-control"><?php echo $doctor->description; ?></textarea>
                                </div>

                                <!-- Existing Image Preview -->
                                <div class="form-group">
                                    <label>Current Image</label><br>
                                    <?php if ($doctor->image != '') { ?>
                                        <img src="<?php echo base_url('uploads/' . $doctor->image); ?>"
                                            width="120" style="border-radius: 10px;">
                                    <?php } ?>
                                </div>

                                <!-- Upload New Image -->
                                <div class="form-group">
                                    <label for="image">Upload New Image</label>
                                    <input id="image" class="form-control" type="file" name="image">
                                    <input type="hidden" name="old_image" value="<?php echo $doctor->image; ?>">
                                </div>

                                <!-- Submit -->
                                <input class="btn btn-gradient-primary" type="submit" value="Update Doctor">

                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>