<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <!-- Flash -->
                    <?php if ($this->session->flashdata('success_msg')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= $this->session->flashdata('success_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">

                        <h4 class="card-title">Pregnancy Stages Items</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Stage Title</th>
                                        <th>Content 1</th>
                                        <th>Content 2</th>
                                        <th>Content 3</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1;
                                    foreach ($items as $row): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <!-- Stage Title -->
                                            <td><?= $row->stage_title; ?></td>

                                            <!-- Content 1 Preview -->
                                            <td style="max-width:200px; white-space:normal;">
                                                <?= !empty($row->content1) ? substr($row->content1, 0, 120) . '...' : '<span class="text-muted">---</span>'; ?>
                                            </td>

                                            <!-- Content 2 Preview -->
                                            <td style="max-width:200px; white-space:normal;">
                                                <?= !empty($row->content2) ? substr($row->content2, 0, 120) . '...' : '<span class="text-muted">---</span>'; ?>
                                            </td>

                                            <!-- Content 3 Preview -->
                                            <td style="max-width:200px; white-space:normal;">
                                                <?= !empty($row->content3) ? substr($row->content3, 0, 120) . '...' : '<span class="text-muted">---</span>'; ?>
                                            </td>


                                            <!-- Actions -->
                                            <td>
                                                <a href="<?= base_url('admin/edit_stage/' . $row->id); ?>"
                                                    class="btn btn-outline-primary btn-sm">
                                                    Edit
                                                </a>

                                                <?php if ($row->id == 4): ?>
                                                    <a href="<?= base_url('admin/stage_images/' . $row->id); ?>"
                                                        class="btn btn-outline-info btn-sm mt-1">
                                                        Manage Images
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