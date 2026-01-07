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
                        <h4 class="card-title">Patient Guide Table</h4>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="order-listing" class="table">
                                        <thead>
                                            <tr>
                                                <th>No #</th>
                                                <th>Guide Image</th>
                                                <th>Guide Title</th>
                                                <th>Guide Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;
                                            if (!empty($guides)) {
                                                foreach ($guides as $guide) {
                                                    $no++;
                                            ?>
                                                    <tr>
                                                        <td><?= $no; ?></td>
                                                        <td>
                                                            <?php if (!empty($guide->home_patient_guide_image)) : ?>
                                                                <img src="<?= base_url('uploads/' . $guide->home_patient_guide_image); ?>"
                                                                    height="120" width="200"
                                                                    class="rounded shadow-sm border">
                                                            <?php else : ?>
                                                                <span>No Image</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= $guide->home_patient_guide_title; ?></td>
                                                        <td style="max-width: 350px; white-space: normal;">
                                                            <?= $guide->home_patient_guide_description; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?= base_url('admin/edit_patient_guide/' . $guide->id); ?>"
                                                                class="btn btn-outline-primary btn-sm">Edit</a>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No Patient Guides Found</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>