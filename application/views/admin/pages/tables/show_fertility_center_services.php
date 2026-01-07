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
                        <h4 class="card-title">Services Table</h4>

                        <div class="table-responsive">
                            <table class="table" id="order-listing">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Service Name</th>
                                        <th>Service Information</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1;
                                    foreach ($services as $srv): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td><?= $srv->service_name; ?></td>

                                            <td style="max-width:350px; white-space:normal;">
                                                <?= $srv->service_information; ?>
                                            </td>

                                            <td>
                                                <a href="<?= base_url('admin/edit_fertility_center_services/' . $srv->id); ?>"
                                                    class="btn btn-outline-primary btn-sm">
                                                    Edit
                                                </a>

                                                <a href="<?= base_url('admin/delete_fertility_center_services/' . $srv->id); ?>"
                                                    onclick="return confirm('Are you sure you want to delete this service?')"
                                                    class="btn btn-outline-danger btn-sm">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <?php if (empty($services)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No Services Found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>