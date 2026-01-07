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
                        <h4 class="card-title">About Us Table</h4>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Icons (1–6)</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $no = 0;
                                    if (!empty($abouts)) {
                                        foreach ($abouts as $about) {
                                            $no++; ?>

                                            <tr>
                                                <td><?= $no; ?></td>

                                                <!-- ICONS LIST -->
                                                <td>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <?php
                                                        for ($i = 1; $i <= 6; $i++) {
                                                            $icon_field = 'icon_' . $i;

                                                            if (!empty($about->$icon_field)) { ?>
                                                                <img src="<?= base_url('uploads/' . $about->$icon_field); ?>"
                                                                    width="50" height="50"
                                                                    class="rounded border shadow-sm mr-1 mb-1">
                                                            <?php } else { ?>
                                                                <span class="badge badge-secondary mr-1 mb-1">No Icon <?= $i ?></span>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </div>
                                                </td>

                                                <td><?= $about->about_us_title; ?></td>

                                                <td style="max-width:350px; white-space:normal;">
                                                    <?= $about->about_us_description; ?>
                                                </td>

                                                <td>
                                                    <a href="<?= base_url('admin/edit_about_us/' . $about->id); ?>"
                                                        class="btn btn-outline-primary btn-sm">Edit</a>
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