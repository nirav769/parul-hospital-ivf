<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Infrastructure Section</h4>

                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success"><?= $this->session->flashdata('success_msg'); ?></div>
                        <?php elseif ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger"><?= $this->session->flashdata('error_msg'); ?></div>
                        <?php endif; ?>

                        <a href="<?= base_url('admin/edit_infrastructure'); ?>" class="btn btn-gradient-primary mb-3">Edit Infrastructure</a>

                        <div class="row">
                            <?php for ($i = 1; $i <= 6; $i++):
                                $img = 'infra_image' . $i; ?>
                                <div class="col-md-4 mb-3">
                                    <?php if (!empty($infra->$img)): ?>
                                        <img src="<?= base_url('uploads/' . $infra->$img); ?>" class="img-fluid rounded" alt="Infrastructure <?= $i ?>">
                                    <?php else: ?>
                                        <div class="p-5 text-center border rounded bg-light">No Image <?= $i ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endfor; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>