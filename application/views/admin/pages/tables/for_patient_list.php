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

                        <h4 class="card-title">For Patient Sections</h4>

                        <div class="table-responsive">
                            <table id="order-listing" class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Section Type</th>
                                        <th>Title</th>
                                        <th>Subtitle</th>
                                        <th>Content</th>

                                        <th>Left Side Title</th>
                                        <th>Left Side Content</th>

                                        <th>Right Side Title</th>
                                        <th>Right Side Content</th>

                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1;
                                    foreach ($sections as $sec): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td><?= !empty($sec->section_type) ? ucfirst($sec->section_type) : '---'; ?></td>

                                            <td><?= !empty($sec->title) ? $sec->title : '---'; ?></td>

                                            <td><?= !empty($sec->subtitle) ? $sec->subtitle : '<span class="text-muted">---</span>'; ?></td>

                                            <!-- CONTENT -->
                                            <td style="max-width:220px; white-space:normal;">
                                                <?= !empty($sec->content)
                                                    ? substr(strip_tags($sec->content), 0, 120) . '...'
                                                    : '<span class="text-muted">---</span>'; ?>
                                            </td>

                                            <!-- LEFT SIDE TITLE -->
                                            <td><?= !empty($sec->left_side_title) ? $sec->left_side_title : '<span class="text-muted">---</span>'; ?></td>

                                            <!-- LEFT SIDE CONTENT -->
                                            <td style="max-width:220px; white-space:normal;">
                                                <?= !empty($sec->left_side_content)
                                                    ? substr(strip_tags($sec->left_side_content), 0, 120) . '...'
                                                    : '<span class="text-muted">---</span>'; ?>
                                            </td>

                                            <!-- RIGHT SIDE TITLE -->
                                            <td><?= !empty($sec->right_side_title) ? $sec->right_side_title : '<span class="text-muted">---</span>'; ?></td>

                                            <!-- RIGHT SIDE CONTENT -->
                                            <td style="max-width:220px; white-space:normal;">
                                                <?= !empty($sec->right_side_content)
                                                    ? substr(strip_tags($sec->right_side_content), 0, 120) . '...'
                                                    : '<span class="text-muted">---</span>'; ?>
                                            </td>

                                            <!-- IMAGE -->
                                            <td>
                                                <?php if (!empty($sec->image1)): ?>
                                                    <img src="<?= base_url('uploads/' . $sec->image1); ?>"
                                                        width="80" height="60" class="rounded border shadow-sm mr-2 mb-2">
                                                <?php endif; ?>

                                                <?php if (!empty($sec->image2)): ?>
                                                    <img src="<?= base_url('uploads/' . $sec->image2); ?>"
                                                        width="80" height="60" class="rounded border shadow-sm mr-2 mb-2">
                                                <?php endif; ?>

                                                <?php if (!empty($sec->image3)): ?>
                                                    <img src="<?= base_url('uploads/' . $sec->image3); ?>"
                                                        width="80" height="60" class="rounded border shadow-sm mr-2 mb-2">
                                                <?php endif; ?>

                                                <?php if (empty($sec->image1) && empty($sec->image2) && empty($sec->image3)): ?>
                                                    <span class="text-muted">No Images</span>
                                                <?php endif; ?>
                                            </td>


                                            <!-- ACTION -->
                                            <td>
                                                <a href="<?= base_url('admin/edit_for_patient/' . $sec->id); ?>"
                                                    class="btn btn-outline-primary btn-sm">
                                                    Edit
                                                </a>

                                                <?php if (!empty($sec->section_type) && $sec->section_type == 'stages'): ?>
                                                    <a href="<?= base_url('admin/get_all_stages'); ?>"
                                                        class="btn btn-outline-info btn-sm mt-1">
                                                        Manage Stages
                                                    </a>
                                                <?php endif; ?>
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

    </div>
</div>