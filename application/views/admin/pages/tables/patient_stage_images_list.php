<div class="main-panel">
    <div class="content-wrapper">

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


        <div class="card">
            <div class="card-body">

                <h4 class="card-title">
                    Stage Images — <?= $stage->stage_title; ?>
                </h4>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Image</th>
                                <th>Week Title</th>
                                <th>Description</th>
                                <th>Order</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1;
                            foreach ($images as $img): ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <img src="<?= base_url('uploads/' . $img->image); ?>"
                                            width="120"
                                            class="rounded border shadow-sm">
                                    </td>

                                    <td><?= $img->week_title; ?></td>
                                    <td><?= $img->description; ?></td>
                                    <td><?= $img->display_order; ?></td>

                                    <td>
                                        <a href="<?= base_url('admin/edit_stage_image/' . $stage->id . '/' . $img->id); ?>"
                                            class="btn btn-outline-primary btn-sm">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>