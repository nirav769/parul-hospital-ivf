<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Our Vision Section</h4>

                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success"><?= $this->session->flashdata('success_msg'); ?></div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 0;
                                    if (!empty($visions)) {
                                        foreach ($visions as $v) {
                                            $no++; ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $v->about_our_vision_title; ?></td>
                                                <td><?= $v->about_our_vision_description; ?></td>
                                                <td>
                                                    <?php if ($v->about_our_vision_image): ?>
                                                        <img src="<?= base_url('uploads/' . $v->about_our_vision_image); ?>" height="150" width="250"
                                                            class="rounded shadow-sm border">
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?= base_url('admin/edit_our_vision/' . $v->id); ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>