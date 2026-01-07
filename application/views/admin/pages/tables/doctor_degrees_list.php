<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <!-- Flash Message Section -->
                    <?php if ($this->session->flashdata('success_msg')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    <?php elseif ($this->session->flashdata('error_msg')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>


                    <div class="card-body">
                        <h4 class="card-title">Doctor Degrees Table</h4>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="order-listing" class="table">
                                        <thead>
                                            <tr>
                                                <th>No #</th>
                                                <th>Doctor Name</th>
                                                <th>Degree</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php

                                            if (!empty($degrees)) {
                                                foreach ($degrees as $deg) {

                                            ?>
                                                    <tr>
                                                        <td><?= $deg->id; ?></td>

                                                        <!-- Doctor Name -->
                                                        <td><?= $deg->doctor_name; ?></td>

                                                        <!-- Degree -->
                                                        <td><?= $deg->degree; ?></td>

                                                        <!-- Actions -->
                                                        <td>
                                                            <a href="<?= base_url('admin/edit_doctor_degree/' . $deg->id); ?>"
                                                                class="btn btn-outline-primary">Edit</a>

                                                            <a href="<?= base_url('admin/delete_doctor_degree/' . $deg->id); ?>"
                                                                class="btn btn-outline-danger"
                                                                onclick="return confirm('Are you sure you want to delete this degree?');">
                                                                Delete
                                                            </a>
                                                        </td>
                                                    </tr>

                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">No Degrees Found</td>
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