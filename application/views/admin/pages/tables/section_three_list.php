<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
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
                        <h4 class="card-title">Section Three</h4>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Heading</th>
                                        <th>Subheading</th>
                                        <th>Left Image</th>
                                        <th>Right Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($section)): ?>
                                        <tr>
                                            <td>1</td>
                                            <td><?= $section->heading; ?></td>
                                            <td><?= $section->subheading; ?></td>
                                            <td>
                                                <?php if (!empty($section->image_left)): ?>
                                                    <img src="<?= base_url('uploads/' . $section->image_left); ?>" height="80" class="rounded border">
                                                <?php else: ?>
                                                    <span>No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($section->image_right)): ?>
                                                    <img src="<?= base_url('uploads/' . $section->image_right); ?>" height="80" class="rounded border">
                                                <?php else: ?>
                                                    <span>No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/edit_section_three/' . $section->id); ?>" class="btn btn-outline-primary">Edit</a>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No Data Found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>