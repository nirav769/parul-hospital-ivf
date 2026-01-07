<div class="main-panel">
    <div class="content-wrapper">

        <div class="row grid-margin">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Section (<?= ucfirst($section->section_type); ?>)</h4>

                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <?= $this->session->flashdata('success_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php elseif ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <!-- Section Type -->
                            <div class="form-group">
                                <label>Section Type</label>
                                <input type="text" name="section_type" class="form-control" value="<?= $section->section_type; ?>">
                            </div>

                            <!-- Title -->
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" value="<?= $section->title; ?>">
                            </div>

                            <!-- Subtitle -->
                            <div class="form-group">
                                <label>Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" value="<?= $section->subtitle; ?>">
                            </div>

                            <!-- Content -->
                            <div class="form-group">
                                <label>Content</label>
                                <textarea id="summernote" name="content" class="form-control"><?= $section->content; ?></textarea>
                            </div>

                            <!-- LEFT SIDE TITLE -->
                            <div class="form-group">
                                <label>Left Side Title</label>
                                <input type="text" name="left_side_title" class="form-control" value="<?= $section->left_side_title; ?>">
                            </div>

                            <!-- LEFT SIDE CONTENT -->
                            <div class="form-group">
                                <label>Left Side Content</label>
                                <textarea name="left_side_content" class="form-control"><?= $section->left_side_content; ?></textarea>
                            </div>

                            <!-- RIGHT SIDE TITLE -->
                            <div class="form-group">
                                <label>Right Side Title</label>
                                <input type="text" name="right_side_title" class="form-control" value="<?= $section->right_side_title; ?>">
                            </div>

                            <!-- RIGHT SIDE CONTENT -->
                            <div class="form-group">
                                <label>Right Side Content</label>
                                <textarea name="right_side_content" class="form-control"><?= $section->right_side_content; ?></textarea>
                            </div>

                            <!-- IMAGE 1 -->
                            <div class="form-group">
                                <label>Current Image 1</label><br>
                                <?php if ($section->image1): ?>
                                    <img src="<?= base_url('uploads/' . $section->image1); ?>" width="200">
                                <?php endif; ?>
                                <input type="file" name="image1" class="form-control mt-2">
                            </div>

                            <!-- IMAGE 2 -->
                            <div class="form-group">
                                <label>Current Image 2</label><br>
                                <?php if ($section->image2): ?>
                                    <img src="<?= base_url('uploads/' . $section->image2); ?>" width="200">
                                <?php endif; ?>
                                <input type="file" name="image2" class="form-control mt-2">
                            </div>

                            <!-- IMAGE 3 -->
                            <div class="form-group">
                                <label>Current Image 3</label><br>
                                <?php if ($section->image3): ?>
                                    <img src="<?= base_url('uploads/' . $section->image3); ?>" width="200">
                                <?php endif; ?>
                                <input type="file" name="image3" class="form-control mt-2">
                            </div>

                            <button type="submit" class="btn btn-gradient-primary mt-3">Update</button>

                        </form>


                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    $('#summernote').summernote({
        height: 300
    });
</script>