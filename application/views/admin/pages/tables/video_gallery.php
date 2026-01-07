<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success_msg')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php elseif ($this->session->flashdata('error_msg')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h4 class="card-title">Video Gallery Table</h4>

                        <div class="table-responsive">
                            <table id="order-listing" class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Side Image</th>
                                        <th>Video Title</th>
                                        <th>YouTube URL</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    foreach ($videos as $v):  ?>
                                        <tr>
                                            <td><?= $v->id ?></td>

                                            <td>
                                                <?php if ($v->side_image): ?>
                                                    <img src="<?= base_url('uploads/' . $v->side_image) ?>" width="200" height="120" class="rounded shadow-sm border">
                                                <?php else: ?>
                                                    <span>No Image</span>
                                                <?php endif; ?>
                                            </td>

                                            <td><?= $v->video_title ?></td>

                                            <td style="max-width:300px; white-space:normal;">
                                                <?= $v->video_url ?>
                                            </td>

                                            <td>
                                                <a href="<?= base_url('admin/edit_video_gallery/' . $v->id) ?>" class="btn btn-outline-primary">
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <?php if (empty($videos)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No Videos Found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </div>
        </div>