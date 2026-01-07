<div class="main-panel">
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Infrastructure Images</h4>

                <form method="POST" enctype="multipart/form-data">

                    <div class="row">
                        <?php for ($i = 1; $i <= 6; $i++):
                            $img = 'infra_image' . $i; ?>
                            <div class="col-md-4 mb-4">
                                <label><b>Image <?= $i ?></b></label><br>
                                <?php if (!empty($infra->$img)): ?>
                                    <img src="<?= base_url('uploads/' . $infra->$img); ?>" class="img-fluid mb-2 rounded" height="120">
                                <?php endif; ?>
                                <input type="file" name="infra_image<?= $i ?>" class="form-control">
                            </div>
                        <?php endfor; ?>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary mt-3">Update Images</button>
                </form>
            </div>
        </div>
    </div>
</div>