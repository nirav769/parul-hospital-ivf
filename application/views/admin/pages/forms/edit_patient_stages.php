<div class="main-panel">
    <div class="content-wrapper">

        <div class="row grid-margin">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Stage</h4>

                        <!-- Flash -->
                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <?= $this->session->flashdata('success_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <!-- Stage Title -->
                            <div class="form-group">
                                <label>Stage Title</label>
                                <input type="text"
                                    name="stage_title"
                                    class="form-control"
                                    value="<?= $item->stage_title; ?>">
                            </div>

                            <!-- Content 1 -->
                            <div class="form-group">
                                <label>Content 1</label>
                                <textarea id="summernote"
                                    name="content1"
                                    class="form-control"><?= $item->content1; ?></textarea>
                            </div>

                            <!-- Content 2 -->
                            <div class="form-group">
                                <label>Content 2</label>
                                <textarea id="summernote"
                                    name="content2"
                                    class="form-control"><?= $item->content2; ?></textarea>
                            </div>

                            <!-- Content 3 -->
                            <div class="form-group">
                                <label>Content 3</label>
                                <textarea id="summernote"
                                    name="content3"
                                    class="form-control"><?= $item->content3; ?></textarea>
                            </div>

                            <!-- Display order -->

                            <button type="submit" class="btn btn-gradient-primary mt-3">Update</button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    $('#content1').summernote({
        height: 200
    });
    $('#content2').summernote({
        height: 200
    });
    $('#content3').summernote({
        height: 200
    });
</script>