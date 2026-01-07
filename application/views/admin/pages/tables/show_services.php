<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <!-- Flash Message -->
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

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">

                                    <table id="order-listing" class="table ">
                                        <thead>
                                            <tr>
                                                <th>No #</th>
                                                <th>Icon</th>
                                                <th>Service Name</th>
                                                <th>Heading</th>
                                                <th>Description</th>
                                                <th>Points</th>
                                                <th>Image</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php $no = 1;
                                            foreach ($services as $srv): ?>
                                                <tr>
                                                    <td><?= $no++; ?></td>

                                                    <!-- Icon -->
                                                    <td>
                                                        <img src="<?= base_url('uploads/' . $srv->service_icon); ?>"
                                                            width="60" height="60" class="rounded shadow-sm border">
                                                    </td>

                                                    <!-- Service Name -->
                                                    <td><?= $srv->service_name; ?></td>

                                                    <!-- Heading -->
                                                    <td><?= $srv->service_heading; ?></td>

                                                    <!-- Description -->
                                                    <td style="max-width: 350px; white-space: normal;">
                                                        <?= $srv->service_information; ?>
                                                    </td>

                                                    <!-- Points -->
                                                    <td style="max-width: 250px; white-space: normal;">
                                                        <?php
                                                        $points = explode(',', $srv->service_points);
                                                        foreach ($points as $p) {
                                                            echo "> " . trim($p) . "<br>";
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- Service Main Image -->
                                                    <td>
                                                        <img src="<?= base_url('uploads/' . $srv->service_image); ?>"
                                                            width="100" height="70"
                                                            class="rounded shadow-sm border">
                                                    </td>

                                                    <!-- Actions -->
                                                    <td style="display:flex; gap:8px; justify-content:center;">
                                                        <a href="<?= base_url('admin/edit_service/' . $srv->id); ?>"
                                                            class="btn btn-outline-primary">
                                                            Edit
                                                        </a>

                                                        <a onclick="return confirm('Are you sure you want to delete?');"
                                                            href="<?= base_url('admin/delete_service/' . $srv->id); ?>"
                                                            class="btn btn-outline-danger">
                                                            Delete
                                                        </a>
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