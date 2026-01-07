<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <!-- ✅ Flash Messages -->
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
                        <h4 class="card-title">Why Parul Hospital Section</h4>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Section Title</th>
                                        <th>Section Description</th>
                                        <th>Point 1</th>
                                        <th>Point 2</th>
                                        <th>Point 3</th>
                                        <th>Point 4</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 0;
                                    if (!empty($why_parul)) {
                                        foreach ($why_parul as $why) {
                                            $no++; ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $why->section_title; ?></td>
                                                <td style="max-width: 350px; white-space: normal;"><?= $why->section_description; ?></td>
                                                <td><?= $why->point_1; ?></td>
                                                <td><?= $why->point_2; ?></td>
                                                <td><?= $why->point_3; ?></td>
                                                <td><?= $why->point_4; ?></td>
                                                <td>
                                                    <a href="<?= base_url('admin/edit_why_parul_hospital/' . $why->id); ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>