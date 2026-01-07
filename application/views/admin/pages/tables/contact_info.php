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
                    <?php endif; ?>

                    <div class="card-body">
                        <h4 class="card-title">Contact Information</h4>

                        <table class="table table-bordered">
                            <tr>
                                <th>Address</th>
                                <td><?= $info->address; ?></td>
                            </tr>

                            <tr>
                                <th>Phone Numbers</th>
                                <td>
                                    <ul style="margin: 0; padding-left: 18px; line-height: 1.8; font-weight: 500;">
                                        <?php if (!empty($info->phone1)): ?>
                                            <li><?= $info->phone1; ?></li>
                                        <?php endif; ?>

                                        <?php if (!empty($info->phone2)): ?>
                                            <li><?= $info->phone2; ?></li>
                                        <?php endif; ?>

                                        <?php if (!empty($info->phone3)): ?>
                                            <li><?= $info->phone3; ?></li>
                                        <?php endif; ?>
                                    </ul>
                                </td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td><?= $info->email; ?></td>
                            </tr>

                            <tr>
                                <th>Action</th>
                                <td>
                                    <a href="<?= base_url('admin/edit_contact_info'); ?>" class="btn btn-outline-primary">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        </table>

                    </div>
                </div>
            </div>
        </div>