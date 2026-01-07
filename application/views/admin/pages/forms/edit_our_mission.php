<div class="main-panel">
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit - Our Mission</h4>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="about_our_mission_title" class="form-control"
                            value="<?= $mission->about_our_mission_title; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="about_our_mission_description"
                            id="summernote"
                            rows="4" class="form-control" required><?= $mission->about_our_mission_description; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Information</label>
                        <textarea name="about_our_mission_information" id="summernote" rows="4" class="form-control" required><?= $mission->about_our_mission_information; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Image</label><br>
                        <?php if (!empty($mission->about_our_mission_image)): ?>
                            <img src="<?= base_url('uploads/' . $mission->about_our_mission_image); ?>" height="100"><br><br>
                        <?php endif; ?>
                        <input type="file" name="about_our_mission_image" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-gradient-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>