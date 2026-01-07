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
                        <h4 class="card-title">Doctors Table</h4>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="order-listing" class="table">
                                        <thead>
                                            <tr>
                                                <th>No #</th>
                                                <th>Doctor Image</th>
                                                <th>Name</th>
                                                <th>Designation</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $no = 0;
                                            if (!empty($doctors)) {
                                                foreach ($doctors as $doctor) {
                                                    $no++;
                                            ?>
                                                    <tr>
                                                        <td><?= $no; ?></td>

                                                        <!-- Image -->
                                                        <td>
                                                            <?php if (!empty($doctor->image)): ?>
                                                                <img src="<?= base_url('uploads/' . $doctor->image); ?>"
                                                                    height="130" width="130"
                                                                    class="rounded shadow-sm border">
                                                            <?php else: ?>
                                                                <span>No Image</span>
                                                            <?php endif; ?>
                                                        </td>

                                                        <!-- Name -->
                                                        <td><?= $doctor->name; ?></td>

                                                        <!-- Designation -->
                                                        <td><?= $doctor->designation; ?></td>

                                                        <!-- Description (limit text) -->
                                                        <td style="max-width: 350px; white-space: normal;">
                                                            <?= substr($doctor->description, 0, 200); ?>...
                                                        </td>

                                                        <!-- Actions -->
                                                        <td>
                                                            <a href="<?= base_url('admin/edit_doctor/' . $doctor->id); ?>"
                                                                class="btn btn-outline-primary">Edit</a>

                                                            <a href="<?= base_url('admin/delete_doctor/' . $doctor->id); ?>"
                                                                class="btn btn-outline-danger"
                                                                onclick="return confirm('Are you sure you want to delete this doctor?');">
                                                                Delete
                                                            </a>
                                                        </td>
                                                    </tr>

                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">No Doctors Found</td>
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